<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;

class DashboardController extends Controller
{
    public function index()
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $isOwner = ($user['peran'] ?? '') === 'Pemilik / Apoteker';

        $obatAktif = collect($db['obat'])->where('status_aktif', 'Aktif')->values();
        $stokMenipis = $obatAktif->filter(fn($m) => $m['stok_tersedia'] <= $m['stok_minimum'])->values();
        $riwayatJual = ApotekDataStore::penjualanTerhubung($db);
        $riwayatMasuk = ApotekDataStore::obatMasukTerhubung($db);

        $omzet = collect($db['penjualanHeader'])->sum('total_bayar');
        $asetStok = $obatAktif->sum(fn($m) => $m['harga_beli'] * $m['stok_tersedia']);

        return view('dashboard.index', compact(
            'db', 'user', 'isOwner', 'obatAktif', 'stokMenipis',
            'riwayatJual', 'riwayatMasuk', 'omzet', 'asetStok'
        ));
    }
}
