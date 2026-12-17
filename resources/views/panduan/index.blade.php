@extends('layouts.app')
@section('title', 'Panduan Singkat — Apotek SR Farma')

@push('styles')
<style>
  .panduan-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 26px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
  }

  .panduan-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
  }

  .panduan-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
  }

  .panduan-q-icon {
    color: #E11D48;
    font-weight: 800;
    font-size: 15px;
  }

  .panduan-badge-ramah {
    background: #DCFCE7;
    color: #15803D;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .panduan-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 32px;
    align-items: start;
  }

  .panduan-step-block {
    margin-bottom: 18px;
  }

  .panduan-step-block:last-child {
    margin-bottom: 0;
  }

  .panduan-step-title {
    margin: 0 0 8px;
    font-size: 14px;
    font-weight: 800;
    color: #0F172A;
  }

  .panduan-step-desc {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.6;
    color: #475569;
  }

  .panduan-status-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .panduan-status-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12.5px;
    line-height: 1.55;
    color: #475569;
  }

  .panduan-status-item .pill {
    flex-shrink: 0;
    margin-top: 1px;
  }

  @media (max-width: 820px) {
    .panduan-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 640px) {
    .panduan-card {
      padding: 18px;
    }
  }
</style>
@endpush

@section('content')
  @php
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
    $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
    $labelHariTanggal = ($hariIndo[$nowWib->format('l')] ?? $nowWib->format('l'))
        . ', '
        . $nowWib->format('j')
        . ' '
        . ($bulanIndo[(int) $nowWib->format('n')] ?? $nowWib->format('M'))
        . ' '
        . $nowWib->format('Y')
        . ' • 08.00–23.00 WIB';
  @endphp

  <div class="page-head">
    <div>
      <h1>Panduan Singkat Pengguna</h1>
      <p>Petunjuk langkah demi langkah penggunaan sistem untuk staf apotek (NFR-01).</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  <div class="panduan-card">
    <div class="panduan-card-head">
      <h2 class="panduan-card-title">
        <span class="panduan-q-icon">?</span>
        <span>Panduan Penggunaan Singkat &mdash; Apotek SR Farma</span>
      </h2>
      <span class="panduan-badge-ramah">Ramah Pemula</span>
    </div>

    <div class="panduan-grid">
      <div>
        <div class="panduan-step-block">
          <h3 class="panduan-step-title">1. Cara Mencatat Penjualan Obat</h3>
          <p class="panduan-step-desc">
            Buka menu <strong>Penjualan Obat (Kasir)</strong>, ketik nama obat, klik kartu obat untuk masuk ke keranjang, sesuaikan jumlah, isi uang diterima, lalu klik <strong>Simpan Transaksi &amp; Cetak Struk</strong>. Stok berkurang otomatis.
          </p>
        </div>

        <div class="panduan-step-block">
          <h3 class="panduan-step-title">2. Cara Mencatat Obat Masuk</h3>
          <p class="panduan-step-desc">
            Buka menu <strong>Catat Obat Masuk</strong>, isi tanggal, nomor faktur distributor, nama distributor, pilih obat, jumlah diterima, dan harga beli. Klik simpan agar stok bertambah otomatis.
          </p>
        </div>
      </div>

      <div>
        <h3 class="panduan-step-title">3. Arti Warna Status Stok Obat</h3>
        <div class="panduan-status-list">
          <div class="panduan-status-item">
            <span class="pill pill-ok">&bull; Stok Aman</span>
            <span>Jumlah stok berada di atas batas minimum.</span>
          </div>

          <div class="panduan-status-item">
            <span class="pill pill-warn">&#9650; Stok Minim</span>
            <span>Stok sama dengan atau di bawah batas minimum; segera pesan ke distributor.</span>
          </div>

          <div class="panduan-status-item">
            <span class="pill pill-danger">&#10005; Stok Habis</span>
            <span>Stok 0; sistem otomatis mencegah penjualan agar stok tidak minus (BR-01).</span>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection