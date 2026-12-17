<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Carbon\Carbon;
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
        $bulanIndo = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];
        $nowWib = Carbon::now('Asia/Jakarta');
        $tglLabel = $nowWib->format('j') . ' '
            . ($bulanIndo[(int) $nowWib->format('n')] ?? $nowWib->format('M')) . ' '
            . $nowWib->format('Y') . ' • '
            . $nowWib->format('H.i') . ' WIB';

        $db = ApotekDataStore::get();
        $db['cadanganTerakhir'] = $tglLabel . ' • Manual Backup';
        ApotekDataStore::save($db);

        $json = json_encode($db, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $filename = 'backup-apotek-sr-farma-' . $nowWib->format('Y-m-d') . '.json';

        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response($json, 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}