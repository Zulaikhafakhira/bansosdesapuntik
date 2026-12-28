
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - Bansos Desa</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 260px;
            background: linear-gradient(180deg, #087f5b, #005743);
            color: white;
            padding: 22px 14px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 19px;
            margin-bottom: 3px;
            font-weight: 700;
        }

        .brand p {
            font-size: 13px;
            color: #d0e9e1;
        }

        .menu {
            margin-top: 22px;
        }

        .menu-title {
            font-size: 12px;
            font-weight: 700;
            color: #b4dcd1;
            margin: 22px 10px 10px;
            letter-spacing: .6px;
        }

        .menu a {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            color: rgba(255,255,255,.9);
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            color: rgba(255,255,255,.9);
            background: transparent;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.17);
            color: white;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            min-height: 100vh;
            width: calc(100% - 260px);
        }

        /* TOPBAR */
        .topbar {
            height: 78px;
            background: white;
            border-bottom: 1px solid #e6ebe9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 23px;
            font-weight: 700;
            color: #263d39;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #e5f6f0;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
        }

        .user-info strong {
            font-size: 14px;
            color: #263d39;
        }

        .user-info small {
            display: block;
            color: #87918d;
            margin-top: 3px;
            font-size: 12px;
        }

        /* PAGE */
        .page {
            padding: 30px;
            width: 100%;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #087f5b, #056b4d);
            color: white;
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .welcome p {
            font-size: 14px;
            color: #e2f5ed;
            line-height: 1.7;
        }

        /* STATISTICS */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border: 1px solid #e8eeeb;
            border-radius: 15px;
            padding: 25px;
            min-height: 180px;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
            transition: .2s;
        }

        .card:hover,
        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 16px rgba(0,0,0,.06);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            background: #e8f7f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 17px;
        }

        .card h3 {
            font-size: 15px;
            color: #71807b;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .card .number {
            font-size: 27px;
            font-weight: 700;
            color: #087f5b;
        }

        .card small {
            display: block;
            color: #87918d;
            font-size: 12px;
            margin-top: 6px;
        }

        /* MENU CEPAT */
        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 17px;
            color: #263d39;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .action-card {
            background: white;
            border: 1px solid #e8eeeb;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
            transition: .2s;
        }

        .action-icon {
            width: 48px;
            height: 48px;
            background: #e8f7f0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .action-card h3 {
            font-size: 17px;
            margin-bottom: 9px;
            color: #263d39;
        }

        .action-card p {
            color: #7b8783;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 19px;
        }

        .action {
            display: inline-block;
            padding: 11px 17px;
            background: #087f5b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .action:hover {
            background: #056b4d;
        }

        .action.secondary {
            background: #e8f7f0;
            color: #087f5b;
        }

        .action.secondary:hover {
            background: #d7f0e6;
        }

        /* INFORMASI */
        .info-card {
            background: white;
            border: 1px solid #e8eeeb;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        .info-card h3 {
            font-size: 16px;
            margin-bottom: 12px;
            color: #263d39;
        }

        .info-card p {
            color: #71807b;
            font-size: 13px;
            line-height: 1.8;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 220px;
            }

            .content {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .page {
                padding: 20px;
            }

            .cards,
            .actions {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 24px;
            }

            .welcome h2 {
                font-size: 21px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 190px;
                padding: 16px 10px;
            }

            .content {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .topbar {
                padding: 0 14px;
            }

            .topbar h1 {
                font-size: 16px;
            }

            .user-info strong {
                font-size: 12px;
            }

            .page {
                padding: 15px;
            }

            .brand h2 {
                font-size: 16px;
            }

            .menu a,
            .logout-btn {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

@php
    $namaUser = auth()->user()->name ?? 'Masyarakat';
    $jumlahPengajuan = $jumlahPengajuan ?? 0;
    $jumlahDiajukan = $jumlahDiajukan ?? 0;
    $jumlahDiterima = $jumlahDiterima ?? 0;
    $jumlahDitolak = $jumlahDitolak ?? 0;
@endphp

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">🌿</div>

        <div>
            <h2>Bansos Desa</h2>
            <p>Akun Masyarakat</p>
        </div>
    </div>

    <nav class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('masyarakat.dashboard') }}"
           class="{{ request()->routeIs('masyarakat.dashboard') ? 'active' : '' }}">
            🏠
            <span>Dashboard</span>
        </a>

        <a href="{{ route('masyarakat.pengajuan.index') }}"
           class="{{ request()->routeIs('masyarakat.pengajuan.*') ? 'active' : '' }}">
            📝
            <span>Pengajuan Bantuan</span>
        </a>

        <a href="{{ route('masyarakat.status-pengajuan') }}"
           class="{{ request()->routeIs('masyarakat.status-pengajuan') ? 'active' : '' }}">
            📋
            <span>Status Pengajuan</span>
        </a>

        <div class="menu-title">AKUN SAYA</div>

        <a href="{{ route('masyarakat.profile') }}"
           class="{{ request()->routeIs('masyarakat.profile') ? 'active' : '' }}">
            👤
            <span>Profil Saya</span>
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button type="submit" class="logout-btn">
                🚪
                <span>Keluar</span>
            </button>
        </form>

    </nav>
</aside>


<!-- CONTENT -->
<main class="content">

    <!-- TOPBAR -->
    <header class="topbar">

        <h1>Dashboard Masyarakat</h1>

        <div class="user-info">

            <div class="avatar">
                {{ strtoupper(substr($namaUser, 0, 1)) }}
            </div>

            <div>
                <strong>{{ $namaUser }}</strong>
                <small>Masyarakat</small>
            </div>

        </div>

    </header>


    <!-- PAGE -->
    <section class="page">

        <!-- WELCOME -->
        <div class="welcome">

            <h2>
                Selamat Datang, {{ $namaUser }}! 👋
            </h2>

            <p>
                Selamat datang di Sistem Informasi Pendataan Bantuan Sosial Desa.
                Ajukan bantuan dan pantau perkembangan pengajuan melalui dashboard ini.
            </p>

        </div>


        <!-- STATISTIK -->
        <div class="cards">

            <!-- JUMLAH PENGAJUAN -->
            <div class="card">

                <div class="card-icon">📝</div>

                <h3>Pengajuan Bantuan</h3>

                <div class="number">
                    {{ $jumlahPengajuan }}
                </div>

                <small>Total pengajuan bantuan Anda</small>

            </div>


            <!-- STATUS PENGAJUAN -->
            <div class="card">

                <div class="card-icon">📋</div>

                <h3>Status Pengajuan</h3>

                <div class="number">
                    {{ $jumlahDiajukan }}
                </div>

                <small>Pengajuan yang menunggu pemeriksaan</small>

            </div>


            <!-- STATUS AKUN -->
            <div class="card">

                <div class="card-icon">👤</div>

                <h3>Status Akun</h3>

                <div class="number">Aktif</div>

                <small>Akun masyarakat Anda</small>

            </div>

        </div>


        <!-- MENU CEPAT -->
        <h2 class="section-title">
            Menu Cepat
        </h2>

        <div class="actions">

            <!-- AJUKAN BANTUAN -->
            <div class="action-card">

                <div class="action-icon">📝</div>

                <h3>Ajukan Bantuan</h3>

                <p>
                    Ajukan permohonan bantuan sosial melalui sistem secara online.
                    Lengkapi data pengajuan agar dapat diperiksa oleh petugas.
                </p>

                <a href="{{ route('masyarakat.pengajuan.create') }}"
                   class="action">
                    Ajukan Sekarang →
                </a>

            </div>


            <!-- CEK STATUS -->
            <div class="action-card">

                <div class="action-icon">📋</div>

                <h3>Cek Status Pengajuan</h3>

                <p>
                    Lihat perkembangan dan status pengajuan bantuan yang sudah
                    dikirim melalui sistem informasi bantuan sosial desa.
                </p>

                <a href="{{ route('masyarakat.status-pengajuan') }}"
                   class="action secondary">
                    Lihat Status →
                </a>

            </div>

        </div>


        <!-- INFORMASI -->
        <div class="info-card">

            <h3>Informasi</h3>

            <p>
                Pastikan data profil Anda sudah benar dan sesuai dengan
                identitas yang dimiliki. Jika ingin mengajukan bantuan,
                silakan pilih menu <strong>Pengajuan Bantuan</strong>.
                Setelah pengajuan dikirim, Anda dapat memantau
                perkembangannya melalui menu <strong>Status Pengajuan</strong>.
                Apabila terdapat kesalahan data, silakan periksa kembali
                profil Anda atau hubungi petugas desa.
            </p>

        </div>

    </section>

</main>

</body>
</html>
