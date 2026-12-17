<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Apotek SR Farma')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <style>
    .side {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 16px 14px;
      box-sizing: border-box;
    }

    .side-head {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 4px 6px 14px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }

    .side-brand-box {
      width: 38px;
      height: 38px;
      border-radius: 11px;
      background: #FFFFFF;
      color: #065F46;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: 800;
      line-height: 1;
      flex: 0 0 38px;
    }

    .side-group {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.65);
      padding: 14px 10px 6px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 10px 12px;
      margin: 3px 0;
      border-radius: 12px;
      color: rgba(255, 255, 255, 0.92);
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .nav-link-left {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    .nav-emoji {
      font-size: 14px;
      line-height: 1;
      flex: 0 0 auto;
    }

    .nav-link:hover {
      background: rgba(255, 255, 255, 0.1);
      color: #FFFFFF;
    }

    .nav-link.active {
      background: #FFFFFF;
      color: #064E3B;
      font-weight: 700;
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.14);
    }

    .nav-count {
      background: #E11D48;
      color: #FFFFFF;
      font-size: 10.5px;
      font-weight: 800;
      line-height: 1;
      padding: 4px 7px;
      border-radius: 999px;
      flex: 0 0 auto;
    }

    .side-foot {
      padding-top: 12px;
      border-top: 1px solid rgba(255, 255, 255, 0.14);
    }

    .side-avatar {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      background: #10B981;
      color: #FFFFFF;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 800;
      flex: 0 0 34px;
    }

    .btn-keluar-srf {
      width: 100%;
      margin-top: 8px;
      padding: 9px 14px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.22);
      background: rgba(255, 255, 255, 0.08);
      color: #FFFFFF;
      font-size: 12.5px;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      transition: background-color 0.15s ease;
    }

    .btn-keluar-srf:hover {
      background: rgba(255, 255, 255, 0.15);
    }

    .mobile-bar {
      display: none;
    }

    .side-backdrop {
      display: none;
    }

    @media (max-width: 980px) {
      .mobile-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: var(--brand-dark);
        color: #ffffff;
        padding: 10px 14px;
        border-radius: 12px;
        margin-bottom: 16px;
      }

      .mobile-menu-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 9px;
        padding: 7px 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
      }

      .side {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 272px;
        max-width: 85vw;
        height: 100vh;
        z-index: 90;
        transform: translateX(-100%);
        transition: transform 0.2s ease;
        box-shadow: 12px 0 30px rgba(15, 23, 42, 0.25);
      }

      body.side-open .side {
        transform: translateX(0);
      }

      .side-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 80;
      }

      body.side-open .side-backdrop {
        display: block;
      }
    }
  </style>
  @stack('styles')
