<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $tab = $request->query('tab', 'jual');

        $riwayatJual = ApotekDataStore::penjualanTerhubung($db);
        $totalJual = collect($db['penjualanHeader'])->sum('total_bayar');
        $totalMasuk = collect($db['obatMasukHeader'])->sum('total_nilai_beli');
        $asetStok = collect($db['obat'])->sum(fn($m) => $m['harga_beli'] * $m['stok_tersedia']);
        $jumlahMenipis = collect($db['obat'])->filter(fn($m) => $m['stok_tersedia'] <= $m['stok_minimum'])->count();

        return view('laporan.index', compact(
            'db', 'user', 'tab', 'riwayatJual', 'totalJual', 'totalMasuk', 'asetStok', 'jumlahMenipis'
        ));
    }

    public function backup()
    {
        $db = ApotekDataStore::get();
        $db['cadanganTerakhir'] = '17 Des 2026 • Manual Backup (Laravel)';
        ApotekDataStore::save($db);

        return response()->streamDownload(function () use ($db) {
            echo json_encode($db, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'backup-apotek-sr-farma-2026.json', ['Content-Type' => 'application/json']);
    }
}
