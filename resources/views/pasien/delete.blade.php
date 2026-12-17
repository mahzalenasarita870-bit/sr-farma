@extends('layouts.app')
@section('title', 'Hapus Data Pasien — Apotek SR Farma')

@push('styles')
<style>
  .del-pasien-card {
    max-width: 600px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 24px 26px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
    min-width: 0;
  }

  .del-pasien-alert {
    background: #FFF1F2;
    border: 1px solid #FECDD3;
    border-radius: 14px;
    padding: 14px 16px;
    color: #9F1239;
    font-size: 12.5px;
    line-height: 1.55;
    margin-bottom: 18px;
  }

  .del-pasien-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px 18px;
    margin-bottom: 20px;
  }

  .del-pasien-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    border-bottom: 1px solid #E2E8F0;
    font-size: 13px;
  }

  .del-pasien-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  .del-pasien-label {
    color: #64748B;
    font-weight: 600;
  }

  .del-pasien-val {
    color: #0F172A;
    font-weight: 700;
    text-align: right;
    overflow-wrap: anywhere;
  }

  .del-pasien-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .del-pasien-btn-danger {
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

  .del-pasien-btn-danger:hover {
    background: #BE123C;
    border-color: #BE123C;
  }

  @media (max-width: 640px) {
    .del-pasien-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .del-pasien-row {
      flex-direction: column;
      gap: 3px;
    }
    .del-pasien-val {
      text-align: left;
    }
    .del-pasien-actions .btn,
    .del-pasien-actions .del-pasien-btn-danger {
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
  @endphp

  <div class="page-head">
    <div>
      <h1>Hapus Data Pasien</h1>
      <p>Konfirmasi penghapusan data pasien dari daftar Apotek SR Farma.</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  <div class="del-pasien-card">
    <div class="del-pasien-alert">
      <strong>Perhatian:</strong> Data pasien berikut akan dihapus dari daftar pasien aktif.
    </div>

    <div class="del-pasien-box">
      <div class="del-pasien-row">
        <span class="del-pasien-label">ID Pasien</span>
        <span class="del-pasien-val">{{ $pasien['id_pasien'] ?? '-' }}</span>
      </div>
      <div class="del-pasien-row">
        <span class="del-pasien-label">Nama Pasien</span>
        <span class="del-pasien-val">{{ $pasien['nama_pasien'] ?? '-' }}</span>
      </div>
      <div class="del-pasien-row">
        <span class="del-pasien-label">No. Telepon</span>
        <span class="del-pasien-val">{{ $pasien['no_telepon'] ?? '-' }}</span>
      </div>
      <div class="del-pasien-row">
        <span class="del-pasien-label">Alamat</span>
        <span class="del-pasien-val">{{ $pasien['alamat'] ?? '-' }}</span>
      </div>
    </div>

    <form method="POST" action="{{ route('pasien.destroy', $pasien['id_pasien']) }}">
      @csrf
      @method('DELETE')

      <div class="del-pasien-actions">
        <a href="{{ route('pasien.index') }}" class="btn btn-ghost btn-md">Batal</a>
        <button type="submit" class="del-pasien-btn-danger">&#128465; Ya, Hapus Pasien</button>
      </div>
    </form>
  </div>
@endsection