<?php

namespace App\Services;

use Carbon\Carbon;

class ApotekDataStore
{
    public static function formatCadanganTerakhir(?Carbon $waktu = null, string $suffix = '(Otomatis)'): string
    {
        $hariIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $bulanIndo = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];

        $now = ($waktu ?? Carbon::now('Asia/Jakarta'))->copy()->setTimezone('Asia/Jakarta');
        $hari = $hariIndo[$now->format('l')] ?? $now->format('l');
        $bulan = $bulanIndo[(int) $now->format('n')] ?? $now->format('M');

        $tail = trim($suffix) !== '' ? ' ' . trim($suffix) : '';

        return $hari . ', ' . $now->format('j') . ' ' . $bulan . ' ' . $now->format('Y') . ' • ' . $now->format('H.i') . ' WIB' . $tail;
    }

    private static function readJsonFile(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        // Hapus UTF-8 BOM jika ada
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function normalizeStore(array $data): array
    {
        $cadanganDefault = self::formatCadanganTerakhir(
            Carbon::now('Asia/Jakarta')->setTime(9, 0)
        );

        return [
            'obat' => is_array($data['obat'] ?? null) ? $data['obat'] : [],
            'pasien' => is_array($data['pasien'] ?? null) ? $data['pasien'] : [],
            'distributor' => is_array($data['distributor'] ?? null) ? $data['distributor'] : [],
            'pengguna' => is_array($data['pengguna'] ?? null) ? $data['pengguna'] : [],
            'obatMasukHeader' => is_array($data['obatMasukHeader'] ?? null) ? $data['obatMasukHeader'] : [],
            'detailObatMasuk' => is_array($data['detailObatMasuk'] ?? null) ? $data['detailObatMasuk'] : [],
            'penjualanHeader' => is_array($data['penjualanHeader'] ?? null) ? $data['penjualanHeader'] : [],
            'detailPenjualan' => is_array($data['detailPenjualan'] ?? null) ? $data['detailPenjualan'] : [],
            'cadanganTerakhir' => (!empty($data['cadanganTerakhir']) && is_string($data['cadanganTerakhir']))
                ? $data['cadanganTerakhir']
                : $cadanganDefault,
        ];
    }

    public static function loadSeed(): array
    {
        $base = base_path('data');
        $obat = self::readJsonFile($base . '/obat.json');
        $pasien = self::readJsonFile($base . '/pasien.json');
        $distributor = self::readJsonFile($base . '/distributor.json');
        $trx = self::readJsonFile($base . '/transaksi.json');

        $cadanganDefault = self::formatCadanganTerakhir(
            Carbon::now('Asia/Jakarta')->setTime(9, 0)
        );

        return self::normalizeStore([
            'obat' => $obat,
            'pasien' => $pasien,
            'distributor' => $distributor,
            'pengguna' => $trx['pengguna'] ?? [],
            'obatMasukHeader' => $trx['obatMasukHeader'] ?? [],
            'detailObatMasuk' => $trx['detailObatMasuk'] ?? [],
            'penjualanHeader' => $trx['penjualanHeader'] ?? [],
            'detailPenjualan' => $trx['detailPenjualan'] ?? [],
            'cadanganTerakhir' => $trx['cadanganTerakhir'] ?? $cadanganDefault,
        ]);
    }

    public static function get(): array
    {
        if (!session()->has('apotek_db')) {
            $seed = self::loadSeed();
            session(['apotek_db' => $seed]);
            session()->save();
            return $seed;
        }

        $db = session('apotek_db');
        if (!is_array($db)) {
            $seed = self::loadSeed();
            session(['apotek_db' => $seed]);
            session()->save();
            return $seed;
        }

        return self::normalizeStore($db);
    }

    public static function save(array $db): void
    {
        $normalized = self::normalizeStore($db);
        session(['apotek_db' => $normalized]);
        session()->save();
    }

    public static function reset(): array
    {
        $seed = self::loadSeed();
        session(['apotek_db' => $seed]);
        session()->save();
        return $seed;
    }

    public static function statusStok(array $med): array
    {
        if (($med['stok_tersedia'] ?? 0) <= 0) {
            return ['label' => 'Stok Habis', 'cls' => 'pill-out', 'icon' => '✕'];
        }
        if (($med['stok_tersedia'] ?? 0) <= ($med['stok_minimum'] ?? 0)) {
            return ['label' => 'Stok Minim', 'cls' => 'pill-warn', 'icon' => '▲'];
        }
        return ['label' => 'Stok Aman', 'cls' => 'pill-ok', 'icon' => '●'];
    }

    public static function penjualanTerhubung(array $db): array
    {
        return array_map(function ($hdr) use ($db) {
            $pat = collect($db['pasien'] ?? [])->firstWhere('id_pasien', $hdr['id_pasien'] ?? null);
            $usr = collect($db['pengguna'] ?? [])->firstWhere('id_pengguna', $hdr['id_pengguna'] ?? null);
            $items = collect($db['detailPenjualan'] ?? [])
                ->where('id_penjualan', $hdr['id_penjualan'] ?? null)
                ->map(function ($d) use ($db) {
                    $med = collect($db['obat'] ?? [])->firstWhere('kode_obat', $d['kode_obat'] ?? null);
                    $d['nama_obat'] = $med ? ($med['nama_obat'] . ' ' . $med['dosis']) : ($d['kode_obat'] ?? '');
                    $d['satuan'] = $med['satuan'] ?? '';
                    return $d;
                })
                ->values()
                ->all();

            $hdr['nama_pasien'] = $pat['nama_pasien'] ?? 'Pembeli Umum';
            $hdr['nama_petugas'] = $usr['nama_lengkap'] ?? '-';
            $hdr['items'] = $items;
            return $hdr;
        }, $db['penjualanHeader'] ?? []);
    }

    public static function obatMasukTerhubung(array $db): array
    {
        return array_map(function ($hdr) use ($db) {
            $dist = collect($db['distributor'] ?? [])->firstWhere('id_distributor', $hdr['id_distributor'] ?? null);
            $details = collect($db['detailObatMasuk'] ?? [])
                ->where('id_masuk', $hdr['id_masuk'] ?? null)
                ->map(function ($dt) use ($db) {
                    $med = collect($db['obat'] ?? [])->firstWhere('kode_obat', $dt['kode_obat'] ?? null);
                    $dt['nama_obat'] = $med ? ($med['nama_obat'] . ' ' . $med['dosis']) : ($dt['kode_obat'] ?? '');
                    return $dt;
                })
                ->values()
                ->all();

            $hdr['nama_distributor'] = $dist['nama_distributor'] ?? ($hdr['id_distributor'] ?? '');
            $hdr['details'] = $details;
            return $hdr;
        }, $db['obatMasukHeader'] ?? []);
    }
}