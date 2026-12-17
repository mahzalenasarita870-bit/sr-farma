@extends('layouts.app')
@section('title', 'Data & Stok Obat — Apotek SR Farma')

@push('styles')
<style>
  .obat-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
  }

  .obat-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }

  .obat-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
  }

  .obat-toolbar-right {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .obat-select {
    height: 38px;
    padding: 6px 12px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 12.5px;
    font-weight: 600;
    font-family: inherit;
    box-sizing: border-box;
  }

  .obat-search-box {
    position: relative;
    width: 245px;
    max-width: 100%;
  }

  .obat-search-box input {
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

  .obat-search-box input:focus,
  .obat-select:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .obat-search-ico {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: #94A3B8;
    pointer-events: none;
  }

  .obat-tbl-wrap {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .obat-table {
    width: 100%;
    min-width: 780px;
    border-collapse: collapse;
    font-size: 13px;
  }

  .obat-table th {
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

  .obat-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #0F172A;
  }

  .obat-table td.nowrap-cell {
    white-space: nowrap;
  }

  .obat-table tr:last-child td {
    border-bottom: none;
  }

  .obat-sub {
    display: block;
    font-size: 11.5px;
    color: #64748B;
    margin-top: 2px;
  }

  .obat-aksi-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
  }

  .obat-btn-ubah {
    padding: 5px 12px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
  }

  .obat-btn-ubah:hover {
    border-color: #108962;
    color: #108962;
  }

  .obat-btn-hapus {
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

  .obat-btn-hapus:hover {
    background: #FFE4E6;
    border-color: #FDA4AF;
    color: #9F1239;
  }

  /* Modal Ubah Obat */
  .obat-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 999;
  }

  .obat-modal-backdrop.is-open {
    display: flex;
  }

  .obat-modal {
    width: 100%;
    max-width: 620px;
    max-height: 90vh;
    overflow-y: auto;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 24px 26px;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
    box-sizing: border-box;
  }

  .obat-modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 14px;
    margin-bottom: 18px;
    border-bottom: 1px solid #F1F5F9;
  }

  .obat-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 16px;
  }

  .obat-form-full {
    grid-column: 1 / -1;
  }

  .obat-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
  }

  .obat-input,
  .obat-select-modal {
    display: block;
    width: 100%;
    height: 38px;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 13px;
    font-family: inherit;
    box-sizing: border-box;
  }

  .obat-input:focus,
  .obat-select-modal:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .obat-modal-foot {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
  }

  @media (max-width: 640px) {
    .obat-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .obat-toolbar-right,
    .obat-search-box,
    .obat-select {
      width: 100%;
    }
    .obat-form-grid {
      grid-template-columns: 1fr;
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

    $filterStatus = strtoupper((string) ($filter ?? request('filter', 'ALL')));
    $querySearch = strtolower(trim((string) ($q ?? request('q', ''))));
    $obatRows = collect($db['obat'] ?? [])->where('status_aktif', 'Aktif');
  @endphp

  <div class="page-head">
    <div>
      <h1>Data Master &amp; Stok Obat</h1>
      <p>Kelola daftar obat, harga beli &amp; harga jual terpisah, serta batas stok minimum.</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  @if(session('success'))
    <div class="ok-box" style="margin-bottom:14px;">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="err-box" style="margin-bottom:14px;">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="err-box" style="margin-bottom:14px;">{{ $errors->first() }}</div>
  @endif

  <div class="obat-card">
    <div class="obat-toolbar">
      <h2 class="obat-card-title"><span>&#128138;</span> Daftar Master Obat, Harga &amp; Status Stok</h2>

      <div class="obat-toolbar-right">
        <select id="obat-filter-status" class="obat-select" aria-label="Filter status stok">
          <option value="ALL" {{ $filterStatus === 'ALL' ? 'selected' : '' }}>Semua Status Stok</option>
          <option value="AMAN" {{ $filterStatus === 'AMAN' ? 'selected' : '' }}>Stok Aman</option>
          <option value="MINIM" {{ $filterStatus === 'MINIM' ? 'selected' : '' }}>Stok Minim</option>
          <option value="HABIS" {{ $filterStatus === 'HABIS' ? 'selected' : '' }}>Stok Habis</option>
        </select>

        <div class="obat-search-box">
          <span class="obat-search-ico">&#128269;</span>
          <input type="text" id="obat-q" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama, kategori, kode..." autocomplete="off" />
        </div>

        <a href="{{ route('obat.create') }}" class="btn btn-solid btn-sm">+ Tambah Obat Baru</a>
      </div>
    </div>

    <div class="obat-tbl-wrap">
      <table class="obat-table" id="tabel-master-obat">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Obat &amp; Dosis</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Min</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="obat-tbody">
          @forelse($obatRows as $m)
            @php
              $kode = $m['kode_obat'] ?? '';
              $nama = $m['nama_obat'] ?? '';
              $dosis = $m['dosis'] ?? '';
              $satuan = $m['satuan'] ?? '';
              $kategori = $m['kategori'] ?? '';
              $hargaBeli = (int) ($m['harga_beli'] ?? 0);
              $hargaJual = (int) ($m['harga_jual'] ?? 0);
              $stok = (int) ($m['stok_tersedia'] ?? 0);
              $min = (int) ($m['stok_minimum'] ?? 0);
              $st = \App\Services\ApotekDataStore::statusStok($m);

              $statusKey = 'AMAN';
              if ($stok <= 0) {
                  $statusKey = 'HABIS';
              } elseif ($stok <= $min) {
                  $statusKey = 'MINIM';
              }

              $haystack = strtolower($kode . ' ' . $nama . ' ' . $dosis . ' ' . $kategori . ' ' . $satuan);
            @endphp
            <tr class="obat-data-row"
              data-status="{{ $statusKey }}"
              data-search="{{ $haystack }}">
              <td class="nowrap-cell"><strong>{{ $kode }}</strong></td>
              <td>
                <strong>{{ $nama }}</strong>
                <span class="obat-sub">{{ $dosis }} &bull; {{ $satuan }}</span>
              </td>
              <td>{{ $kategori }}</td>
              <td class="nowrap-cell">Rp {{ number_format($hargaBeli, 0, ',', '.') }}</td>
              <td class="nowrap-cell"><strong>Rp {{ number_format($hargaJual, 0, ',', '.') }}</strong></td>
              <td class="nowrap-cell"><strong>{{ $stok }} {{ $satuan }}</strong></td>
              <td class="nowrap-cell">{{ $min }} {{ $satuan }}</td>
              <td class="nowrap-cell">
                <span class="pill {{ $st['cls'] }}">{!! $st['icon'] !!} {{ $st['label'] }}</span>
              </td>
              <td class="nowrap-cell">
                <div class="obat-aksi-group">
                  <button type="button" class="obat-btn-ubah"
                    data-kode="{{ $kode }}"
                    data-nama="{{ $nama }}"
                    data-dosis="{{ $dosis }}"
                    data-satuan="{{ $satuan }}"
                    data-kategori="{{ $kategori }}"
                    data-harga-beli="{{ $hargaBeli }}"
                    data-harga-jual="{{ $hargaJual }}"
                    data-stok="{{ $stok }}"
                    data-min="{{ $min }}">
                    Ubah
                  </button>

                  <a href="{{ route('obat.delete', $kode) }}" class="obat-btn-hapus">
                    Hapus
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" style="text-align:center; color:#94A3B8; padding:22px 12px;">
                Belum ada data obat aktif.
              </td>
            </tr>
          @endforelse

          <tr id="obat-not-found" style="display:none;">
            <td colspan="9" style="text-align:center; color:#64748B; padding:24px 12px;" id="obat-not-found-text">
              Barang tidak ditemukan.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Ubah Data & Harga Obat -->
  <div class="obat-modal-backdrop" id="obat-modal" aria-hidden="true">
    <div class="obat-modal">
      <div class="obat-modal-head">
        <div style="display:flex; align-items:center; gap:10px;">
          <span style="font-size:18px; line-height:1;">&#128138;</span>
          <h2 style="margin:0; font-size:16px; font-weight:800; color:#0F172A;" id="obat-modal-title">Ubah Data Obat</h2>
        </div>
        <span class="pill pill-ok">Master Obat</span>
      </div>

      <form method="POST" action="" id="form-ubah-obat">
        @csrf
        @method('PUT')

        <div class="obat-form-grid">
          <div>
            <label class="obat-label" for="obat_kode">Kode Obat</label>
            <input type="text" id="obat_kode" name="kode_obat" class="obat-input" readonly />
          </div>

          <div>
            <label class="obat-label" for="obat_kategori">Kategori</label>
            <input type="text" id="obat_kategori" name="kategori" class="obat-input" required />
          </div>

          <div class="obat-form-full">
            <label class="obat-label" for="obat_nama">Nama Obat</label>
            <input type="text" id="obat_nama" name="nama_obat" class="obat-input" required />
          </div>

          <div>
            <label class="obat-label" for="obat_dosis">Dosis</label>
            <input type="text" id="obat_dosis" name="dosis" class="obat-input" required />
          </div>

          <div>
            <label class="obat-label" for="obat_satuan">Satuan</label>
            <input type="text" id="obat_satuan" name="satuan" class="obat-input" required />
          </div>

          <div>
            <label class="obat-label" for="obat_harga_beli">Harga Beli (Rp)</label>
            <input type="number" id="obat_harga_beli" name="harga_beli" class="obat-input" min="0" required />
          </div>

          <div>
            <label class="obat-label" for="obat_harga_jual">Harga Jual (Rp)</label>
            <input type="number" id="obat_harga_jual" name="harga_jual" class="obat-input" min="0" required />
          </div>

          <div>
            <label class="obat-label" for="obat_stok">Stok Tersedia</label>
            <input type="number" id="obat_stok" name="stok_tersedia" class="obat-input" min="0" required />
          </div>

          <div>
            <label class="obat-label" for="obat_min">Batas Stok Minimum</label>
            <input type="number" id="obat_min" name="stok_minimum" class="obat-input" min="0" required />
          </div>
        </div>

        <div class="obat-modal-foot">
          <button type="button" class="btn btn-ghost btn-md" id="btn-batal-obat">Batal</button>
          <button type="submit" class="btn btn-solid btn-md">&#10003; Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const filterSelect = document.getElementById('obat-filter-status');
  const searchInput = document.getElementById('obat-q');
  const rows = Array.from(document.querySelectorAll('#obat-tbody .obat-data-row'));
  const notFoundRow = document.getElementById('obat-not-found');
  const notFoundText = document.getElementById('obat-not-found-text');

  const modal = document.getElementById('obat-modal');
  const formObat = document.getElementById('form-ubah-obat');
  const btnBatal = document.getElementById('btn-batal-obat');
  const updateBaseUrl = @json(url('/obat'));

  function applyFilters() {
    const selectedStatus = (filterSelect?.value || 'ALL').toUpperCase();
    const rawQ = (searchInput?.value || '').trim();
    const q = rawQ.toLowerCase();
    let visibleCount = 0;

    rows.forEach((row) => {
      const rowStatus = (row.getAttribute('data-status') || '').toUpperCase();
      const hay = row.getAttribute('data-search') || '';
      const matchStatus = selectedStatus === 'ALL' || rowStatus === selectedStatus;
      const matchQuery = !q || hay.includes(q);
      const isMatch = matchStatus && matchQuery;
      row.style.display = isMatch ? '' : 'none';
      if (isMatch) visibleCount += 1;
    });

    if (notFoundRow && rows.length > 0) {
      if (visibleCount === 0) {
        if (notFoundText) {
          notFoundText.textContent = rawQ
            ? 'Barang tidak ditemukan untuk pencarian "' + rawQ + '".'
            : 'Barang tidak ditemukan untuk filter status yang dipilih.';
        }
        notFoundRow.style.display = '';
      } else {
        notFoundRow.style.display = 'none';
      }
    }
  }

  document.querySelectorAll('.obat-btn-ubah').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!modal || !formObat) return;
      const kode = btn.getAttribute('data-kode') || '';
      formObat.action = updateBaseUrl + '/' + encodeURIComponent(kode);

      document.getElementById('obat_kode').value = kode;
      document.getElementById('obat_nama').value = btn.getAttribute('data-nama') || '';
      document.getElementById('obat_dosis').value = btn.getAttribute('data-dosis') || '';
      document.getElementById('obat_satuan').value = btn.getAttribute('data-satuan') || '';
      document.getElementById('obat_kategori').value = btn.getAttribute('data-kategori') || '';
      document.getElementById('obat_harga_beli').value = btn.getAttribute('data-harga-beli') || '0';
      document.getElementById('obat_harga_jual').value = btn.getAttribute('data-harga_jual') || '0';
      document.getElementById('obat_stok').value = btn.getAttribute('data-stok') || '0';
      document.getElementById('obat_min').value = btn.getAttribute('data-min') || '0';

      modal.classList.add('is-open');
    });
  });

  filterSelect?.addEventListener('change', applyFilters);
  searchInput?.addEventListener('input', applyFilters);

  btnBatal?.addEventListener('click', () => {
    modal?.classList.remove('is-open');
  });

  modal?.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.remove('is-open');
    }
  });

  applyFilters();
})();
</script>
@endpush