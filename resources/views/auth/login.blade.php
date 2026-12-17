<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk ke Sistem — Apotek SR Farma</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <style>
    * {
      box-sizing: border-box;
    }

    body.login-page {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px;
      background:
        radial-gradient(circle at 12% 14%, rgba(16, 185, 129, 0.14) 0%, rgba(16, 185, 129, 0) 42%),
        radial-gradient(circle at 86% 84%, rgba(15, 138, 99, 0.08) 0%, rgba(15, 138, 99, 0) 46%),
        linear-gradient(135deg, #E8F3EE 0%, #EEF4F2 48%, #F4F6F8 100%);
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
      color: #0F172A;
    }

    .login-card {
      width: 100%;
      max-width: 980px;
      display: grid;
      grid-template-columns: 380px minmax(0, 1fr);
      background: #FFFFFF;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 22px 54px rgba(15, 23, 42, 0.09);
    }

    .login-left {
      position: relative;
      background: #065F46;
      color: #FFFFFF;
      padding: 36px 34px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 32px;
      overflow: hidden;
    }

    .login-left::after {
      content: "";
      position: absolute;
      right: -72px;
      bottom: -72px;
      width: 215px;
      height: 215px;
      border-radius: 999px;
      background: rgba(16, 185, 129, 0.24);
      pointer-events: none;
    }

    .login-left > * {
      position: relative;
      z-index: 1;
    }

    .login-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.14);
      font-size: 11.5px;
      font-weight: 600;
      width: fit-content;
    }

    .login-left h1 {
      margin: 18px 0 12px;
      font-size: 31px;
      line-height: 1.15;
      font-weight: 800;
      letter-spacing: -0.02em;
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
      color: #FFFFFF;
    }

    .login-desc {
      margin: 0;
      font-size: 13px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.86);
    }

    .login-info-title {
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.75);
      margin-bottom: 6px;
    }

    .login-info-line {
      font-size: 12px;
      line-height: 1.65;
      color: rgba(255, 255, 255, 0.94);
    }

    .login-right {
      padding: 40px 42px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: #FFFFFF;
    }

    .login-right h2 {
      margin: 0 0 4px;
      font-size: 23px;
      font-weight: 800;
      letter-spacing: -0.015em;
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
      color: #0F172A;
    }

    .login-sub {
      margin: 0 0 22px;
      font-size: 12.5px;
      color: #64748B;
    }

    .role-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 18px;
    }

    .role-card {
      border: 1px solid #CBD5E1;
      border-radius: 10px;
      padding: 12px 14px;
      background: #FFFFFF;
      text-align: left;
      cursor: pointer;
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
    }

    .role-card.is-selected {
      border-color: #0F8A63;
      box-shadow: 0 0 0 2px rgba(15, 138, 99, 0.16);
    }

    .role-card-title {
      font-size: 12.5px;
      font-weight: 700;
      color: #0F172A;
      margin-bottom: 3px;
    }

    .role-card-desc {
      font-size: 11px;
      line-height: 1.4;
      color: #64748B;
    }

    .login-field {
      margin-bottom: 15px;
    }

    .login-label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      color: #1E293B;
      margin-bottom: 6px;
    }

    .login-input {
      width: 100%;
      height: 40px;
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid #CBD5E1;
      background: #FFFFFF;
      color: #0F172A;
      font-size: 13px;
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
    }

    .login-input:focus {
      outline: none;
      border-color: #0F8A63;
      box-shadow: 0 0 0 3px rgba(15, 138, 99, 0.12);
    }

    .login-btn {
      width: 100%;
      height: 42px;
      margin-top: 6px;
      border: none;
      border-radius: 8px;
      background: #0F8A63;
      color: #FFFFFF;
      font-size: 13px;
      font-weight: 700;
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
      cursor: pointer;
    }

    .login-btn:hover {
      background: #0B7251;
    }

    .login-foot-note {
      margin-top: 16px;
      font-size: 11px;
      line-height: 1.6;
      color: #94A3B8;
    }

    .login-foot-note a {
      color: #0F8A63;
      text-decoration: none;
      font-weight: 600;
    }

    @media (max-width: 820px) {
      .login-card {
        grid-template-columns: 1fr;
      }
      .login-left,
      .login-right {
        padding: 26px 22px;
      }
    }

    @media (max-width: 520px) {
      .role-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body class="login-page">
  @php
    $oldUsername = old('username', 'apoteker.suci');
    $selectedRole = old('peran', $peran ?? ($oldUsername === 'pegawai.sr' ? 'Pegawai Apotek' : 'Pemilik / Apoteker'));
  @endphp

  <div class="login-card">
    <div class="login-left">
      <div>
        <div class="login-badge">+ Sistem Informasi Apotek</div>
        <h1>Sistem Informasi Operasional Apotek SR Farma</h1>
        <p class="login-desc">
          Dirancang sederhana, bersih, dan mudah dipahami untuk pencatatan data obat, pasien, harga, transaksi masuk/keluar, peringatan stok minim, serta laporan otomatis.
        </p>
      </div>

      <div>
        <div class="login-info-title">APOTEK SR FARMA</div>
        <div class="login-info-line">
          <div>Apoteker: Apt. Suci Dian Utami, S.Farm</div>
          <div>Jl. KKA Sp. Elak Desa Paloh Igeuh, Kec. Dewantara</div>
          <div>Jam Praktik: Setiap Hari, 08.00 – 23.00 WIB</div>
        </div>
      </div>
    </div>

    <div class="login-right">
      <h2>Masuk ke Sistem</h2>
      <p class="login-sub">Silakan pilih peran dan masukkan akun pengguna (FR-10).</p>

      @if($errors->any())
        <div class="err-box" style="margin-bottom:14px;">{{ $errors->first() }}</div>
      @endif
      @if(session('error'))
        <div class="err-box" style="margin-bottom:14px;">{{ session('error') }}</div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" id="form-login-apotek">
        @csrf
        <input type="hidden" name="peran" id="login-peran" value="{{ $selectedRole }}" />

        <div class="role-grid">
          <button type="button" class="role-card {{ $selectedRole === 'Pegawai Apotek' ? 'is-selected' : '' }}"
            data-role="Pegawai Apotek" data-username="pegawai.sr">
            <div class="role-card-title">&#128105;&zwj;&#9877;&#65039; Pegawai Apotek</div>
            <div class="role-card-desc">Kasir, Obat Masuk, Stok, Pasien</div>
          </button>

          <button type="button" class="role-card {{ $selectedRole === 'Pemilik / Apoteker' ? 'is-selected' : '' }}"
            data-role="Pemilik / Apoteker" data-username="apoteker.suci">
            <div class="role-card-title">&#129489;&zwj;&#9877;&#65039; Pemilik / Apoteker</div>
            <div class="role-card-desc">Akses Penuh + Master &amp; Laporan</div>
          </button>
        </div>

        <div class="login-field">
          <label class="login-label" for="username">Nama Pengguna (Username)</label>
          <input type="text" id="username" name="username" class="login-input"
            value="{{ $oldUsername }}" required autocomplete="username" />
        </div>

        <div class="login-field">
          <label class="login-label" for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" class="login-input"
            value="" placeholder="Masukkan kata sandi" required autocomplete="current-password" />
        </div>

        <button type="submit" class="login-btn">Masuk ke Dashboard Apotek &rarr;</button>
      </form>

      <div class="login-foot-note">
        <div>
          Akun demo:
          <a href="#" data-fill-user="pegawai.sr" data-fill-role="Pegawai Apotek">pegawai.sr</a> /
          <a href="#" data-fill-user="apoteker.suci" data-fill-role="Pemilik / Apoteker">apoteker.suci</a>
        </div>
        <div>Kelompok 6 &bull; Sistem Informasi &bull; Universitas Malikussaleh</div>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const roleCards = Array.from(document.querySelectorAll('.role-card'));
      const peranInput = document.getElementById('login-peran');
      const usernameInput = document.getElementById('username');
      const passwordInput = document.getElementById('password');

      function selectRole(role, defaultUser) {
        if (peranInput) peranInput.value = role;
        roleCards.forEach((card) => {
          card.classList.toggle('is-selected', card.getAttribute('data-role') === role);
        });
        if (usernameInput && defaultUser) {
          usernameInput.value = defaultUser;
        }
        if (passwordInput) {
          passwordInput.focus();
        }
      }

      roleCards.forEach((card) => {
        card.addEventListener('click', () => {
          selectRole(card.getAttribute('data-role') || '', card.getAttribute('data-username') || '');
        });
      });

      document.querySelectorAll('[data-fill-user]').forEach((link) => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          selectRole(link.getAttribute('data-fill-role') || '', link.getAttribute('data-fill-user') || '');
        });
      });
    })();
  </script>
</body>
</html>