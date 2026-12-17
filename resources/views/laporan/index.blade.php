@extends('layouts.app')
@section('title', 'Laporan Penjualan & Stok — Apotek SR Farma')

@push('styles')
<style>
  .lap-top-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    margin-bottom: 18px;
    box-sizing: border-box;
    min-width: 0;
    max-width: 100%;
  }

  .lap-top-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }

  .lap-top-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
  }

  .lap-top-sub {
    display: block;
    font-size: 12px;
    color: #94A3B8;
    margin-top: 3px;
  }

  .lap-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .lap-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    min-width: 0;
  }

  .lap-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 16px 18px;
    box-sizing: border-box;
    min-width: 0;
    max-width: 100%;
  }

  .lap-kpi-card.is-primary {
    background: #108962;
    border-color: #108962;
    color: #FFFFFF;
  }

  .lap-kpi-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748B;
    margin-bottom: 10px;
  }

  .lap-kpi-card.is-primary .lap-kpi-label {
    color: #D1FAE5;
  }

  .lap-kpi-num {
    font-size: 24px;
    font-weight: 800;
    line-height: 1.2;
    color: #0F172A;
    margin-bottom: 8px;
    overflow-wrap: anywhere;
  }

  .lap-kpi-card.is-primary .lap-kpi-num {
    color: #FFFFFF;
  }

  .lap-kpi-note {
    font-size: 11.5px;
    color: #94A3B8;
  }

  .lap-kpi-card.is-primary .lap-kpi-note {
    color: #A7F3D0;
  }

  .lap-bottom-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    align-items: start;
    min-width: 0;
    max-width: 100%;
  }

  .lap-panel-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 20px 22px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
    min-width: 0;
    max-width: 100%;
  }

  .lap-panel-title {
    margin: 0 0 16px;
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
  }

  .lap-tbl-wrap {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .lap-table {
    width: 100%;
    min-width: 440px;
    border-collapse: collapse;
    font-size: 12.5px;
  }

  .lap-table th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    padding: 0 8px 12px;
    border-bottom: 1px solid #F1F5F9;
    white-space: nowrap;
  }

  .lap-table th:last-child,
  .lap-table td:last-child {
    text-align: right;
  }

  .lap-table td {
    padding: 13px 8px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #0F172A;
    white-space: nowrap;
  }

  .lap-table tr:last-child td {
    border-bottom: none;
  }

  .lap-sub {
    color: #94A3B8;
    font-size: 11.5px;
  }

  @media (max-width: 1100px) {
    .lap-kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 900px) {
    .lap-bottom-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 640px) {
    .lap-kpi-grid {
      grid-template-columns: 1fr;
    }
    .lap-top-card,
    .lap-panel-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .lap-kpi-num {
      font-size: 20px;
    }
    .lap-actions {
      width: 100%;
    }
    .lap-actions .btn {
      flex: 1 1 auto;
    }
    .lap-table {
      min-width: 420px;
      font-size: 12px;
    }
    .lap-table th,
    .lap-table td {
      padding: 10px 6px;
    }
  }

  @media print {
    body,
    .app-shell,
    .main-area,
    .content-wrap {
      display: block !important;
      visibility: visible !important;
      overflow: visible !important;
      height: auto !important;
      margin: 0 !important;
      padding: 0 !important;
      background: #FFFFFF !important;
    }
    .sidebar,
    .clock-tag,
    .lap-actions {
      display: none !important;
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
    $periodeLabel = ($bulanIndo[(int) $nowWib->format('n')] ?? $nowWib->format('M')) . ' ' . $nowWib->format('Y');
  @endphp

  <div class="page-head">
    <div>
      <h1>Laporan Penjualan &amp; Posisi Stok</h1>
      <p>Laporan otomatis dari data transaksi tanpa rekapitulasi buku manual.</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  <div id="area-cetak-laporan">
    <div class="lap-top-card">
      <div class="lap-top-head">
        <div>
          <h2 class="lap-top-title"><span>&#128202;</span> Rekapitulasi Otomatis Periode {{ $periodeLabel }}</h2>
          <span class="lap-top-sub">Hak akses khusus Pemilik / Apoteker (FR-07 &amp; FR-08).</span>
        </div>
        <div class="lap-actions">
          <a class="btn btn-ghost btn-sm" href="{{ route('laporan.backup') }}">&#128190; Unduh Backup Data</a>
          <button type="button" class="btn btn-solid btn-sm" id="btn-cetak-laporan">&#128424; Cetak Laporan PDF</button>
        </div>
      </div>

      <div class="lap-kpi-grid">
        <div class="lap-kpi-card is-primary">
          <div class="lap-kpi-label">Total Nilai Penjualan</div>
          <div class="lap-kpi-num">Rp {{ number_format($totalJual, 0, ',', '.') }}</div>
          <div class="lap-kpi-note">{{ count($db['penjualanHeader']) }} nota transaksi</div>
        </div>

        <div class="lap-kpi-card">
          <div class="lap-kpi-label">Total Nilai Obat Masuk</div>
          <div class="lap-kpi-num">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
          <div class="lap-kpi-note">{{ count($db['obatMasukHeader']) }} faktur distributor</div>
        </div>

        <div class="lap-kpi-card">
          <div class="lap-kpi-label">Estimasi Nilai Aset Stok</div>
          <div class="lap-kpi-num">Rp {{ number_format($asetStok, 0, ',', '.') }}</div>
          <div class="lap-kpi-note">Harga beli &times; sisa stok</div>
        </div>

        <div class="lap-kpi-card">
          <div class="lap-kpi-label">Item Stok Minim / Habis</div>
          <div class="lap-kpi-num" style="color:#E11D48;">{{ $jumlahMenipis }}</div>
          <div class="lap-kpi-note">Perlu pemesanan ulang</div>
        </div>
      </div>
    </div>

    <div class="lap-bottom-grid">
      <div class="lap-panel-card">
        <h2 class="lap-panel-title">Laporan Riwayat Penjualan</h2>
        <div class="lap-tbl-wrap">
          <table class="lap-table">
            <thead>
              <tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse(array_reverse($riwayatJual) as $s)
                <tr>
                  <td><strong>{{ $s['no_nota'] }}</strong></td>
                  <td class="lap-sub">{{ $s['tanggal_transaksi'] }}</td>
                  <td>{{ $s['nama_pasien'] }}</td>
                  <td><strong>Rp {{ number_format($s['total_bayar'], 0, ',', '.') }}</strong></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" style="text-align:center; color:#94A3B8; padding:20px 8px;">
                    Belum ada data penjualan.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="lap-panel-card">
        <h2 class="lap-panel-title">Laporan Posisi Stok Obat</h2>
        <div class="lap-tbl-wrap">
          <table class="lap-table">
            <thead>
              <tr>
                <th>Nama Obat</th>
                <th>Stok</th>
                <th>Min</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($db['obat'] as $m)
                @php $st = \App\Services\ApotekDataStore::statusStok($m); @endphp
                <tr>
                  <td><strong>{{ $m['nama_obat'] }}</strong></td>
                  <td>{{ $m['stok_tersedia'] }} {{ $m['satuan'] }}</td>
                  <td class="lap-sub">{{ $m['stok_minimum'] }} {{ $m['satuan'] }}</td>
                  <td><span class="pill {{ $st['cls'] }}">{{ $st['icon'] }} {{ $st['label'] }}</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" style="text-align:center; color:#94A3B8; padding:20px 8px;">
                    Belum ada data obat.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const btnCetak = document.getElementById('btn-cetak-laporan');

  btnCetak?.addEventListener('click', () => {
    const area = document.getElementById('area-cetak-laporan');
    if (!area) {
      window.print();
      return;
    }

    const clone = area.cloneNode(true);
    clone.querySelectorAll('.lap-actions').forEach((el) => el.remove());

    const printWin = window.open('', '_blank', 'width=980,height=760');
    if (!printWin) {
      window.print();
      return;
    }

    printWin.document.open();
    printWin.document.write(`
      <!DOCTYPE html>
      <html lang="id">
      <head>
        <meta charset="utf-8">
        <title>Laporan Penjualan & Posisi Stok — Apotek SR Farma</title>
        <style>
          body {
            margin: 24px;
            background: #FFFFFF;
            color: #0F172A;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 12.5px;
          }
          .lap-report-header {
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #CBD5E1;
          }
          .lap-report-header h1 {
            margin: 0 0 4px;
            font-size: 18px;
            color: #0F4C3A;
          }
          .lap-report-header p {
            margin: 0;
            font-size: 12px;
            color: #475569;
          }
          .lap-top-card, .lap-panel-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 16px;
          }
          .lap-top-title, .lap-panel-title {
            margin: 0 0 10px;
            font-size: 14.5px;
            font-weight: 800;
          }
          .lap-top-sub {
            display: block;
            font-size: 11.5px;
            color: #64748B;
            margin-bottom: 12px;
          }
          .lap-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
          }
          .lap-kpi-card {
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 12px;
          }
          .lap-kpi-card.is-primary {
            background: #108962;
            border-color: #108962;
            color: #FFFFFF;
          }
          .lap-kpi-label { font-size: 11px; color: #64748B; margin-bottom: 6px; }
          .lap-kpi-card.is-primary .lap-kpi-label { color: #D1FAE5; }
          .lap-kpi-num { font-size: 18px; font-weight: 800; margin-bottom: 4px; }
          .lap-kpi-card.is-primary .lap-kpi-num { color: #FFFFFF; }
          .lap-kpi-note { font-size: 11px; color: #64748B; }
          .lap-kpi-card.is-primary .lap-kpi-note { color: #A7F3D0; }
          .lap-bottom-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
          }
          .lap-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
          }
          .lap-table th {
            text-align: left;
            color: #64748B;
            border-bottom: 1px solid #CBD5E1;
            padding: 6px;
          }
          .lap-table th:last-child, .lap-table td:last-child { text-align: right; }
          .lap-table td {
            border-bottom: 1px solid #F1F5F9;
            padding: 8px 6px;
          }
          .lap-sub { color: #64748B; font-size: 11px; }
          .pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #F1F5F9;
          }
          @media print {
            body { margin: 0; }
          }
        </style>
      </head>
      <body>
        <div class="lap-report-header">
          <h1>APOTEK SR FARMA — Laporan Penjualan &amp; Posisi Stok</h1>
          <p>Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
        </div>
        ${clone.outerHTML}
        <script>
          window.onload = function () {
            window.focus();
            window.print();
            window.onafterprint = function () { window.close(); };
          };
        <\/script>
      </body>
      </html>
    `);
    printWin.document.close();
  });
})();
</script>
@endpush