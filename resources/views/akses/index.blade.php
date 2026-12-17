@extends('layouts.app')
@section('title', 'Hak Akses & Cadangan — Apotek SR Farma')

@push('styles')
<style>
  .akses-split {
    display: grid;
    grid-template-columns: minmax(0, 1.12fr) minmax(0, 0.92fr);
    gap: 20px;
    align-items: start;
    max-width: 100%;
    min-width: 0;
  }

  .akses-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
    min-width: 0;
    max-width: 100%;
  }

  .akses-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }

  .akses-card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
  }

  .akses-role-badge {
    background: #EFF6FF;
    color: #1D4ED8;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .akses-status-badge {
    background: #DCFCE7;
    color: #15803D;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .akses-tbl-wrap {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .akses-table {
    width: 100%;
    min-width: 440px;
    border-collapse: collapse;
    font-size: 12.5px;
  }

  .akses-table th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    padding: 0 8px 12px;
    border-bottom: 1px solid #F1F5F9;
    white-space: nowrap;
  }

  .akses-table td {
    padding: 14px 8px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #0F172A;
    white-space: nowrap;
  }

  .akses-table tr:last-child td {
    border-bottom: none;
  }

  .akses-username {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size: 12px;
    color: #64748B;
    white-space: nowrap;
  }

  .akses-desc {
    font-size: 12.5px;
    color: #64748B;
    line-height: 1.55;
    margin: 0 0 16px;
  }

  .akses-last-backup {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 12.5px;
    color: #334155;
    margin-bottom: 16px;
    overflow-wrap: anywhere;
  }

  .akses-btn-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .akses-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 8px 16px;
    border-radius: 10px;
    border: none;
    background: #108962;
    color: #FFFFFF;
    font-size: 12.5px;
    font-weight: 700;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }

  .akses-btn-primary:hover {
    background: #0F4C3A;
  }

  .akses-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 8px 15px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 12.5px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: border-color 0.15s ease, color 0.15s ease;
  }

  .akses-btn-outline:hover {
    border-color: #108962;
    color: #108962;
  }

  .akses-sub-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #F1F5F9;
    font-size: 12px;
    color: #64748B;
  }

  @media (max-width: 960px) {
    .akses-split {
      grid-template-columns: 1fr;
      gap: 16px;
    }
  }

  @media (max-width: 640px) {
    .akses-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .akses-btn-row > *,
    .akses-btn-row > form > button {
      width: 100%;
    }
    .akses-table {
      min-width: 420px;
      font-size: 12px;
    }
    .akses-table th,
    .akses-table td {
      padding: 10px 6px;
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
      <h1>Hak Akses Pengguna &amp; Pencadangan</h1>
      <p>Atur kewenangan staf serta unduh salinan basis data apotek (BR-08 &amp; NFR-07).</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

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

  <div class="akses-split">
    <!-- Kartu Kiri: Manajemen Kewenangan Pengguna -->
    <div class="akses-card">
      <div class="akses-card-head">
        <h2 class="akses-card-title"><span>&#128274;</span> Manajemen Kewenangan Pengguna (BR-08)</h2>
        <span class="akses-role-badge">Pemilik / Apoteker</span>
      </div>

      <div class="akses-tbl-wrap">
        <table class="akses-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Username</th>
              <th>Peran</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($db['pengguna'] ?? [] as $u)
              <tr>
                <td><strong>{{ $u['nama_lengkap'] ?? '-' }}</strong></td>
                <td><span class="akses-username">{{ $u['username'] ?? '-' }}</span></td>
                <td>{{ $u['peran'] ?? '-' }}</td>
                <td><span class="akses-status-badge">{{ $u['status_aktif'] ?? '-' }}</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center; color:#94A3B8; padding:20px 8px;">
                  Belum ada data pengguna.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Kartu Kanan: Pencadangan & Pemulihan Data -->
    <div class="akses-card">
      <h2 class="akses-card-title" style="margin-bottom:12px;"><span>&#128190;</span> Pencadangan &amp; Pemulihan Data (NFR-07)</h2>

      <p class="akses-desc">
        Pemilik Apotek dapat mencadangkan seluruh data obat, pasien, dan riwayat transaksi secara berkala untuk mencegah kehilangan data operasional.
      </p>

      <div class="akses-last-backup">
        Cadangan Terakhir: <strong>{{ $db['cadanganTerakhir'] ?? 'Belum ada cadangan' }}</strong>
      </div>

      <div class="akses-btn-row">
        <a class="akses-btn-primary" href="{{ route('laporan.backup') }}">
          <span>&#11015;&#65039;</span>
          <span>Unduh Backup Data (JSON)</span>
        </a>

        <form method="POST" action="{{ route('akses.restore') }}" enctype="multipart/form-data" id="form-restore-backup" style="margin:0;">
          @csrf
          <input type="file" id="backup_file" name="backup_file" accept="application/json,.json" style="display:none;" required />
          <button type="button" class="akses-btn-outline" id="btn-pilih-restore">
            <span>&#11014;&#65039;</span>
            <span>Pulihkan dari Cadangan</span>
          </button>
        </form>
      </div>

      <div class="akses-sub-actions">
        <span id="restore-file-name">Pilih berkas <code>.json</code> untuk memulihkan data.</span>
        <form method="POST" action="{{ route('akses.reset') }}" id="form-reset-data" style="margin:0;">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">Reset Data Awal</button>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const btnRestore = document.getElementById('btn-pilih-restore');
  const fileInput = document.getElementById('backup_file');
  const formRestore = document.getElementById('form-restore-backup');
  const fileLabel = document.getElementById('restore-file-name');
  const formReset = document.getElementById('form-reset-data');

  btnRestore?.addEventListener('click', () => {
    fileInput?.click();
  });

  fileInput?.addEventListener('change', () => {
    if (!fileInput.files || fileInput.files.length === 0) return;
    const fname = fileInput.files[0].name;
    if (fileLabel) {
      fileLabel.textContent = 'Memulihkan dari berkas: ' + fname + '...';
    }
    formRestore?.submit();
  });

  formReset?.addEventListener('submit', (e) => {
    if (!window.confirm('Yakin ingin mengembalikan seluruh data ke kondisi awal?')) {
      e.preventDefault();
    }
  });
})();
</script>
@endpush