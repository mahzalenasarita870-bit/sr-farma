<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $db = ApotekDataStore::get();
        $peran = $request->query('peran', 'Pegawai Apotek');
        return view('auth.login', compact('db', 'peran'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'peran' => 'required|string',
        ]);

        $db = ApotekDataStore::get();
        $user = collect($db['pengguna'])->first(function ($u) use ($request) {
            return $u['username'] === trim($request->username)
                && $u['password_hash'] === $request->password
                && $u['peran'] === $request->peran
                && ($u['status_aktif'] ?? '') === 'Aktif';
        });

        if (!$user) {
            return back()->withInput()->with('error', 'Akun, kata sandi, atau peran belum sesuai.');
        }

        session(['apotek_user' => $user]);
        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->forget('apotek_user');
        return redirect()->route('login');
    }
}
