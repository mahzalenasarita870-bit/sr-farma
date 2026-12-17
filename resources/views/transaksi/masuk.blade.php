@extends('layouts.app')
@section('title', 'Catat Obat Masuk — Apotek SR Farma')

@push('styles')
<style>
  .masuk-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 20px;
    align-items: start;
    max-width: 100%;
    min-width: 0;
  }

  .masuk-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
    min-width: 0;
    max-width: 100%;
  }

  .masuk-card-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
  }

  .masuk-card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
  }

  .masuk-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 16px;
    min-width: 0;
  }

  .masuk-form-grid > div {
    min-width: 0;
    max-width: 100%;
  }

  .masuk-form-full {
    grid-column: 1 / -1;
  }

  .masuk-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
  }

  .masuk-input,
  .masuk-select {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    height: 40px;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 13px;
    font-family: inherit;
    box-sizing: border-box;
  }

  .masuk-input:focus,
  .masuk-select:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .masuk-submit-btn {
    width: 100%;
    margin-top: 18px;
    min-height: 42px;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.35;
  }

  .masuk-tbl-wrap {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .masuk-table {
    width: 100%;
    min-width: 460px;
    border-collapse: collapse;
    font-size: 12.5px;
  }

  .masuk-table th {
    text-align: left;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #94A3B8;
    padding: 0 8px 10px;
    border-bottom: 1px solid #E2E8F0;
    white-space: nowrap;
  }

  .masuk-table th:last-child,
  .masuk-table td:last-child {
    text-align: right;
    white-space: nowrap;
  }

  .masuk-table td {
    padding: 12px 8px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #0F172A;
  }

  .masuk-table tr:last-child td {
    border-bottom: none;
  }

  .masuk-sub {
    display: block;
    font-size: 11px;
    color: #64748B;
    margin-top: 2px;
    word-break: break-word;
  }

  .masuk-qty-pill {
    display: inline-block;
    background: #DCFCE7;
    color: #15803D;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    white-space: nowrap;
  }

  @media (max-width: 960px) {
    .masuk-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
  }

  @media (max-width: 640px) {
    .masuk-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .masuk-card-title {
      font-size: 15px;
    }
    .masuk-form-grid {
      grid-template-columns: 1fr;
      gap: 12px;
    }
    .masuk-table {
      min-width: 430px;
      font-size: 12px;
    }
    .masuk-table th,
    .masuk-table td {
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

    $tanggalDefault = $nowWib->format('Y-m-d');
    $obatAktif = collect($db['obat'] ?? [])->where('status_aktif', 'Aktif')->values();
    $distributors = $db['distributor'] ?? [];
    $riwayatRaw = $riwayatMasuk ?? \App\Services\ApotekDataStore::obatMasukTerhubung($db);
    $riwayat = collect($riwayatRaw)->reverse()->values();
  @endphp

  <div class="page-head">
    <div>
      <h1>Pencatatan Obat Masuk</h1>
      <p>Catat penerimaan barang dari distributor untuk menambah saldo stok otomatis.</p>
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

  <div class="masuk-grid">
    <div class="masuk-card">
      <div class="masuk-card-head">
        <span style="font-size:18px; line-height:1;">&#128230;</span>
        <h2 class="masuk-card-title">Form Pencatatan Penerimaan Obat Masuk</h2>
      </div>

      <form method="POST" action="{{ route('transaksi.masuk.store') }}" id="form-obat-masuk">
        @csrf

        <div class="masuk-form-grid">
          <div>
            <label class="masuk-label" for="tanggal_masuk">Tanggal Penerimaan</label>
            <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="masuk-input"
              value="{{ old('tanggal_masuk', old('tanggal_terima', $tanggalDefault)) }}" required />
          </div>

          <div>
            <label class="masuk-label" for="no_faktur">No. Faktur Distributor</label>
            <input type="text" id="no_faktur" name="no_faktur" class="masuk-input"
              value="{{ old('no_faktur') }}" placeholder="FKT-KF-8904" required />
          </div>

          <div class="masuk-form-full">
            <label class="masuk-label" for="id_distributor">Nama Distributor</label>
            <select id="id_distributor" name="id_distributor" class="masuk-select" required>
              @foreach($distributors as $d)
                @php $did = $d['id_distributor'] ?? ''; @endphp
                <option value="{{ $did }}" {{ old('id_distributor') === $did ? 'selected' : '' }}>
                  {{ $d['nama_distributor'] ?? $did }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="masuk-form-full">
            <label class="masuk-label" for="kode_obat">Pilih Obat (Data Master)</label>
            <select id="kode_obat" name="kode_obat" class="masuk-select" required>
              @foreach($obatAktif as $m)
                @php
                  $kode = $m['kode_obat'] ?? '';
                  $hargaBeli = (int) ($m['harga_beli'] ?? 0);
                @endphp
                <option value="{{ $kode }}" data-harga-beli="{{ $hargaBeli }}"
                  {{ old('kode_obat') === $kode ? 'selected' : '' }}>
                  {{ $kode }} &mdash; {{ $m['nama_obat'] ?? '' }} ({{ $m['dosis'] ?? '' }}) [Stok: {{ $m['stok_tersedia'] ?? 0 }}]
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="masuk-label" for="jumlah_masuk">Jumlah Diterima</label>
            <input type="number" id="jumlah_masuk" name="jumlah_masuk" class="masuk-input"
              value="{{ old('jumlah_masuk', old('jumlah_terima', 1)) }}" min="1" required />
          </div>

          <div>
            <label class="masuk-label" for="harga_beli_satuan">Harga Beli Satuan (Rp)</label>
            <input type="number" id="harga_beli_satuan" name="harga_beli_satuan" class="masuk-input"
              value="{{ old('harga_beli_satuan', optional($obatAktif->first())['harga_beli'] ?? 0) }}" min="0" required />
          </div>
        </div>

        <button type="submit" class="btn btn-solid masuk-submit-btn">
          + Simpan Penerimaan &amp; Tambah Stok
        </button>
      </form>
    </div>

    <div class="masuk-card">
      <div class="masuk-card-head">
        <span style="font-size:18px; line-height:1;">&#128338;</span>
        <h2 class="masuk-card-title">Riwayat Obat Masuk Terbaru</h2>
      </div>

      <div class="masuk-tbl-wrap">
        <table class="masuk-table">
          <thead>
            <tr>
              <th>Tanggal / Faktur</th>
              <th>Obat &amp; Distributor</th>
              <th>Qty</th>
              <th>Subtotal Beli</th>
            </tr>
          </thead>
          <tbody>
            @forelse($riwayat as $row)
              @php
                $details = $row['details'] ?? [];
                $firstDetail = $details[0] ?? null;
                $qtyTotal = collect($details)->sum(function ($d) {
                    return (int) ($d['jumlah_masuk'] ?? ($d['jumlah_terima'] ?? ($d['qty'] ?? 0)));
                });
                $tanggalTampil = $row['tanggal_masuk'] ?? ($row['tanggal_terima'] ?? ($row['tanggal'] ?? '-'));
                $namaObatTampil = $firstDetail['nama_obat'] ?? ($row['nama_obat'] ?? ($firstDetail['kode_obat'] ?? '-'));
                $namaDistTampil = $row['nama_distributor'] ?? ($row['distributor'] ?? ($row['id_distributor'] ?? '-'));
                $subtotalTampil = (int) ($row['total_nilai_beli'] ?? ($row['subtotal'] ?? 0));
              @endphp
              <tr>
                <td>
                  <strong>{{ $tanggalTampil ?: '-' }}</strong>
                  <span class="masuk-sub">{{ $row['no_faktur'] ?? '-' }}</span>
                </td>
                <td>
                  <strong>{{ $namaObatTampil ?: '-' }}</strong>
                  <span class="masuk-sub">{{ $namaDistTampil ?: '-' }}</span>
                </td>
                <td><span class="masuk-qty-pill">+{{ $qtyTotal }}</span></td>
                <td><strong>Rp {{ number_format($subtotalTampil, 0, ',', '.') }}</strong></td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center; color:#94A3B8; padding:24px 8px;">
                  Belum ada riwayat obat masuk.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  const selectObat = document.getElementById('kode_obat');
  const inputHarga = document.getElementById('harga_beli_satuan');

  selectObat?.addEventListener('change', () => {
    const opt = selectObat.options[selectObat.selectedIndex];
    const harga = opt?.getAttribute('data-harga-beli');
    if (inputHarga && harga !== null && harga !== '') {
      inputHarga.value = harga;
    }
  });
})();
</script>
@endpush