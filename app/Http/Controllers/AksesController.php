<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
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
        $request->validate(['backup_file' => 'required|file']);
        $parsed = json_decode($request->file('backup_file')->get(), true);
        if (!is_array($parsed) || !isset($parsed['obat'], $parsed['penjualanHeader'])) {
            return back()->with('error', 'Berkas cadangan tidak sesuai struktur data.');
        }
        ApotekDataStore::save($parsed);
        return back()->with('success', 'Data berhasil dipulihkan.');
    }

    public function reset()
    {
        ApotekDataStore::reset();
        return back()->with('success', 'Seluruh data dikembalikan ke data awal.');
    }
}
