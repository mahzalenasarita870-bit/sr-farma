@extends('layouts.app')
@section('title', 'Hapus Data Obat — Apotek SR Farma')

@push('styles')
<style>
  .del-card {
    max-width: 620px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 24px 26px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
    min-width: 0;
  }

  .del-alert {
    background: #FFF1F2;
    border: 1px solid #FECDD3;
    border-radius: 14px;
    padding: 14px 16px;
    color: #9F1239;
    font-size: 12.5px;
    line-height: 1.55;
    margin-bottom: 18px;
  }

  .del-meta-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px 18px;
    margin-bottom: 20px;
  }

  .del-meta-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    border-bottom: 1px solid #E2E8F0;
    font-size: 13px;
  }

  .del-meta-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  .del-meta-label {
    color: #64748B;
    font-weight: 600;
  }

  .del-meta-val {
    color: #0F172A;
    font-weight: 700;
    text-align: right;
  }

  .del-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .del-btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 40px;
    padding: 0 18px;
    border-radius: 10px;
    border: 1px solid #E11D48;
    background: #E11D48;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
  }

  .del-btn-danger:hover {
    background: #BE123C;
    border-color: #BE123C;
  }

  @media (max-width: 640px) {
    .del-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .del-meta-row {
      flex-direction: column;
      gap: 3px;
    }
    .del-meta-val {
      text-align: left;
    }
    .del-actions .btn,
    .del-actions .del-btn-danger {
      width: 100%;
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
        . ' • '
        . $nowWib->format('H.i')
        . ' WIB';

    $st = \App\Services\ApotekDataStore::statusStok($obat);
  @endphp

  <div class="page-head">
    <div>
      <h1>Hapus Data Obat</h1>
      <p>Konfirmasi penghapusan obat dari daftar master &amp; stok Apotek SR Farma.</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  <div class="del-card">
    <div class="del-alert">
      <strong>Perhatian:</strong> Tindakan ini akan menghapus data obat berikut dari daftar aktif di penyimpanan saat ini. Pastikan obat memang sudah tidak digunakan.
    </div>

    <div class="del-meta-box">
      <div class="del-meta-row">
        <span class="del-meta-label">Kode Obat</span>
        <span class="del-meta-val">{{ $obat['kode_obat'] ?? '-' }}</span>
      </div>
      <div class="del-meta-row">
        <span class="del-meta-label">Nama Obat &amp; Dosis</span>
        <span class="del-meta-val">{{ $obat['nama_obat'] ?? '-' }} ({{ $obat['dosis'] ?? '-' }})</span>
      </div>
      <div class="del-meta-row">
        <span class="del-meta-label">Kategori</span>
        <span class="del-meta-val">{{ $obat['kategori'] ?? '-' }}</span>
      </div>
      <div class="del-meta-row">
        <span class="del-meta-label">Harga Beli / Jual</span>
        <span class="del-meta-val">
          Rp {{ number_format((int) ($obat['harga_beli'] ?? 0), 0, ',', '.') }} /
          Rp {{ number_format((int) ($obat['harga_jual'] ?? 0), 0, ',', '.') }}
        </span>
      </div>
      <div class="del-meta-row">
        <span class="del-meta-label">Sisa Stok</span>
        <span class="del-meta-val">
          {{ (int) ($obat['stok_tersedia'] ?? 0) }} {{ $obat['satuan'] ?? '' }}
          <span class="pill {{ $st['cls'] }}" style="margin-left:6px;">{!! $st['icon'] !!} {{ $st['label'] }}</span>
        </span>
      </div>
    </div>

    <form method="POST" action="{{ route('obat.destroy', $obat['kode_obat']) }}">
      @csrf
      @method('DELETE')

      <div class="del-actions">
        <a href="{{ route('obat.index') }}" class="btn btn-ghost btn-md">Batal</a>
        <button type="submit" class="del-btn-danger">&#128465; Ya, Hapus Obat</button>
      </div>
    </form>
  </div>
@endsection