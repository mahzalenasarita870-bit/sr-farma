<?php

namespace App\Http\Controllers;

use App\Services\ApotekDataStore;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $q = trim((string) $request->query('q', ''));
        $qLower = strtolower($q);

        $list = collect($db['pasien'] ?? [])->filter(function ($p) use ($qLower) {
            if ($qLower === '') {
                return true;
            }
            $catatan = (string) ($p['catatan'] ?? ($p['catatan_riwayat'] ?? ''));
            return str_contains(strtolower((string) ($p['nama_pasien'] ?? '')), $qLower)
                || str_contains(strtolower((string) ($p['no_telepon'] ?? '')), $qLower)
                || str_contains(strtolower((string) ($p['id_pasien'] ?? '')), $qLower)
                || str_contains(strtolower((string) ($p['alamat'] ?? '')), $qLower)
                || str_contains(strtolower($catatan), $qLower);
        })->values();

        $nextId = $this->generateNextId($db['pasien'] ?? []);

        return view('pasien.index', compact('db', 'user', 'list', 'q', 'nextId'));
    }

    public function create()
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $nextId = $this->generateNextId($db['pasien'] ?? []);

        return view('pasien.create', compact('db', 'user', 'nextId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pasien' => 'required|string|max:50',
            'nama_pasien' => 'required|string|max:150',
            'no_telepon' => 'required|string|max:40',
            'alamat' => 'required|string|max:255',
            'catatan' => 'nullable|string|max:1000',
            'catatan_riwayat' => 'nullable|string|max:1000',
        ]);

        $catatanFinal = trim((string) ($validated['catatan'] ?? ($validated['catatan_riwayat'] ?? '')));

        $db = ApotekDataStore::get();
        $db['pasien'] = $db['pasien'] ?? [];
        $db['pasien'][] = [
            'id_pasien' => trim((string) $validated['id_pasien']),
            'nama_pasien' => trim((string) $validated['nama_pasien']),
            'no_telepon' => trim((string) $validated['no_telepon']),
            'alamat' => trim((string) $validated['alamat']),
            'catatan' => $catatanFinal,
            'catatan_riwayat' => $catatanFinal,
        ];

        ApotekDataStore::save($db);

        return redirect()->route('pasien.index')->with('success', 'Data pasien tersimpan.');
    }

    public function update(Request $request, string $idPasien)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:150',
            'no_telepon' => 'required|string|max:40',
            'alamat' => 'required|string|max:255',
            'catatan' => 'nullable|string|max:1000',
            'catatan_riwayat' => 'nullable|string|max:1000',
        ]);

        $catatanFinal = trim((string) ($validated['catatan'] ?? ($validated['catatan_riwayat'] ?? '')));

        $db = ApotekDataStore::get();
        $pasienList = $db['pasien'] ?? [];
        $idx = collect($pasienList)->search(fn($p) => (string) ($p['id_pasien'] ?? '') === $idPasien);

        if ($idx !== false) {
            $pasienList[$idx] = array_merge($pasienList[$idx], [
                'nama_pasien' => trim((string) $validated['nama_pasien']),
                'no_telepon' => trim((string) $validated['no_telepon']),
                'alamat' => trim((string) $validated['alamat']),
                'catatan' => $catatanFinal,
                'catatan_riwayat' => $catatanFinal,
            ]);
            $db['pasien'] = array_values($pasienList);
            ApotekDataStore::save($db);
        }

        return redirect()->route('pasien.index')->with('success', 'Data pasien diperbarui.');
    }

    public function delete(string $idPasien)
    {
        $db = ApotekDataStore::get();
        $user = session('apotek_user');
        $isOwner = ($user['peran'] ?? '') === 'Pemilik / Apoteker';

        $pasien = collect($db['pasien'] ?? [])->firstWhere('id_pasien', $idPasien);
        if (!$pasien) {
            return redirect()->route('pasien.index')->with('error', 'Data pasien tidak ditemukan.');
        }

        return view('pasien.delete', compact('db', 'user', 'isOwner', 'pasien'));
    }

    public function destroy(string $idPasien)
    {
        $db = ApotekDataStore::get();
        $db['pasien'] = $db['pasien'] ?? [];

        $idx = collect($db['pasien'])->search(fn($p) => (string) ($p['id_pasien'] ?? '') === (string) $idPasien);
        if ($idx === false) {
            return redirect()->route('pasien.index')->with('error', 'Data pasien tidak ditemukan.');
        }

        $namaPasien = $db['pasien'][$idx]['nama_pasien'] ?? $idPasien;
        array_splice($db['pasien'], $idx, 1);
        $db['pasien'] = array_values($db['pasien']);

        ApotekDataStore::save($db);

        return redirect()->route('pasien.index')->with('success', 'Data pasien "' . $namaPasien . '" berhasil dihapus.');
    }

    private function generateNextId(array $pasienList): string
    {
        $maxNum = collect($pasienList)->map(function ($item) {
            if (preg_match('/(\d+)$/', (string) ($item['id_pasien'] ?? ''), $m)) {
                return (int) $m[1];
            }
            return 0;
        })->max() ?? 0;

        return 'PSN-' . str_pad((string) ($maxNum + 1), 3, '0', STR_PAD_LEFT);
    }
}