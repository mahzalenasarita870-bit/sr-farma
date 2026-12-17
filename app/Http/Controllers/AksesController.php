<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AksesController extends Controller
{
    public function index()
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        return view('akses.index', compact('db', 'user'));
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|max:10240',
        ]);

        $uploaded = $request->file('backup_file');
        $raw = $uploaded ? file_get_contents($uploaded->getRealPath()) : false;
        if ($raw === false || trim($raw) === '') {
            return back()->with('error', 'Berkas cadangan kosong atau gagal dibaca.');
        }

        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        $parsed = json_decode($raw, true);

        if (!is_array($parsed) || !isset($parsed['obat'], $parsed['penjualanHeader'])) {
            return back()->with('error', 'Berkas cadangan tidak sesuai struktur data.');
        }

        $parsed['cadanganTerakhir'] = ApotekDataStore::formatCadanganTerakhir(
            Carbon::now('Asia/Jakarta'),
            '(Dipulihkan)'
        );

        ApotekDataStore::save($parsed);
        return back()->with('success', 'Data berhasil dipulihkan.');
    }

    public function reset()
    {
        ApotekDataStore::reset();
        return back()->with('success', 'Seluruh data dikembalikan ke data awal.');
    }
}