</head>
<body>
  @php
    $user = session('apotek_user');
    $db = \App\Services\ApotekDataStore::get();
    $isOwner = ($user['peran'] ?? '') === 'Pemilik / Apoteker';
    $menipisCount = collect($db['obat'] ?? [])->where('status_aktif', 'Aktif')->filter(fn($m) => ($m['stok_tersedia'] ?? 0) <= ($m['stok_minimum'] ?? 0))->count();
    $inisial = collect(explode(' ', $user['nama_lengkap'] ?? 'SR'))->take(2)->map(fn($x) => mb_substr($x, 0, 1))->implode('');
  @endphp

  <div class="side-backdrop" id="sideBackdrop"></div>

  <div class="shell">
    <aside class="side" id="appSidebar">
      <div>
        <div class="side-head">
          <div class="side-brand-box">+</div>
          <div>
            <div style="font-size:14px; font-weight:800; letter-spacing:0.02em;">APOTEK SR FARMA</div>
            <div style="font-size:11px; color:rgba(255,255,255,0.78);">Sistem Operasional</div>
          </div>
        </div>

        <div class="side-group">MENU UTAMA</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
          <span class="nav-link-left">
            <span class="nav-emoji" aria-hidden="true">&#127968;</span>
            <span>Beranda &amp; Ringkasan</span>
          </span>
        </a>

        <a class="nav-link {{ request()->routeIs('transaksi.index') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
          <span class="nav-link-left">
            <span class="nav-emoji" aria-hidden="true">&#128722;</span>
            <span>Penjualan Obat (Kasir)</span>
          </span>
        </a>

        <a class="nav-link {{ request()->routeIs('transaksi.masuk') ? 'active' : '' }}" href="{{ route('transaksi.masuk') }}">
          <span class="nav-link-left">
            <span class="nav-emoji" aria-hidden="true">&#128230;</span>
            <span>Catat Obat Masuk</span>
          </span>
        </a>

        <a class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}" href="{{ route('obat.index') }}">
          <span class="nav-link-left">
            <span class="nav-emoji" aria-hidden="true">&#128138;</span>
            <span>Data &amp; Stok Obat</span>
          </span>
          @if($menipisCount > 0)
            <span class="nav-count">{{ $menipisCount }}</span>
          @endif
        </a>

        <a class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}" href="{{ route('pasien.index') }}">
          <span class="nav-link-left">
            <span class="nav-emoji" aria-hidden="true">&#129489;&zwj;&#9877;&#65039;</span>
            <span>Data Pasien</span>
          </span>
        </a>

        @if($isOwner)
          <div class="side-group">MANAJEMEN &amp; LAPORAN</div>
          <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
            <span class="nav-link-left">
              <span class="nav-emoji" aria-hidden="true">&#128202;</span>
              <span>Laporan Penjualan &amp; Stok</span>
            </span>
          </a>

          <a class="nav-link {{ request()->routeIs('akses.*') ? 'active' : '' }}" href="{{ route('akses.index') }}">
            <span class="nav-link-left">
              <span class="nav-emoji" aria-hidden="true">&#128272;</span>
              <span>Hak Akses &amp; Cadangan</span>
            </span>
          </a>
        @endif

        <div class="side-group">BANTUAN</div>
        <a class="nav-link {{ request()->routeIs('panduan.*') ? 'active' : '' }}" href="{{ route('panduan.index') }}">
          <span class="nav-link-left">
            <span class="nav-emoji" aria-hidden="true">&#10067;</span>
            <span>Panduan Singkat (Help)</span>
          </span>
        </a>
      </div>

      <div class="side-foot">
        <div style="display:flex; align-items:center; gap:10px; padding:4px 4px 8px;">
          <div class="side-avatar">{{ strtoupper($inisial) }}</div>
          <div style="min-width:0;">
            <div style="font-size:12.5px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user['nama_lengkap'] ?? '-' }}</div>
            <div style="font-size:11px; color:rgba(255,255,255,0.75);">Peran: {{ $user['peran'] ?? '-' }}</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn-keluar-srf">Keluar dari Sistem</button>
        </form>
      </div>
    </aside>

    <main class="content">
      <div class="mobile-bar">
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi">
          <span>&#9776;</span>
          <span>Menu</span>
        </button>
        <div style="font-size:13px; font-weight:800;">APOTEK SR FARMA</div>
      </div>

      @if(session('success'))
        <div class="note-box" style="background:var(--brand-soft); border-color:var(--brand-main); color:var(--brand-dark); margin-bottom:16px;">
          ✓ {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="err-box" style="margin-bottom:16px;">{{ session('error') }}</div>
      @endif
      @yield('content')
    </main>
  </div>

  <script>
    (function () {
      const btn = document.getElementById('mobileMenuBtn');
      const backdrop = document.getElementById('sideBackdrop');

      function setMenuOpen(open) {
        document.body.classList.toggle('side-open', Boolean(open));
      }

      if (btn) {
        btn.addEventListener('click', function () {
          setMenuOpen(!document.body.classList.contains('side-open'));
        });
      }

      if (backdrop) {
        backdrop.addEventListener('click', function () {
          setMenuOpen(false);
        });
      }

      const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      const bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

      function updateClockTags() {
        const now = new Date();
        const wib = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
        const hari = hariIndo[wib.getDay()] || '';
        const tgl = wib.getDate();
        const bln = bulanIndo[wib.getMonth()] || '';
        const thn = wib.getFullYear();
        const jam = String(wib.getHours()).padStart(2, '0');
        const mnt = String(wib.getMinutes()).padStart(2, '0');
        const label = `${hari}, ${tgl} ${bln} ${thn} • ${jam}.${mnt} WIB`;

        document.querySelectorAll('.clock-tag').forEach((el) => {
          el.innerHTML = `&#128338; ${label}`;
        });
      }

      updateClockTags();
      setInterval(updateClockTags, 1000);
    })();
  </script>

  @stack('scripts')
</body>
</html>