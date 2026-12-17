<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function kasir(Request $request)
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $q = strtolower(trim($request->query('q', '')));

        $daftarObat = collect($db['obat'] ?? [])->filter(function ($m) use ($q) {
            if (($m['status_aktif'] ?? '') !== 'Aktif') return false;
            if ($q === '') return true;
            return str_contains(strtolower((string) ($m['nama_obat'] ?? '')), $q)
                || str_contains(strtolower((string) ($m['kode_obat'] ?? '')), $q)
                || str_contains(strtolower((string) ($m['kategori'] ?? '')), $q);
        })->values();

        $struk = session()->pull('struk_terakhir');
        return view('transaksi.index', compact('db', 'user', 'daftarObat', 'q', 'struk'));
    }

    public function simpanPenjualan(Request $request)
    {
        $request->validate([
            'items' => 'nullable|array|min:1',
            'items.*.kode_obat' => 'required_with:items|string',
            'items.*.jumlah_jual' => 'required_with:items|integer|min:1',
            'kode_obat' => 'nullable|string',
            'jumlah_jual' => 'nullable|integer|min:1',
            'id_pasien' => 'nullable|string',
            'metode_bayar' => 'required|string',
            'uang_diterima' => 'nullable|numeric|min:0',
        ]);

        $rawItems = $request->input('items');
        if (!is_array($rawItems) || count($rawItems) === 0) {
            if ($request->filled('kode_obat') && (int) $request->input('jumlah_jual', 0) >= 1) {
                $rawItems = [[
                    'kode_obat' => (string) $request->input('kode_obat'),
                    'jumlah_jual' => (int) $request->input('jumlah_jual'),
                ]];
            } else {
                return back()->withInput()->with('error', 'Pilih minimal satu obat sebelum menyimpan transaksi.');
            }
        }

        $mergedMap = [];
        foreach ($rawItems as $row) {
            if (!is_array($row)) continue;
            $kode = trim((string) ($row['kode_obat'] ?? ''));
            $qty = (int) ($row['jumlah_jual'] ?? 0);
            if ($kode === '' || $qty < 1) continue;
            $mergedMap[$kode] = ($mergedMap[$kode] ?? 0) + $qty;
        }

        if (count($mergedMap) === 0) {
            return back()->withInput()->with('error', 'Item penjualan tidak valid.');
        }

        $db = ApotekDataStore::get();
        $user = session('apotek_user');

        $db['obat'] = $db['obat'] ?? [];
        $obatIndexByKode = [];
        foreach ($db['obat'] as $i => $o) {
            $k = (string) ($o['kode_obat'] ?? '');
            if ($k !== '') {
                $obatIndexByKode[$k] = $i;
            }
        }

        $lineItems = [];
        $totalBayar = 0;

        foreach ($mergedMap as $kode => $qty) {
            if (!isset($obatIndexByKode[$kode])) {
                return back()->withInput()->with('error', 'Obat dengan kode ' . $kode . ' tidak ditemukan.');
            }
            $idxObat = $obatIndexByKode[$kode];
            $med = $db['obat'][$idxObat];
            $stokTersedia = (int) ($med['stok_tersedia'] ?? 0);

            if ($qty > $stokTersedia) {
                return back()->withInput()->with(
                    'error',
                    'Jumlah ' . ($med['nama_obat'] ?? $kode) . ' (' . $qty . ') melebihi stok tersedia (' . $stokTersedia . ').'
                );
            }

            $hargaSatuan = (int) ($med['harga_jual'] ?? 0);
            $subtotal = $qty * $hargaSatuan;
            $totalBayar += $subtotal;

            $dosisSuffix = !empty($med['dosis']) ? ' ' . $med['dosis'] : '';
            $lineItems[] = [
                'idx_obat' => $idxObat,
                'kode_obat' => $kode,
                'nama_obat' => ($med['nama_obat'] ?? $kode) . $dosisSuffix,
                'jumlah_jual' => $qty,
                'harga_jual_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ];
        }

        $uangMasuk = $request->filled('uang_diterima') ? (int) $request->uang_diterima : $totalBayar;
        if ($uangMasuk < $totalBayar) {
            return back()->withInput()->with('error', 'Uang diterima kurang dari total pembayaran.');
        }

        foreach ($lineItems as $item) {
            $idxObat = $item['idx_obat'];
            $db['obat'][$idxObat]['stok_tersedia'] = (int) ($db['obat'][$idxObat]['stok_tersedia'] ?? 0) - $item['jumlah_jual'];
        }

        $db['penjualanHeader'] = $db['penjualanHeader'] ?? [];
        $db['detailPenjualan'] = $db['detailPenjualan'] ?? [];
        $db['pasien'] = $db['pasien'] ?? [];

        $idBaru = count($db['penjualanHeader']) + 1;
        $pat = collect($db['pasien'])->firstWhere('id_pasien', $request->id_pasien);

        $hdr = [
            'id_penjualan' => $idBaru,
            'id_pengguna' => $user['id_pengguna'] ?? 2,
            'id_pasien' => $pat['id_pasien'] ?? null,
            'no_nota' => 'SR-20261214-' . str_pad((string) $idBaru, 3, '0', STR_PAD_LEFT),
            'tanggal_transaksi' => now('Asia/Jakarta')->format('Y-m-d H:i'),
            'total_bayar' => $totalBayar,
            'uang_diterima' => $uangMasuk,
            'kembalian' => $uangMasuk - $totalBayar,
            'metode_bayar' => $request->metode_bayar,
        ];
        $db['penjualanHeader'][] = $hdr;

        $strukItems = [];
        foreach ($lineItems as $item) {
            $db['detailPenjualan'][] = [
                'id_detail_jual' => count($db['detailPenjualan']) + 1,
                'id_penjualan' => $idBaru,
                'kode_obat' => $item['kode_obat'],
                'jumlah_jual' => $item['jumlah_jual'],
                'harga_jual_satuan' => $item['harga_jual_satuan'],
                'subtotal' => $item['subtotal'],
            ];

            $strukItems[] = [
                'nama_obat' => $item['nama_obat'],
                'jumlah_jual' => $item['jumlah_jual'],
                'harga_jual_satuan' => $item['harga_jual_satuan'],
                'subtotal' => $item['subtotal'],
            ];
        }

        ApotekDataStore::save($db);

        session(['struk_terakhir' => array_merge($hdr, [
            'nama_pasien' => $pat['nama_pasien'] ?? 'Pembeli Umum',
            'items' => $strukItems,
        ])]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi penjualan tersimpan.');
    }

    public function obatMasuk()
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $obatAktif = collect($db['obat'] ?? [])->where('status_aktif', 'Aktif')->values();
        $riwayatMasuk = ApotekDataStore::obatMasukTerhubung($db);

        return view('transaksi.masuk', compact('db', 'user', 'obatAktif', 'riwayatMasuk'));
    }

    public function simpanObatMasuk(Request $request)
    {
        $request->merge([
            'tanggal_masuk' => $request->input('tanggal_masuk', $request->input('tanggal_terima')),
            'jumlah_masuk' => $request->input('jumlah_masuk', $request->input('jumlah_terima')),
        ]);

        $request->validate([
            'tanggal_masuk' => 'required|date',
            'no_faktur' => 'required|string|max:100',
            'id_distributor' => 'required|string|max:100',
            'kode_obat' => 'required|string|max:100',
            'jumlah_masuk' => 'required|integer|min:1',
            'harga_beli_satuan' => 'required|numeric|min:0',
        ]);

        $db = ApotekDataStore::get();
        $user = session('apotek_user');

        $db['obat'] = $db['obat'] ?? [];
        $idx = collect($db['obat'])->search(fn($o) => (string) ($o['kode_obat'] ?? '') === (string) $request->kode_obat);
        if ($idx === false) {
            return back()->withInput()->with('error', 'Obat tidak ditemukan.');
        }

        $qty = (int) $request->jumlah_masuk;
        $hargaBeli = (int) $request->harga_beli_satuan;
        $subtotal = $qty * $hargaBeli;

        $db['obat'][$idx]['stok_tersedia'] = (int) ($db['obat'][$idx]['stok_tersedia'] ?? 0) + $qty;
        $db['obat'][$idx]['harga_beli'] = $hargaBeli;

        $db['obatMasukHeader'] = $db['obatMasukHeader'] ?? [];
        $db['detailObatMasuk'] = $db['detailObatMasuk'] ?? [];

        $idMasuk = count($db['obatMasukHeader']) + 1;
        $db['obatMasukHeader'][] = [
            'id_masuk' => $idMasuk,
            'id_distributor' => trim((string) $request->id_distributor),
            'id_pengguna' => $user['id_pengguna'] ?? 1,
            'no_faktur' => trim((string) $request->no_faktur),
            'tanggal_masuk' => (string) $request->tanggal_masuk,
            'tanggal_terima' => (string) $request->tanggal_masuk,
            'total_nilai_beli' => $subtotal,
        ];

        $db['detailObatMasuk'][] = [
            'id_detail_masuk' => count($db['detailObatMasuk']) + 1,
            'id_masuk' => $idMasuk,
            'kode_obat' => trim((string) $request->kode_obat),
            'jumlah_masuk' => $qty,
            'jumlah_terima' => $qty,
            'harga_beli_satuan' => $hargaBeli,
            'subtotal' => $subtotal,
        ];

        ApotekDataStore::save($db);

        return redirect()->route('transaksi.masuk')->with('success', 'Penerimaan obat masuk tersimpan.');
    }
}