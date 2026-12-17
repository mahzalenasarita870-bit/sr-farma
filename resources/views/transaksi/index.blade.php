@extends('layouts.app')
@section('title', 'Penjualan Obat (Kasir) — Apotek SR Farma')

@push('styles')
<style>
  .kasir-split {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr);
    gap: 20px;
    align-items: start;
    min-width: 0;
    max-width: 100%;
  }

  .kasir-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
    min-width: 0;
    max-width: 100%;
  }

  .kasir-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
  }

  .kasir-card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
  }

  .kasir-search-box {
    position: relative;
    width: 235px;
    max-width: 100%;
  }

  .kasir-search-box input {
    width: 100%;
    height: 36px;
    padding: 6px 12px 6px 34px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 12.5px;
    font-family: inherit;
    box-sizing: border-box;
  }

  .kasir-search-box input:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .kasir-search-ico {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: #94A3B8;
    pointer-events: none;
  }

  .kasir-pick-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }

  .kasir-card-item {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 14px 16px;
    text-align: left;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
    min-width: 0;
  }

  .kasir-card-item:not(.is-empty):hover {
    border-color: #108962;
    box-shadow: 0 4px 12px rgba(16, 137, 98, 0.08);
    cursor: pointer;
  }

  .kasir-card-item.in-cart {
    border-color: #108962;
    box-shadow: 0 0 0 2px rgba(16, 137, 98, 0.12);
  }

  .kasir-card-item.is-empty {
    background: #FFF9FA;
    border-color: #FECDD3;
    cursor: not-allowed;
  }

  .kasir-card-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 12px;
  }

  .kasir-in-cart-badge {
    background: #DCFCE7;
    color: #15803D;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
    white-space: nowrap;
  }

  #form-penjualan-kasir .kasir-field {
    margin-bottom: 14px;
  }

  #form-penjualan-kasir .kasir-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
  }

  #form-penjualan-kasir .kasir-label small {
    font-weight: 400;
    color: #94A3B8;
  }

  #form-penjualan-kasir .kasir-input,
  #form-penjualan-kasir .kasir-select {
    display: block;
    width: 100%;
    height: 40px;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background-color: #FFFFFF;
    color: #0F172A;
    font-size: 13px;
    font-family: inherit;
    box-sizing: border-box;
  }

  #form-penjualan-kasir .kasir-input:focus,
  #form-penjualan-kasir .kasir-select:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .kasir-empty-hint {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 18px 16px;
    text-align: center;
    font-size: 12px;
    color: #94A3B8;
    margin-bottom: 14px;
  }

  .kasir-cart-list {
    margin-bottom: 14px;
  }

  .kasir-cart-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 0;
    border-bottom: 1px solid #F1F5F9;
  }

  .kasir-cart-row:last-child {
    border-bottom: none;
    padding-bottom: 4px;
  }

  .kasir-stepper {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
  }

  .kasir-step-btn {
    width: 26px;
    height: 26px;
    border-radius: 7px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #334155;
    font-weight: 700;
    font-size: 13px;
    line-height: 1;
    cursor: pointer;
    font-family: inherit;
  }

  .kasir-step-btn:hover {
    background: #F1F5F9;
  }

  .kasir-qty-input {
    width: 38px;
    height: 26px;
    text-align: center;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    font-family: inherit;
    box-sizing: border-box;
  }

  .kasir-summary-card {
    background: #F2FAF7;
    border: 1px solid #C6E7DA;
    border-radius: 14px;
    padding: 14px 16px;
    margin: 12px 0 14px;
  }

  .kasir-summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    color: #475569;
  }

  .kasir-summary-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #D1FAE5;
    font-size: 14px;
    font-weight: 800;
    color: #0F172A;
  }

  .kasir-summary-total span:last-child {
    font-size: 18px;
    color: #0F4C3A;
  }

  .kasir-two-col {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 8px;
  }

  .kasir-kembalian-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 4px 2px 14px;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
  }

  .kasir-not-found {
    grid-column: 1 / -1;
    padding: 28px 16px;
    text-align: center;
    font-size: 13px;
    color: #64748B;
  }

  /* Desain Nota / Struk Penjualan Apotek */
  .nota-modal-card {
    width: 100%;
    max-width: 580px;
    margin: 22px auto 0;
    padding: 24px 26px;
    border-radius: 22px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    box-sizing: border-box;
  }

  .nota-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }

  .nota-top-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .nota-top-title {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: #0F172A;
  }

  .nota-saved-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #DCFCE7;
    color: #15803D;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 11px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .nota-dashed-sheet {
    border: 1.5px dashed #CBD5E1;
    border-radius: 16px;
    padding: 22px 24px;
    background: #FFFFFF;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size: 12px;
    line-height: 1.65;
    color: #334155;
  }

  .nota-header-center {
    text-align: center;
    margin-bottom: 8px;
  }

  .nota-store-name {
    font-weight: 800;
    font-size: 12.5px;
    color: #0F172A;
    margin-bottom: 1px;
  }

  .nota-store-sub {
    color: #475569;
    font-size: 11.5px;
  }

  .nota-eq-divider {
    text-align: center;
    letter-spacing: 0.5px;
    color: #94A3B8;
    margin: 6px 0 10px;
    font-size: 11.5px;
    overflow: hidden;
    white-space: nowrap;
  }

  .nota-meta-list {
    padding-bottom: 10px;
    border-bottom: 1.5px dashed #CBD5E1;
    margin-bottom: 12px;
  }

  .nota-meta-row {
    display: flex;
    justify-content: flex-start;
    align-items: baseline;
    gap: 8px;
    padding: 1.5px 0;
    font-size: 12px;
  }

  .nota-meta-key {
    min-width: 96px;
    color: #334155;
    flex-shrink: 0;
  }

  .nota-meta-val {
    color: #1E293B;
    overflow-wrap: anywhere;
  }

  .nota-items-block {
    padding-bottom: 12px;
    border-bottom: 1.5px dashed #CBD5E1;
    margin-bottom: 12px;
  }

  .nota-line-item {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
    padding: 2px 0;
    font-size: 12px;
    color: #0F172A;
  }

  .nota-line-item > span:first-child {
    min-width: 0;
    overflow-wrap: anywhere;
  }

  .nota-line-item > span:last-child {
    white-space: nowrap;
    flex-shrink: 0;
  }

  .nota-summary-block {
    margin-bottom: 16px;
  }

  .nota-summary-line {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 16px;
    padding: 1.5px 0;
    font-size: 12px;
    color: #334155;
  }

  .nota-summary-total {
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 2px;
  }

  .nota-thanks {
    text-align: center;
    font-style: italic;
    color: #475569;
    font-size: 11.5px;
    margin-top: 12px;
  }

  .nota-actions-bar {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
  }

  @media (max-width: 960px) {
    .kasir-split {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 768px) {
    .nota-modal-card {
      margin: 18px auto 0;
      padding: 18px;
      border-radius: 16px;
    }
    .nota-dashed-sheet {
      padding: 16px;
    }
  }

  @media (max-width: 640px) {
    .kasir-card {
      padding: 16px 14px;
      border-radius: 16px;
    }
    .kasir-card-head {
      flex-wrap: wrap;
    }
    .kasir-pick-grid,
    .kasir-two-col {
      grid-template-columns: 1fr;
    }
    .kasir-search-box {
      width: 100%;
    }
    .kasir-cart-row {
      flex-wrap: wrap;
    }
    .nota-actions-bar .btn {
      flex: 1 1 auto;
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

    $metodeLabel = $struk['metode_bayar'] ?? 'Tunai';
    if (str_starts_with($metodeLabel, 'Tunai')) {
        $metodeLabel = 'Tunai';
    }
  @endphp

  <div class="page-head">
    <div>
      <h1>Penjualan Obat (Kasir)</h1>
      <p id="kasir-page-subtitle">{{ $struk ? 'Transaksi berhasil disimpan dan nota penjualan siap dicetak.' : 'Cari obat, validasi ketersediaan stok, hitung total otomatis, dan cetak nota.' }}</p>
    </div>
    <div class="clock-tag">&#128338; {{ $labelHariTanggal }}</div>
  </div>

  @if(session('success') && !$struk)
    <div class="ok-box" style="margin-bottom:14px;">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="err-box" style="margin-bottom:14px;">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="err-box" style="margin-bottom:14px;">{{ $errors->first() }}</div>
  @endif

  <div id="kasir-main-view" style="{{ $struk ? 'display:none;' : '' }}">
    <div class="kasir-split">
      <!-- Kolom 1: Pilih Obat yang Dibeli -->
      <div class="kasir-card">
        <div class="kasir-card-head">
          <h2 class="kasir-card-title">1. Pilih Obat yang Dibeli</h2>
          <div class="kasir-search-box">
            <span class="kasir-search-ico">&#128269;</span>
            <input type="text" id="kasir-q" name="q" value="{{ $q ?? '' }}" placeholder="Ketik nama atau kode obat..." autocomplete="off" />
          </div>
        </div>

        <div class="kasir-pick-grid" id="kasir-pick-grid">
          @foreach($daftarObat as $m)
            @php
              $st = \App\Services\ApotekDataStore::statusStok($m);
              $habis = (int) $m['stok_tersedia'] <= 0;
              $searchText = strtolower(($m['kode_obat'] ?? '') . ' ' . ($m['nama_obat'] ?? '') . ' ' . ($m['kategori'] ?? '') . ' ' . ($m['dosis'] ?? ''));
            @endphp
            <div class="kasir-card-item {{ $habis ? 'is-empty' : '' }}"
              data-kode="{{ $m['kode_obat'] }}"
              data-nama="{{ $m['nama_obat'] }}"
              data-dosis="{{ $m['dosis'] }}"
              data-satuan="{{ $m['satuan'] }}"
              data-harga="{{ (int) $m['harga_jual'] }}"
              data-stok="{{ (int) $m['stok_tersedia'] }}"
              data-habis="{{ $habis ? '1' : '0' }}"
              data-search="{{ $searchText }}">
              <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px; width:100%;">
                <div>
                  <div style="font-weight:700; font-size:13.5px; color:#0F172A;">{{ $m['nama_obat'] }}</div>
                  <div style="font-size:11.5px; color:#94A3B8; margin-top:2px;">{{ $m['kode_obat'] }} &bull; {{ $m['dosis'] }} / {{ $m['satuan'] }}</div>
                </div>
                <span class="pill {{ $st['cls'] }}">{{ $m['stok_tersedia'] }} {{ $m['satuan'] }}</span>
              </div>

              <div class="kasir-card-foot">
                <strong style="color:#108962; font-size:14px;">Rp {{ number_format($m['harga_jual'], 0, ',', '.') }}</strong>
                @if($habis)
                  <span style="font-size:11.5px; font-weight:700; color:#E11D48;">Stok Habis</span>
                @else
                  <span class="kasir-card-action" style="font-size:11.5px; color:#94A3B8;">+ Klik pilih</span>
                @endif
              </div>
            </div>
          @endforeach
          <div id="kasir-not-found" class="kasir-not-found" style="display:none;"></div>
        </div>
      </div>

      <!-- Kolom 2: Rincian Transaksi Penjualan -->
      <div class="kasir-card">
        <div class="kasir-card-head">
          <h2 class="kasir-card-title">2. Rincian Transaksi Penjualan</h2>
          <button type="button" id="btn-kosongkan-kasir" class="btn btn-ghost btn-sm">Kosongkan</button>
        </div>

        <form method="POST" action="{{ route('transaksi.penjualan.store') }}" id="form-penjualan-kasir">
          @csrf

          <div class="kasir-field">
            <label class="kasir-label" for="id_pasien">Kaitkan Data Pasien <small>(Opsional untuk pembelian umum)</small></label>
            <select id="id_pasien" name="id_pasien" class="kasir-select">
              <option value="">-- Pembeli Umum (Opsional) --</option>
              @foreach($db['pasien'] as $p)
                <option value="{{ $p['id_pasien'] }}">{{ $p['nama_pasien'] }} &mdash; {{ $p['no_telepon'] }}</option>
              @endforeach
            </select>
          </div>

          <div id="kasir-empty-hint" class="kasir-empty-hint">
            Belum ada obat dipilih. Klik kartu obat di sebelah kiri untuk menambahkan ke transaksi.
          </div>

          <div id="kasir-cart-items" class="kasir-cart-list"></div>
          <div id="kasir-hidden-inputs"></div>

          <div class="kasir-summary-card">
            <div class="kasir-summary-row">
              <span>Jumlah Item</span>
              <strong id="kasir-jumlah-item" style="color:#0F172A;">0 item</strong>
            </div>
            <div class="kasir-summary-total">
              <span>Total Pembayaran</span>
              <span id="kasir-total-bayar">Rp 0</span>
            </div>
          </div>

          <div class="kasir-two-col">
            <div>
              <label class="kasir-label" for="metode_bayar">Metode Bayar</label>
              <select id="metode_bayar" name="metode_bayar" class="kasir-select">
                <option value="Tunai (Cash)">Tunai (Cash)</option>
                <option value="QRIS / Transfer">QRIS / Transfer</option>
              </select>
            </div>
            <div>
              <label class="kasir-label" for="uang_diterima">Uang Diterima (Rp)</label>
              <input type="number" id="uang_diterima" name="uang_diterima" class="kasir-input" min="0" step="500" placeholder="0" />
            </div>
          </div>

          <div class="kasir-kembalian-bar">
            <span>Kembalian</span>
            <span id="kasir-kembalian" style="color:#108962; font-weight:800;">Rp 0</span>
          </div>

          <button type="submit" class="btn btn-solid btn-md" style="width:100%;">
            &#10003; Simpan Transaksi &amp; Cetak Struk
          </button>
        </form>
      </div>
    </div>
  </div>

  @if($struk)
    <div class="nota-modal-card" id="nota-struk-box">
      <div class="nota-top-bar">
        <div class="nota-top-left">
          <span style="font-size:18px; line-height:1;">&#129534;</span>
          <h2 class="nota-top-title">Nota / Struk Penjualan Apotek</h2>
        </div>
        <span class="nota-saved-pill">&#10003; Tersimpan</span>
      </div>

      <div class="nota-dashed-sheet">
        <div class="nota-header-center">
          <div class="nota-store-name">APOTEK SR FARMA</div>
          <div class="nota-store-sub">Jl. KKA Sp. Elak Desa Paloh Igeuh</div>
          <div class="nota-store-sub">Kec. Dewantara &bull; Apt. Suci Dian Utami, S.Farm</div>
          <div class="nota-eq-divider">===================================================</div>
        </div>

        <div class="nota-meta-list">
          <div class="nota-meta-row">
            <span class="nota-meta-key">No. Nota</span>
            <span class="nota-meta-val">: {{ $struk['no_nota'] }}</span>
          </div>
          <div class="nota-meta-row">
            <span class="nota-meta-key">Tanggal</span>
            <span class="nota-meta-val">: {{ $struk['tanggal_transaksi'] ?? now()->format('Y-m-d H:i') }}</span>
          </div>
          <div class="nota-meta-row">
            <span class="nota-meta-key">Pasien</span>
            <span class="nota-meta-val">: {{ $struk['nama_pasien'] }}</span>
          </div>
          <div class="nota-meta-row">
            <span class="nota-meta-key">Metode</span>
            <span class="nota-meta-val">: {{ $metodeLabel }}</span>
          </div>
        </div>

        <div class="nota-items-block">
          @foreach($struk['items'] ?? [] as $it)
            <div class="nota-line-item">
              <span>{{ $it['nama_obat'] }} ({{ $it['jumlah_jual'] }} x {{ number_format($it['harga_jual_satuan'], 0, ',', '.') }})</span>
              <span>{{ number_format($it['subtotal'], 0, ',', '.') }}</span>
            </div>
          @endforeach
        </div>

        <div class="nota-summary-block">
          <div class="nota-summary-line nota-summary-total">
            <span>TOTAL</span>
            <span>Rp {{ number_format($struk['total_bayar'], 0, ',', '.') }}</span>
          </div>
          <div class="nota-summary-line">
            <span>BAYAR</span>
            <span>Rp {{ number_format($struk['uang_diterima'], 0, ',', '.') }}</span>
          </div>
          <div class="nota-summary-line">
            <span>KEMBALI</span>
            <span>Rp {{ number_format($struk['kembalian'], 0, ',', '.') }}</span>
          </div>
        </div>

        <div class="nota-thanks">Terima kasih. Semoga lekas sembuh!</div>
      </div>

      <div class="nota-actions-bar">
        <button type="button" class="btn btn-ghost btn-md" id="btn-tutup-nota">Tutup</button>
        <button type="button" class="btn btn-solid btn-md" id="btn-cetak-struk">&#128424; Cetak Struk</button>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
<script>
(function () {
  const cartItems = [];

  const cards = Array.from(document.querySelectorAll('.kasir-card-item'));
  const cartContainer = document.getElementById('kasir-cart-items');
  const hiddenInputsEl = document.getElementById('kasir-hidden-inputs');
  const emptyHint = document.getElementById('kasir-empty-hint');
  const inputUang = document.getElementById('uang_diterima');
  const inputCari = document.getElementById('kasir-q');
  const notFoundEl = document.getElementById('kasir-not-found');
  const btnKosong = document.getElementById('btn-kosongkan-kasir');
  const formKasir = document.getElementById('form-penjualan-kasir');
  const selectPasien = document.getElementById('id_pasien');
  const selectMetode = document.getElementById('metode_bayar');

  const elItem = document.getElementById('kasir-jumlah-item');
  const elTotal = document.getElementById('kasir-total-bayar');
  const elKembali = document.getElementById('kasir-kembalian');

  const formatRp = (val) => 'Rp ' + Math.max(0, Math.round(Number(val) || 0)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

  function syncCards() {
    cards.forEach((card) => {
      const kode = card.getAttribute('data-kode');
      const found = cartItems.find((i) => i.kode === kode);
      const isActive = Boolean(found && found.qty > 0);
      const actionEl = card.querySelector('.kasir-card-action');
      const badgeEl = card.querySelector('.kasir-in-cart-badge');

      card.classList.toggle('in-cart', isActive);
      if (card.getAttribute('data-habis') === '1') return;

      if (isActive) {
        if (actionEl) {
          actionEl.outerHTML = '<span class="kasir-in-cart-badge">Di keranjang: ' + found.qty + '</span>';
        } else if (badgeEl) {
          badgeEl.textContent = 'Di keranjang: ' + found.qty;
        }
      } else if (badgeEl) {
        badgeEl.outerHTML = '<span class="kasir-card-action" style="font-size:11.5px; color:#94A3B8;">+ Klik pilih</span>';
      }
    });
  }

  function renderCart() {
    const validItems = cartItems.filter((i) => i.qty > 0);
    cartItems.length = 0;
    cartItems.push(...validItems);

    if (cartItems.length === 0) {
      if (emptyHint) emptyHint.style.display = '';
      if (cartContainer) cartContainer.innerHTML = '';
      if (hiddenInputsEl) hiddenInputsEl.innerHTML = '';
      if (elItem) elItem.textContent = '0 item';
      if (elTotal) elTotal.textContent = 'Rp 0';
      if (elKembali) elKembali.textContent = 'Rp 0';
      syncCards();
      return;
    }

    if (emptyHint) emptyHint.style.display = 'none';

    let totalQty = 0;
    let grandTotal = 0;
    let htmlRows = '';
    let htmlHidden = '';

    cartItems.forEach((item, idx) => {
      const subtotal = item.qty * item.harga;
      totalQty += item.qty;
      grandTotal += subtotal;

      htmlRows += `
        <div class="kasir-cart-row" data-idx="${idx}">
          <div style="min-width:0; flex:1;">
            <div style="font-size:13.5px; font-weight:700; color:#0F172A;">${item.nama} ${item.dosis}</div>
            <div style="font-size:11.5px; color:#94A3B8; margin-top:2px;">${formatRp(item.harga)} / ${item.satuan}</div>
          </div>
          <div class="kasir-stepper">
            <button type="button" class="kasir-step-btn btn-minus" data-idx="${idx}">-</button>
            <input type="number" class="kasir-qty-input input-qty-row" data-idx="${idx}" min="1" max="${item.stok}" value="${item.qty}" />
            <button type="button" class="kasir-step-btn btn-plus" data-idx="${idx}">+</button>
          </div>
          <div style="font-size:13.5px; font-weight:800; color:#0F172A; min-width:74px; text-align:right;">${formatRp(subtotal)}</div>
        </div>
      `;

      htmlHidden += `
        <input type="hidden" name="items[${idx}][kode_obat]" value="${item.kode}" />
        <input type="hidden" name="items[${idx}][jumlah_jual]" value="${item.qty}" />
      `;
    });

    htmlHidden += `
      <input type="hidden" name="kode_obat" value="${cartItems[0].kode}" />
      <input type="hidden" name="jumlah_jual" value="${cartItems[0].qty}" />
    `;

    if (cartContainer) cartContainer.innerHTML = htmlRows;
    if (hiddenInputsEl) hiddenInputsEl.innerHTML = htmlHidden;

    if (elItem) elItem.textContent = totalQty + ' item';
    if (elTotal) elTotal.textContent = formatRp(grandTotal);

    const uang = inputUang && inputUang.value !== '' ? (Number(inputUang.value) || 0) : 0;
    if (elKembali) elKembali.textContent = formatRp(uang > grandTotal ? uang - grandTotal : 0);

    cartContainer?.querySelectorAll('.btn-minus').forEach((btn) => {
      btn.addEventListener('click', () => {
        const idx = Number(btn.getAttribute('data-idx'));
        if (!cartItems[idx]) return;
        cartItems[idx].qty -= 1;
        renderCart();
      });
    });

    cartContainer?.querySelectorAll('.btn-plus').forEach((btn) => {
      btn.addEventListener('click', () => {
        const idx = Number(btn.getAttribute('data-idx'));
        if (!cartItems[idx]) return;
        if (cartItems[idx].qty + 1 <= cartItems[idx].stok) {
          cartItems[idx].qty += 1;
          renderCart();
        }
      });
    });

    cartContainer?.querySelectorAll('.input-qty-row').forEach((inp) => {
      inp.addEventListener('change', (e) => {
        const idx = Number(inp.getAttribute('data-idx'));
        if (!cartItems[idx]) return;
        let val = parseInt(e.target.value, 10);
        if (isNaN(val) || val < 1) val = 1;
        if (val > cartItems[idx].stok) val = cartItems[idx].stok;
        cartItems[idx].qty = val;
        renderCart();
      });
    });

    syncCards();
  }

  cards.forEach((card) => {
    card.addEventListener('click', () => {
      if (card.getAttribute('data-habis') === '1') return;
      const kode = card.getAttribute('data-kode');
      const stok = Number(card.getAttribute('data-stok')) || 0;
      if (!kode || stok <= 0) return;

      const existing = cartItems.find((i) => i.kode === kode);
      if (existing) {
        if (existing.qty + 1 <= stok) {
          existing.qty += 1;
        }
      } else {
        cartItems.push({
          kode: kode,
          nama: card.getAttribute('data-nama') || '',
          dosis: card.getAttribute('data-dosis') || '',
          satuan: card.getAttribute('data-satuan') || 'Strip',
          harga: Number(card.getAttribute('data-harga')) || 0,
          stok: stok,
          qty: 1
        });
      }
      renderCart();
    });
  });

  inputUang?.addEventListener('input', () => {
    renderCart();
  });

  btnKosong?.addEventListener('click', () => {
    cartItems.length = 0;
    if (selectPasien) selectPasien.value = '';
    if (selectMetode) selectMetode.value = 'Tunai (Cash)';
    if (inputUang) inputUang.value = '';
    renderCart();
  });

  inputCari?.addEventListener('input', () => {
    const rawQ = inputCari.value.trim();
    const q = rawQ.toLowerCase();
    let visibleCount = 0;

    cards.forEach((card) => {
      const hay = card.getAttribute('data-search') || '';
      const match = !q || hay.includes(q);
      card.style.display = match ? '' : 'none';
      if (match) visibleCount += 1;
    });

    if (notFoundEl) {
      if (visibleCount === 0) {
        notFoundEl.textContent = 'Obat tidak ditemukan untuk kata kunci "' + rawQ + '".';
        notFoundEl.style.display = 'block';
      } else {
        notFoundEl.style.display = 'none';
      }
    }
  });

  formKasir?.addEventListener('submit', (e) => {
    if (cartItems.length === 0) {
      e.preventDefault();
    }
  });

  document.getElementById('btn-tutup-nota')?.addEventListener('click', () => {
    const notaBox = document.getElementById('nota-struk-box');
    const mainView = document.getElementById('kasir-main-view');
    const subEl = document.getElementById('kasir-page-subtitle');
    if (notaBox) notaBox.style.display = 'none';
    if (mainView) mainView.style.display = '';
    if (subEl) subEl.textContent = 'Cari obat, validasi ketersediaan stok, hitung total otomatis, dan cetak nota.';
  });

  document.getElementById('btn-cetak-struk')?.addEventListener('click', () => {
    const sheet = document.querySelector('#nota-struk-box .nota-dashed-sheet');
    if (!sheet) {
      window.print();
      return;
    }

    const printWin = window.open('', '_blank', 'width=620,height=780');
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
        <title>Struk Penjualan — Apotek SR Farma</title>
        <style>
          body {
            margin: 24px;
            background: #FFFFFF;
            color: #334155;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 12px;
            line-height: 1.65;
          }
          .nota-dashed-sheet {
            max-width: 560px;
            margin: 0 auto;
            border: 1.5px dashed #94A3B8;
            border-radius: 16px;
            padding: 22px 24px;
          }
          .nota-header-center { text-align: center; margin-bottom: 8px; }
          .nota-store-name { font-weight: 800; color: #0F172A; }
          .nota-store-sub { color: #475569; font-size: 11.5px; }
          .nota-eq-divider { text-align: center; letter-spacing: 0.5px; color: #94A3B8; margin: 6px 0 10px; overflow: hidden; white-space: nowrap; }
          .nota-meta-list {
            padding-bottom: 10px;
            border-bottom: 1.5px dashed #94A3B8;
            margin-bottom: 12px;
          }
          .nota-meta-row { display: flex; gap: 8px; padding: 1.5px 0; }
          .nota-meta-key { min-width: 96px; color: #334155; }
          .nota-items-block {
            padding-bottom: 12px;
            border-bottom: 1.5px dashed #94A3B8;
            margin-bottom: 12px;
          }
          .nota-line-item, .nota-summary-line {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 1.5px 0;
          }
          .nota-summary-total { font-weight: 800; color: #0F172A; }
          .nota-thanks {
            text-align: center;
            font-style: italic;
            color: #475569;
            margin-top: 12px;
          }
          @media print {
            body { margin: 0; }
            .nota-dashed-sheet { max-width: 100%; border: none; padding: 8px; }
          }
        </style>
      </head>
      <body>
        ${sheet.outerHTML}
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

  renderCart();
})();
</script>
@endpush