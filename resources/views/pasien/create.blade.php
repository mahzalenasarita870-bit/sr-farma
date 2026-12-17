@extends('layouts.app')
@section('title', 'Pengelolaan Data Pasien — Apotek SR Farma')

@push('styles')
<style>
  .pasien-form-wrap {
    max-width: 680px;
    margin: 22px auto 0;
  }

  .pasien-form-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 26px 30px 28px;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    box-sizing: border-box;
  }

  .pasien-form-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
  }

  .pasien-form-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
  }

  .pasien-field {
    margin-bottom: 16px;
  }

  .pasien-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 7px;
  }

  .pasien-input,
  .pasien-textarea {
    display: block;
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 13px;
    font-family: inherit;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .pasien-input {
    height: 42px;
  }

  .pasien-input[readonly] {
    background: #FFFFFF;
    color: #0F172A;
  }

  .pasien-textarea {
    min-height: 78px;
    resize: vertical;
    line-height: 1.5;
  }

  .pasien-input:focus,
  .pasien-textarea:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .pasien-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    margin-top: 20px;
  }

  @media (max-width: 640px) {
    .pasien-form-card {
      padding: 20px 18px;
      border-radius: 16px;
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

    $dbData = $db ?? \App\Services\ApotekDataStore::get();
    $pasienEdit = $pasien ?? null;
    $existingIds = collect($dbData['pasien'] ?? [])->pluck('id_pasien')->filter();
    $maxNum = $existingIds
        ->map(function ($id) {
            if (preg_match('/(\d+)$/', (string) $id, $m)) {
                return (int) $m[1];
            }
            return 0;
        })
        ->max() ?? 0;
    $autoIdPasien = $nextId
        ?? ($pasienEdit['id_pasien'] ?? ('PSN-' . str_pad((string) ($maxNum + 1), 3, '0', STR_PAD_LEFT)));

    $catatanAwal = $pasienEdit['catatan']
        ?? ($pasienEdit['catatan_alergi']
        ?? ($pasienEdit['catatan_riwayat'] ?? ''));

    $formAction = $pasienEdit
        ? (\Illuminate\Support\Facades\Route::has('pasien.update')
            ? route('pasien.update', $pasienEdit['id_pasien'])
            : url('/pasien/' . urlencode($pasienEdit['id_pasien'])))
        : (\Illuminate\Support\Facades\Route::has('pasien.store')
            ? route('pasien.store')
            : url('/pasien'));
  @endphp

  <div class="page-head">
    <div>
      <h1>Pengelolaan Data Pasien</h1>
      <p>Formulir pencatatan identitas dan riwayat pelayanan pasien.</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  <div class="pasien-form-wrap">
    <div class="pasien-form-card">
      <div class="pasien-form-head">
        <span style="font-size:18px; line-height:1;">&#129489;&zwj;&#9877;&#65039;</span>
        <h2 class="pasien-form-title">Tambah / Perbarui Data Pasien (FR-02)</h2>
      </div>

      @if($errors->any())
        <div class="err-box" style="margin-bottom:16px;">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ $formAction }}" id="form-data-pasien">
        @csrf
        @if($pasienEdit)
          @method('PUT')
        @endif

        <div class="pasien-field">
          <label class="pasien-label" for="id_pasien">ID Pasien (Otomatis)</label>
          <input type="text" id="id_pasien" name="id_pasien" class="pasien-input"
            value="{{ old('id_pasien', $autoIdPasien) }}" readonly />
        </div>

        <div class="pasien-field">
          <label class="pasien-label" for="nama_pasien">Nama Lengkap Pasien</label>
          <input type="text" id="nama_pasien" name="nama_pasien" class="pasien-input"
            value="{{ old('nama_pasien', $pasienEdit['nama_pasien'] ?? '') }}"
            placeholder="Contoh: Ibu Nurhayati" required />
        </div>

        <div class="pasien-field">
          <label class="pasien-label" for="no_telepon">Nomor Telepon / WhatsApp</label>
          <input type="text" id="no_telepon" name="no_telepon" class="pasien-input"
            value="{{ old('no_telepon', $pasienEdit['no_telepon'] ?? '') }}"
            placeholder="Contoh: 081377554433" required />
        </div>

        <div class="pasien-field">
          <label class="pasien-label" for="alamat">Alamat Lengkap</label>
          <input type="text" id="alamat" name="alamat" class="pasien-input"
            value="{{ old('alamat', $pasienEdit['alamat'] ?? '') }}"
            placeholder="Contoh: Desa Paloh Lada, Kec. Dewantara" required />
        </div>

        <div class="pasien-field">
          <label class="pasien-label" for="catatan">Catatan Pelayanan / Riwayat Alergi (Opsional)</label>
          <textarea id="catatan" name="catatan" class="pasien-textarea"
            placeholder="Contoh: Kontrol hipertensi rutin; tidak ada alergi tercatat">{{ old('catatan', $catatanAwal) }}</textarea>
        </div>

        <div class="pasien-form-actions">
          <a href="{{ route('pasien.index') }}" class="btn btn-ghost btn-md">Batal</a>
          <button type="submit" class="btn btn-solid btn-md">&#10003; Simpan Data Pasien</button>
        </div>
      </form>
    </div>
  </div>
@endsection