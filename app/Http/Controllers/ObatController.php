<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $isOwner = ($user['peran'] ?? '') === 'Pemilik / Apoteker';

        $q = strtolower(trim($request->query('q', '')));
        $filter = $request->query('filter', 'ALL');

        $list = collect($db['obat'])->filter(function ($m) use ($q, $filter) {
            $st = ApotekDataStore::statusStok($m);
            $okStatus = $filter === 'ALL'
                || ($filter === 'MINIM' && in_array($st['label'], ['Stok Minim', 'Stok Habis'], true))
                || $st['label'] === $filter;

            $okText = $q === ''
                || str_contains(strtolower($m['kode_obat']), $q)
                || str_contains(strtolower($m['nama_obat']), $q)
                || str_contains(strtolower($m['kategori']), $q);

            return $okStatus && $okText;
        })->values();

        return view('obat.index', compact('db', 'user', 'isOwner', 'list', 'q', 'filter'));
    }

    public function create()
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        if (($user['peran'] ?? '') !== 'Pemilik / Apoteker') {
            return redirect()->route('obat.index');
        }
        $nextKode = 'OBT-' . str_pad((string) (count($db['obat']) + 1), 3, '0', STR_PAD_LEFT);
        return view('obat.create', compact('db', 'user', 'nextKode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_obat' => 'required|string',
            'kategori' => 'required|string',
            'nama_obat' => 'required|string',
            'dosis' => 'required|string',
            'satuan' => 'required|string',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok_tersedia' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $db = ApotekDataStore::get();
        $kode = trim($request->kode_obat);
        if (collect($db['obat'])->contains('kode_obat', $kode)) {
            return back()->withInput()->with('error', 'Kode obat sudah terdaftar.');
        }

        $db['obat'][] = [
            'kode_obat' => $kode,
            'kategori' => $request->kategori,
            'nama_obat' => trim($request->nama_obat),
            'dosis' => trim($request->dosis),
            'satuan' => $request->satuan,
            'harga_beli' => (int) $request->harga_beli,
            'harga_jual' => (int) $request->harga_jual,
            'stok_tersedia' => (int) $request->stok_tersedia,
            'stok_minimum' => (int) $request->stok_minimum,
            'status_aktif' => 'Aktif',
        ];

        ApotekDataStore::save($db);
        return redirect()->route('obat.index')->with('success', 'Data obat baru tersimpan.');
    }

    public function update(Request $request, string $kodeObat)
    {
        $request->validate([
            'kategori' => 'required|string',
            'nama_obat' => 'required|string',
            'dosis' => 'required|string',
            'satuan' => 'required|string',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok_tersedia' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $db = ApotekDataStore::get();
        $idx = collect($db['obat'])->search(fn($o) => $o['kode_obat'] === $kodeObat);
        if ($idx === false) {
            return back()->with('error', 'Obat tidak ditemukan.');
        }

        $db['obat'][$idx] = array_merge($db['obat'][$idx], [
            'kategori' => $request->kategori,
            'nama_obat' => trim($request->nama_obat),
            'dosis' => trim($request->dosis),
            'satuan' => $request->satuan,
            'harga_beli' => (int) $request->harga_beli,
            'harga_jual' => (int) $request->harga_jual,
            'stok_tersedia' => (int) $request->stok_tersedia,
            'stok_minimum' => (int) $request->stok_minimum,
        ]);

        ApotekDataStore::save($db);
        return redirect()->route('obat.index')->with('success', 'Data obat diperbarui.');
    }

    public function delete(string $kodeObat)
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $isOwner = ($user['peran'] ?? '') === 'Pemilik / Apoteker';

        $obat = collect($db['obat'] ?? [])->firstWhere('kode_obat', $kodeObat);
        if (!$obat) {
            return redirect()->route('obat.index')->with('error', 'Obat tidak ditemukan.');
        }

        return view('obat.delete', compact('db', 'user', 'isOwner', 'obat'));
    }

    public function destroy(string $kodeObat)
    {
        $db = ApotekDataStore::get();
        $db['obat'] = $db['obat'] ?? [];

        $idx = collect($db['obat'])->search(fn($o) => (string) ($o['kode_obat'] ?? '') === (string) $kodeObat);
        if ($idx === false) {
            return redirect()->route('obat.index')->with('error', 'Obat tidak ditemukan.');
        }

        $namaObat = $db['obat'][$idx]['nama_obat'] ?? $kodeObat;
        array_splice($db['obat'], $idx, 1);

        ApotekDataStore::save($db);
        return redirect()->route('obat.index')->with('success', 'Data obat "' . $namaObat . '" berhasil dihapus.');
    }
}