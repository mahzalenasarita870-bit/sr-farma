@extends('layouts.app')
@section('title', 'Data Pasien — Apotek SR Farma')

@push('styles')
<style>
  .pasien-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
  }

  .pasien-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }

  .pasien-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
  }

  .pasien-toolbar-right {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .pasien-search-box {
    position: relative;
    width: 245px;
    max-width: 100%;
  }

  .pasien-search-box input {
    width: 100%;
    height: 38px;
    padding: 6px 12px 6px 34px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 12.5px;
    font-family: inherit;
    box-sizing: border-box;
  }

  .pasien-search-box input:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .pasien-search-ico {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: #94A3B8;
    pointer-events: none;
  }

  .pasien-tbl-wrap {
    width: 100%;
    overflow-x: auto;
  }

  .pasien-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  .pasien-table th {
    text-align: left;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #94A3B8;
    padding: 0 12px 12px;
    border-bottom: 1px solid #E2E8F0;
    white-space: nowrap;
  }

  .pasien-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #0F172A;
  }

  .pasien-table td.nowrap-cell {
    white-space: nowrap;
  }

  .pasien-table tr:last-child td {
    border-bottom: none;
  }

  .pasien-btn-ubah {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
  }

  .pasien-btn-ubah:hover {
    border-color: #108962;
    color: #108962;
  }

  .pasien-empty-row td {
    text-align: center;
    padding: 36px 16px;
    color: #94A3B8;
    font-size: 13px;
  }

  @media (max-width: 640px) {
    .pasien-card {
      padding: 18px;
    }
    .pasien-search-box {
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

    $rows = collect($list ?? ($db['pasien'] ?? []))->values();
    $createUrl = \Illuminate\Support\Facades\Route::has('pasien.create')
        ? route('pasien.create')
        : (\Illuminate\Support\Facades\Route::has('pasien.form') ? route('pasien.form') : url('/pasien/create'));
  @endphp

  <div class="page-head">
    <div>
      <h1>Pengelolaan Data Pasien</h1>
      <p>Catat identitas dan riwayat pasien sesuai kebutuhan pelayanan apotek.</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  <div class="pasien-card">
    @if(session('success'))
      <div class="ok-box" style="margin-bottom:14px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="err-box" style="margin-bottom:14px;">{{ $errors->first() }}</div>
    @endif

    <div class="pasien-toolbar">
      <h2 class="pasien-card-title"><span>&#129489;&zwj;&#9877;&#65039;</span> Daftar Data Pasien Apotek SR Farma</h2>

      <div class="pasien-toolbar-right">
        <div class="pasien-search-box">
          <span class="pasien-search-ico">&#128269;</span>
          <input type="text" id="pasien-q" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama atau no. HP..." autocomplete="off" />
        </div>

        <a href="{{ $createUrl }}" class="btn btn-solid btn-sm" id="btn-tambah-pasien">+ Tambah Pasien</a>
      </div>
    </div>

    <div class="pasien-tbl-wrap">
      <table class="pasien-table" id="tabel-data-pasien">
        <thead>
          <tr>
            <th>ID Pasien</th>
            <th>Nama Lengkap</th>
            <th>No. Telepon</th>
            <th>Alamat</th>
            <th>Catatan Pelayanan / Alergi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="pasien-tbody">
          @foreach($rows as $p)
            @php
              $idPasien = $p['id_pasien'] ?? '';
              $namaPasien = $p['nama_pasien'] ?? '';
              $noTelepon = $p['no_telepon'] ?? '';
              $alamatPasien = $p['alamat'] ?? '';
              $catatanRaw = $p['catatan'] ?? ($p['catatan_alergi'] ?? ($p['catatan_riwayat'] ?? ''));
              $catatanDisplay = trim((string) $catatanRaw) === '' ? '-' : (string) $catatanRaw;
              $searchHaystack = strtolower($idPasien . ' ' . $namaPasien . ' ' . $noTelepon . ' ' . $alamatPasien . ' ' . $catatanDisplay);
              $editUrl = ($idPasien && \Illuminate\Support\Facades\Route::has('pasien.edit'))
                  ? route('pasien.edit', $idPasien)
                  : url('/pasien/' . urlencode($idPasien) . '/edit');
            @endphp
            <tr class="pasien-data-row"
              data-id="{{ $idPasien }}"
              data-search="{{ $searchHaystack }}">
              <td class="nowrap-cell"><strong>{{ $idPasien }}</strong></td>
              <td class="nowrap-cell col-nama"><strong>{{ $namaPasien }}</strong></td>
              <td class="nowrap-cell col-telepon">{{ $noTelepon }}</td>
              <td class="col-alamat">{{ $alamatPasien }}</td>
              <td class="col-catatan">{{ $catatanDisplay }}</td>
              <td class="nowrap-cell">
                <a href="{{ $editUrl }}" class="pasien-btn-ubah">Ubah</a>
              </td>
            </tr>
          @endforeach

          <tr class="pasien-empty-row" id="pasien-empty-row" style="{{ $rows->count() === 0 ? '' : 'display:none;' }}">
            <td colspan="6">Tidak ada data pasien yang sesuai dengan pencarian.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const searchInput = document.getElementById('pasien-q');
  const tbody = document.getElementById('pasien-tbody');
  const emptyRow = document.getElementById('pasien-empty-row');

  function applySearch() {
    const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const rows = tbody ? Array.from(tbody.querySelectorAll('.pasien-data-row')) : [];
    let visible = 0;

    rows.forEach((row) => {
      const hay = row.getAttribute('data-search') || '';
      const match = !q || hay.includes(q);
      row.style.display = match ? '' : 'none';
      if (match) visible += 1;
    });

    if (emptyRow) {
      emptyRow.style.display = visible === 0 ? '' : 'none';
    }
  }

  searchInput?.addEventListener('input', applySearch);
  applySearch();
})();
</script>
@endpush