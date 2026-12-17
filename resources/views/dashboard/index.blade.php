@extends('layouts.app')
@section('title', 'Dashboard — Apotek SR Farma')

@push('styles')
<style>
  .dash-warn-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    border-radius: 16px;
    padding: 14px 18px;
    margin-bottom: 18px;
    min-width: 0;
    max-width: 100%;
  }

  .dash-warn-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 800;
    color: #92400E;
    margin-bottom: 3px;
  }

  .dash-warn-desc {
    display: block;
    font-size: 12px;
    color: #B45309;
  }

  .dash-warn-btn {
    padding: 8px 14px;
    border-radius: 10px;
    border: 1px solid #FCD34D;
    background: #FFFFFF;
    color: #78350F;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    flex-shrink: 0;
  }

  .dash-warn-btn:hover {
    background: #FEF3C7;
  }

  .dash-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 16px;
    min-width: 0;
  }

  .dash-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    min-width: 0;
    max-width: 100%;
  }

  .dash-kpi-card.is-primary {
    background: #108962;
    border-color: #108962;
    color: #FFFFFF;
  }

  .dash-kpi-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #64748B;
    margin-bottom: 10px;
  }

  .dash-kpi-card.is-primary .dash-kpi-label {
    color: #D1FAE5;
  }

  .dash-kpi-num {
    font-size: 26px;
    font-weight: 800;
    line-height: 1.2;
    color: #0F172A;
    margin-bottom: 8px;
    overflow-wrap: anywhere;
  }

  .dash-kpi-card.is-primary .dash-kpi-num {
    color: #FFFFFF;
  }

  .dash-kpi-note {
    font-size: 11.5px;
    color: #64748B;
  }

  .dash-kpi-card.is-primary .dash-kpi-note {
    color: #A7F3D0;
  }

  .dash-shortcut-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
    min-width: 0;
  }

  .dash-shortcut-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 14px 16px;
    text-decoration: none;
    color: #0F172A;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
    min-width: 0;
    max-width: 100%;
  }

  .dash-shortcut-card:hover {
    border-color: #108962;
    box-shadow: 0 4px 12px rgba(16, 137, 98, 0.08);
  }

  .dash-shortcut-ico {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }

  .dash-shortcut-title {
    display: block;
    font-size: 12.5px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.3;
  }

  .dash-shortcut-sub {
    display: block;
    font-size: 11px;
    color: #64748B;
    line-height: 1.35;
    margin-top: 2px;
  }

  .dash-bottom-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    align-items: start;
    min-width: 0;
    max-width: 100%;
  }

  .dash-panel-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 20px 22px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    min-width: 0;
    max-width: 100%;
  }

  .dash-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 14px;
  }

  .dash-panel-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    font-size: 14.5px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
  }

  .dash-badge-soft-green {
    background: #DCFCE7;
    color: #15803D;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .dash-badge-soft-amber {
    background: #FEF3C7;
    color: #B45309;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .dash-badge-soft-blue {
    background: #DBEAFE;
    color: #1D4ED8;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .dash-tbl-wrap {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .dash-table {
    width: 100%;
    min-width: 440px;
    border-collapse: collapse;
    font-size: 12.5px;
  }

  .dash-table th {
    text-align: left;
    font-size: 10.5px;
    font-weight: 700;
    color: #94A3B8;
    padding: 0 8px 10px;
    border-bottom: 1px solid #F1F5F9;
    white-space: nowrap;
  }

  .dash-table th:last-child,
  .dash-table td:last-child {
    text-align: right;
    white-space: nowrap;
  }

  .dash-table td {
    padding: 11px 8px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #0F172A;
  }

  .dash-table tr:last-child td {
    border-bottom: none;
  }

  .dash-sub {
    display: block;
    font-size: 11px;
    color: #94A3B8;
    margin-top: 2px;
  }

  @media (max-width: 1100px) {
    .dash-kpi-grid,
    .dash-shortcut-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 900px) {
    .dash-bottom-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 640px) {
    .dash-kpi-grid,
    .dash-shortcut-grid {
      grid-template-columns: 1fr;
      gap: 12px;
    }
    .dash-kpi-card,
    .dash-panel-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .dash-kpi-num {
      font-size: 21px;
    }
    .dash-warn-banner {
      flex-direction: column;
      align-items: flex-start;
      padding: 14px;
    }
    .dash-table {
      min-width: 420px;
      font-size: 12px;
    }
    .dash-table th,
    .dash-table td {
      padding: 9px 6px;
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

    $menipis = collect($stokMenipis ?? []);
    $ringkasanMenipis = $menipis->map(fn($m) => $m['nama_obat'] . ' (' . $m['stok_tersedia'] . ' ' . $m['satuan'] . ')')->implode(', ');
    $jumlahTransaksi = count($db['penjualanHeader'] ?? []);
  @endphp

  <div class="page-head">
    <div>
      <h1>{{ $isOwner ? 'Beranda Pemilik / Apoteker' : 'Beranda & Ringkasan Operasional' }}</h1>
      <p>{{ $isOwner ? 'Ringkasan omzet, aset stok, peringatan stok minim, serta kontrol master obat & hak akses.' : 'Pantau ketersediaan obat, peringatan stok minim, dan aktivitas transaksi hari ini.' }}</p>
    </div>
    <div class="clock-tag">🕒 {{ $labelHariTanggal }}</div>
  </div>

  @if($menipis->count() > 0)
    <div class="dash-warn-banner">
      <div>
        <div class="dash-warn-title">
          <span>⚠️</span>
          <span>
            {{ $isOwner
              ? 'Peringatan Stok Minim Otomatis — Perlu Persetujuan Pemesanan Ulang (FR-06 / BR-02)'
              : 'Peringatan Stok Minim Otomatis (' . $menipis->count() . ' Jenis Obat Perlu Restock)' }}
          </span>
        </div>
        <span class="dash-warn-desc">
          {{ $isOwner
            ? $menipis->count() . ' jenis obat berada pada atau di bawah batas minimum: ' . $ringkasanMenipis . '.'
            : 'Obat mencapai atau di bawah batas minimum: ' . $ringkasanMenipis . '.' }}
        </span>
      </div>
      <a class="dash-warn-btn" href="{{ route('obat.index', ['filter' => 'MINIM']) }}">
        {!! $isOwner ? 'Atur Batas Min &amp; Restock &rarr;' : 'Lihat Obat Menipis &rarr;' !!}
      </a>
    </div>
  @endif

  <div class="dash-kpi-grid">
    <div class="dash-kpi-card is-primary">
      <div class="dash-kpi-label">{{ $isOwner ? 'Omzet Penjualan Hari Ini' : 'Penjualan Hari Ini' }}</div>
      <div class="dash-kpi-num">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
      <div class="dash-kpi-note">
        {!! $jumlahTransaksi . ' transaksi selesai' . ($isOwner ? ' &bull; Laba kotor terpantau' : ' tercatat') !!}
      </div>
    </div>

    @if($isOwner)
      <div class="dash-kpi-card">
        <div class="dash-kpi-label">Estimasi Nilai Aset Stok</div>
        <div class="dash-kpi-num">Rp {{ number_format($asetStok, 0, ',', '.') }}</div>
        <div class="dash-kpi-note">Berdasarkan harga beli &times; sisa stok</div>
      </div>
    @else
      <div class="dash-kpi-card">
        <div class="dash-kpi-label">Total Jenis Obat Aktif</div>
        <div class="dash-kpi-num">{{ collect($obatAktif ?? [])->count() }}</div>
        <div class="dash-kpi-note">Tersimpan di basis data terpusat</div>
      </div>
    @endif

    <div class="dash-kpi-card">
      <div class="dash-kpi-label">Obat Perlu Restock</div>
      <div class="dash-kpi-num" style="color:#E11D48;">{{ $menipis->count() }}</div>
      <div class="dash-kpi-note">Mencapai / di bawah batas minimum</div>
    </div>

    @if($isOwner)
      <div class="dash-kpi-card">
        <div class="dash-kpi-label">Pengguna Aktif Sistem</div>
        <div class="dash-kpi-num">{{ count($db['pengguna'] ?? []) }} Akun</div>
        <div class="dash-kpi-note">1 Apoteker &amp; 1 Pegawai Apotek</div>
      </div>
    @else
      <div class="dash-kpi-card">
        <div class="dash-kpi-label">Data Pasien Terdaftar</div>
        <div class="dash-kpi-num">{{ count($db['pasien'] ?? []) }}</div>
        <div class="dash-kpi-note">Opsional untuk transaksi umum</div>
      </div>
    @endif
  </div>

  <div class="dash-shortcut-grid">
    @if($isOwner)
      <a class="dash-shortcut-card" href="{{ route('laporan.index') }}">
        <span class="dash-shortcut-ico" style="background:#EEF7F3;">📊</span>
        <span>
          <span class="dash-shortcut-title">Tinjau Laporan Otomatis</span>
          <span class="dash-shortcut-sub">Penjualan &amp; posisi stok (FR-07/08)</span>
        </span>
      </a>
      <a class="dash-shortcut-card" href="{{ route('obat.index') }}">
        <span class="dash-shortcut-ico" style="background:#FFE4E6;">💊</span>
        <span>
          <span class="dash-shortcut-title">Kelola Master &amp; Harga</span>
          <span class="dash-shortcut-sub">Atur harga beli &amp; harga jual (BR-03)</span>
        </span>
      </a>
      <a class="dash-shortcut-card" href="{{ route('obat.index', ['filter' => 'MINIM']) }}">
        <span class="dash-shortcut-ico" style="background:#F1F5F9;">⚙️</span>
        <span>
          <span class="dash-shortcut-title">Atur Batas Stok Minim</span>
          <span class="dash-shortcut-sub">Sesuaikan ambang peringatan (BR-02)</span>
        </span>
      </a>
      <a class="dash-shortcut-card" href="{{ route('akses.index') }}">
        <span class="dash-shortcut-ico" style="background:#FEF3C7;">🔐</span>
        <span>
          <span class="dash-shortcut-title">Hak Akses &amp; Backup</span>
          <span class="dash-shortcut-sub">Kewenangan staf &amp; cadangan (BR-08)</span>
        </span>
      </a>
    @else
      <a class="dash-shortcut-card" href="{{ route('transaksi.index') }}">
        <span class="dash-shortcut-ico" style="background:#EEF7F3;">🛒</span>
        <span>
          <span class="dash-shortcut-title">Catat Penjualan Baru</span>
          <span class="dash-shortcut-sub">Layani pembeli &amp; cetak struk</span>
        </span>
      </a>
      <a class="dash-shortcut-card" href="{{ route('transaksi.masuk') }}">
        <span class="dash-shortcut-ico" style="background:#EEF7F3;">📦</span>
        <span>
          <span class="dash-shortcut-title">Catat Obat Masuk</span>
          <span class="dash-shortcut-sub">Terima kiriman distributor</span>
        </span>
      </a>
      <a class="dash-shortcut-card" href="{{ route('obat.index') }}">
        <span class="dash-shortcut-ico" style="background:#EEF7F3;">🔍</span>
        <span>
          <span class="dash-shortcut-title">Cari Obat &amp; Cek Harga</span>
          <span class="dash-shortcut-sub">Lihat harga jual &amp; sisa stok</span>
        </span>
      </a>
      <a class="dash-shortcut-card" href="{{ route('pasien.index') }}">
        <span class="dash-shortcut-ico" style="background:#EEF7F3;">👤</span>
        <span>
          <span class="dash-shortcut-title">Kelola Data Pasien</span>
          <span class="dash-shortcut-sub">Tambah atau cari riwayat pasien</span>
        </span>
      </a>
    @endif
  </div>

  <div class="dash-bottom-grid">
    <div class="dash-panel-card">
      <div class="dash-panel-head">
        <h2 class="dash-panel-title">
          <span>⚠️</span>
          <span>{{ $isOwner ? 'Pemantauan Stok Minim & Harga Beli' : 'Daftar Obat Mencapai Batas Minimum' }}</span>
        </h2>
        <span class="dash-badge-soft-amber">{{ $isOwner ? 'Tindakan Apoteker' : 'Prioritas Restock' }}</span>
      </div>

      <div class="dash-tbl-wrap">
        <table class="dash-table">
          <thead>
            <tr>
              <th>Nama Obat</th>
              @if($isOwner)<th>Harga Beli</th>@endif
              <th>{{ $isOwner ? 'Sisa / Min' : 'Sisa Stok' }}</th>
              @if(!$isOwner)<th>Batas Min</th>@endif
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($menipis as $m)
              @php $st = \App\Services\ApotekDataStore::statusStok($m); @endphp
              <tr>
                <td>
                  <strong>{{ $m['nama_obat'] }}</strong>
                  <span class="dash-sub">{{ $m['dosis'] }} &bull; {{ $m['satuan'] }}</span>
                </td>
                @if($isOwner)
                  <td>Rp {{ number_format($m['harga_beli'], 0, ',', '.') }}</td>
                @endif
                <td><strong>{{ $isOwner ? ($m['stok_tersedia'] . ' / ' . $m['stok_minimum']) : ($m['stok_tersedia'] . ' ' . $m['satuan']) }}</strong></td>
                @if(!$isOwner)
                  <td>{{ $m['stok_minimum'] }} {{ $m['satuan'] }}</td>
                @endif
                <td><span class="pill {{ $st['cls'] }}">{!! $st['icon'] !!} {{ $st['label'] }}</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center; color:#94A3B8; padding:20px 8px;">
                  Tidak ada obat yang mencapai batas minimum.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="dash-panel-card">
      <div class="dash-panel-head">
        <h2 class="dash-panel-title">
          <span>{{ $isOwner ? '📋' : '🧾' }}</span>
          <span>{{ $isOwner ? 'Ringkasan Aktivitas Masuk & Keluar' : 'Transaksi Penjualan Terakhir' }}</span>
        </h2>
        @if($isOwner)
          <span class="dash-badge-soft-green">Khusus Pemilik</span>
        @else
          <a class="btn btn-ghost btn-sm" href="{{ route('transaksi.index') }}">+ Transaksi</a>
        @endif
      </div>

      <div class="dash-tbl-wrap">
        <table class="dash-table">
          <thead>
            <tr>
              @if($isOwner)
                <th>Jenis Aktivitas</th>
                <th>Referensi</th>
                <th>Nilai</th>
              @else
                <th>No. Nota</th>
                <th>Pasien</th>
                <th>Total</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @if($isOwner)
              @php
                $jualTerakhir = array_reverse(array_slice($riwayatJual ?? [], -2));
                $masukTerakhir = array_reverse(array_slice($riwayatMasuk ?? [], -2));
              @endphp
              @forelse($jualTerakhir as $s)
                <tr>
                  <td><span class="dash-badge-soft-green">Penjualan</span></td>
                  <td><strong>{{ $s['no_nota'] }}</strong> <span style="color:#64748B;">({{ $s['nama_pasien'] }})</span></td>
                  <td><strong style="color:#108962;">+ Rp {{ number_format($s['total_bayar'], 0, ',', '.') }}</strong></td>
                </tr>
              @empty
              @endforelse
              @forelse($masukTerakhir as $m)
                <tr>
                  <td><span class="dash-badge-soft-blue">Obat Masuk</span></td>
                  <td><strong>{{ $m['no_faktur'] }}</strong> <span style="color:#64748B;">({{ $m['nama_distributor'] }})</span></td>
                  <td><strong>Rp {{ number_format($m['total_nilai_beli'], 0, ',', '.') }}</strong></td>
                </tr>
              @empty
              @endforelse
              @if(empty($jualTerakhir) && empty($masukTerakhir))
                <tr>
                  <td colspan="3" style="text-align:center; color:#94A3B8; padding:20px 8px;">
                    Belum ada aktivitas transaksi.
                  </td>
                </tr>
              @endif
            @else
              @php $jualLastFive = array_reverse(array_slice($riwayatJual ?? [], -5)); @endphp
              @forelse($jualLastFive as $s)
                <tr>
                  <td>
                    <strong>{{ $s['no_nota'] }}</strong>
                    <span class="dash-sub">{{ $s['tanggal_transaksi'] }}</span>
                  </td>
                  <td>{{ $s['nama_pasien'] }}</td>
                  <td><strong>Rp {{ number_format($s['total_bayar'], 0, ',', '.') }}</strong></td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" style="text-align:center; color:#94A3B8; padding:20px 8px;">
                    Belum ada transaksi penjualan.
                  </td>
                </tr>
              @endforelse
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection