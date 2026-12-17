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
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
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
    line-height: 1.35;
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
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .pasien-table {
    width: 100%;
    min-width: 720px;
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

  .pasien-aksi-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
  }

  .pasien-btn-ubah {
    display: inline-flex;
    align-items: center;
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

  .pasien-btn-hapus {
    display: inline-flex;
    align-items: center;
    padding: 5px 11px;
    border-radius: 8px;
    border: 1px solid #FECDD3;
    background: #FFF1F2;
    color: #BE123C;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    text-decoration: none;
  }

  .pasien-btn-hapus:hover {
    background: #FFE4E6;
    border-color: #FDA4AF;
    color: #9F1239;
  }

  .pasien-empty-row td {
    text-align: center;
    padding: 36px 16px;
    color: #94A3B8;
    font-size: 13px;
  }

  @media (max-width: 640px) {
    .pasien-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .pasien-toolbar-right,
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
        : url('/pasien/create');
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
      <div class="note-box" style="background:var(--brand-soft); border-color:var(--brand-main); color:var(--brand-dark); margin-bottom:14px;">
        ✓ {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="err-box" style="margin-bottom:14px;">{{ session('error') }}</div>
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
              $updateUrl = route('pasien.update', ['idPasien' => $idPasien]);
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
                <div class="pasien-aksi-group">
                  <button
                    type="button"
                    class="pasien-btn-ubah btn-ubah-pasien"
                    data-action="{{ $updateUrl }}"
                    data-id="{{ $idPasien }}"
                    data-nama="{{ $namaPasien }}"
                    data-telepon="{{ $noTelepon }}"
                    data-alamat="{{ $alamatPasien }}"
                    data-catatan="{{ $catatanRaw }}">
                    Ubah
                  </button>

                  <a href="{{ route('pasien.delete', ['idPasien' => $idPasien]) }}" class="pasien-btn-hapus">
                    Hapus
                  </a>
                </div>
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

  <div class="overlay hidden" id="modal-ubah-pasien">
    <div class="dialog">
      <div class="dialog-head">
        <h3 id="edit-pasien-judul">Ubah Data Pasien</h3>
        <button type="button" class="icon-close" id="close-ubah-pasien" aria-label="Tutup">&times;</button>
      </div>

      <form method="POST" id="form-ubah-pasien" action="">
        @csrf
        @method('PUT')

        <div class="dialog-body">
          <div class="field">
            <label for="edit-nama-pasien">Nama Lengkap</label>
            <input type="text" id="edit-nama-pasien" name="nama_pasien" required />
          </div>

          <div class="field">
            <label for="edit-no-telepon">No. Telepon</label>
            <input type="text" id="edit-no-telepon" name="no_telepon" required />
          </div>

          <div class="field">
            <label for="edit-alamat-pasien">Alamat</label>
            <input type="text" id="edit-alamat-pasien" name="alamat" required />
          </div>

          <div class="field" style="margin-bottom:0;">
            <label for="edit-catatan-pasien">Catatan Pelayanan / Alergi</label>
            <textarea id="edit-catatan-pasien" name="catatan" rows="3"></textarea>
          </div>
        </div>

        <div class="dialog-foot">
          <button type="button" class="btn btn-ghost btn-sm" id="batal-ubah-pasien">Batal</button>
          <button type="submit" class="btn btn-solid btn-sm">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const searchInput = document.getElementById('pasien-q');
  const tbody = document.getElementById('pasien-tbody');
  const emptyRow = document.getElementById('pasien-empty-row');

  const modal = document.getElementById('modal-ubah-pasien');
  const form = document.getElementById('form-ubah-pasien');
  const judul = document.getElementById('edit-pasien-judul');
  const inputNama = document.getElementById('edit-nama-pasien');
  const inputTelepon = document.getElementById('edit-no-telepon');
  const inputAlamat = document.getElementById('edit-alamat-pasien');
  const inputCatatan = document.getElementById('edit-catatan-pasien');
  const btnClose = document.getElementById('close-ubah-pasien');
  const btnBatal = document.getElementById('batal-ubah-pasien');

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

  function closeModal() {
    modal?.classList.add('hidden');
  }

  searchInput?.addEventListener('input', applySearch);
  applySearch();

  document.querySelectorAll('.btn-ubah-pasien').forEach((btn) => {
    btn.addEventListener('click', function () {
      const action = btn.getAttribute('data-action') || '';
      const id = btn.getAttribute('data-id') || '';
      const nama = btn.getAttribute('data-nama') || '';
      const telepon = btn.getAttribute('data-telepon') || '';
      const alamat = btn.getAttribute('data-alamat') || '';
      const catatan = btn.getAttribute('data-catatan') || '';

      if (form) form.action = action;
      if (judul) judul.textContent = `Ubah Data Pasien (${id})`;
      if (inputNama) inputNama.value = nama;
      if (inputTelepon) inputTelepon.value = telepon;
      if (inputAlamat) inputAlamat.value = alamat;
      if (inputCatatan) inputCatatan.value = catatan;

      modal?.classList.remove('hidden');
    });
  });

  btnClose?.addEventListener('click', closeModal);
  btnBatal?.addEventListener('click', closeModal);
  modal?.addEventListener('click', function (e) {
    if (e.target === modal) closeModal();
  });
})();
</script>
@endpush