<?php

namespace App\Services;

use Carbon\Carbon;

class ApotekDataStore
{
    public static function formatCadanganTerakhir(?Carbon $waktu = null): string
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

        return $hari . ', ' . $now->format('j') . ' ' . $bulan . ' ' . $now->format('Y') . ' • ' . $now->format('H:i') . ' WIB (Otomatis)';
    }

    public static function loadSeed(): array
    {
        $base = base_path('data');
        $obat = json_decode(file_get_contents($base . '/obat.json'), true) ?: [];
        $pasien = json_decode(file_get_contents($base . '/pasien.json'), true) ?: [];
        $distributor = json_decode(file_get_contents($base . '/distributor.json'), true) ?: [];
        $trx = json_decode(file_get_contents($base . '/transaksi.json'), true) ?: [];

        $cadanganDefault = self::formatCadanganTerakhir(
            Carbon::now('Asia/Jakarta')->setTime(9, 0)
        );

        return [
            'obat' => $obat,
            'pasien' => $pasien,
            'distributor' => $distributor,
            'pengguna' => $trx['pengguna'] ?? [],
            'obatMasukHeader' => $trx['obatMasukHeader'] ?? [],
            'detailObatMasuk' => $trx['detailObatMasuk'] ?? [],
            'penjualanHeader' => $trx['penjualanHeader'] ?? [],
            'detailPenjualan' => $trx['detailPenjualan'] ?? [],
            'cadanganTerakhir' => $trx['cadanganTerakhir'] ?? $cadanganDefault,
        ];
    }

    public static function get(): array
    {
        if (!session()->has('apotek_db')) {
            session(['apotek_db' => self::loadSeed()]);
        }

        $db = session('apotek_db');
        if (!is_array($db)) {
            $db = self::loadSeed();
            session(['apotek_db' => $db]);
        }

        return $db;
    }

    public static function save(array $db): void
    {
        session(['apotek_db' => $db]);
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