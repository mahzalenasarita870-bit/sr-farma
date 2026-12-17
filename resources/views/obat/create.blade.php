@extends('layouts.app')
@section('title', 'Tambah Obat — Apotek SR Farma')

@push('styles')
<style>
  .obat-editor-card {
    width: 100%;
    max-width: 780px;
    margin: 20px auto 0;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 22px;
    padding: 26px 28px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
  }

  .obat-editor-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 18px;
    margin-bottom: 20px;
    border-bottom: 1px solid #F1F5F9;
  }

  .obat-editor-badge {
    background: #DCFCE7;
    color: #15803D;
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .obat-editor-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 18px;
  }

  .obat-editor-full {
    grid-column: 1 / -1;
  }

  #form-tambah-obat .obat-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
  }

  #form-tambah-obat .obat-input,
  #form-tambah-obat .obat-select {
    display: block;
    width: 100%;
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

  #form-tambah-obat .obat-input::placeholder {
    color: #94A3B8;
  }

  #form-tambah-obat .obat-input:focus,
  #form-tambah-obat .obat-select:focus {
    outline: none;
    border-color: #108962;
    box-shadow: 0 0 0 3px rgba(16, 137, 98, 0.14);
  }

  .obat-editor-foot {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    margin-top: 24px;
  }

  @media (max-width: 640px) {
    .obat-editor-card {
      margin: 16px auto 0;
      padding: 18px;
    }
    .obat-editor-grid {
      grid-template-columns: 1fr;
    }
    .obat-editor-head {
      flex-wrap: wrap;
    }
  }
</style>
@endpush

@section('content')
  <div class="page-head">
    <div>
      <h1>Data Master &amp; Stok Obat</h1>
      <p>Formulir tambah dan ubah data master obat, harga beli/jual, dan batas minimum.</p>
    </div>
    <div class="clock-tag">&#128338; Senin, 14 Des 2026 &bull; 08.00–23.00 WIB</div>
  </div>

  <div class="obat-editor-card">
    <div class="obat-editor-head">
      <div style="display:flex; align-items:center; gap:10px;">
        <span style="font-size:18px; line-height:1;">&#128138;</span>
        <h2 style="margin:0; font-size:16px; font-weight:800; color:#0F172A;">Tambah / Ubah Data Master Obat</h2>
      </div>
      <span class="obat-editor-badge">Khusus Pemilik / Apoteker</span>
    </div>

    <form method="POST" action="{{ route('obat.store') }}" id="form-tambah-obat">
      @csrf

      <div class="obat-editor-grid">
        <div>
          <label class="obat-label" for="kode_obat">Kode Obat</label>
          <input type="text" id="kode_obat" name="kode_obat" class="obat-input" value="{{ old('kode_obat', $nextKode) }}" required />
        </div>

        <div>
          <label class="obat-label" for="kategori">Kategori</label>
          <select id="kategori" name="kategori" class="obat-select" required>
            @foreach(['Analgesik / Antipiretik', 'Antibiotik', 'Lambung & Pencernaan', 'Alergi / Pernapasan', 'Vitamin & Suplemen', 'Obat Luar / Antiseptik'] as $kat)
              <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
          </select>
        </div>

        <div class="obat-editor-full">
          <label class="obat-label" for="nama_obat">Nama Obat</label>
          <input type="text" id="nama_obat" name="nama_obat" class="obat-input" value="{{ old('nama_obat') }}" required placeholder="Contoh: Ibuprofen" />
        </div>

        <div>
          <label class="obat-label" for="dosis">Dosis / Kekuatan</label>
          <input type="text" id="dosis" name="dosis" class="obat-input" value="{{ old('dosis') }}" required placeholder="Contoh: 400 mg" />
        </div>

        <div>
          <label class="obat-label" for="satuan">Satuan</label>
          <select id="satuan" name="satuan" class="obat-select" required>
            @foreach(['Strip', 'Botol', 'Sachet', 'Tablet', 'Box', 'Tube'] as $sat)
              <option value="{{ $sat }}" {{ old('satuan') === $sat ? 'selected' : '' }}>{{ $sat }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="obat-label" for="harga_beli">Harga Beli (Rp) &mdash; BR-03</label>
          <input type="number" id="harga_beli" name="harga_beli" class="obat-input" min="0" step="100" value="{{ old('harga_beli', 0) }}" required />
        </div>

        <div>
          <label class="obat-label" for="harga_jual">Harga Jual (Rp) &mdash; BR-03</label>
          <input type="number" id="harga_jual" name="harga_jual" class="obat-input" min="0" step="100" value="{{ old('harga_jual', 0) }}" required />
        </div>

        <div>
          <label class="obat-label" for="stok_tersedia">Stok Awal</label>
          <input type="number" id="stok_tersedia" name="stok_tersedia" class="obat-input" min="0" value="{{ old('stok_tersedia', 0) }}" required />
        </div>

        <div>
          <label class="obat-label" for="stok_minimum">Batas Stok Minimum &mdash; BR-02</label>
          <input type="number" id="stok_minimum" name="stok_minimum" class="obat-input" min="0" value="{{ old('stok_minimum', 10) }}" required />
        </div>
      </div>

      <div class="obat-editor-foot">
        <a class="btn btn-ghost btn-md" href="{{ route('obat.index') }}">Batal</a>
        <button type="submit" class="btn btn-solid btn-md">&#10003; Simpan Data Obat</button>
      </div>
    </form>
  </div>
@endsection