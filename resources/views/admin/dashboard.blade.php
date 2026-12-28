<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f6;
            color: #20333b;
        }

        .layout {
            min-height: 100vh;
            display: flex;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            width: 315px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;

            background: linear-gradient(
                180deg,
                #087f5b 0%,
                #056b4d 100%
            );

            color: white;
            padding: 20px 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;

            padding: 5px 10px 22px;

            border-bottom: 1px solid rgba(255,255,255,.16);
        }

        .brand-icon {
            width: 54px;
            height: 54px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            background: rgba(255,255,255,.14);

            font-size: 27px;
        }

        .brand-text h2 {
            margin: 0;
            font-size: 22px;
        }

        .brand-text p {
            margin: 5px 0 0;
            font-size: 14px;
            opacity: .82;
        }

        .menu-title {
            margin: 27px 15px 10px;

            font-size: 13px;
            font-weight: bold;
            letter-spacing: .8px;

            color: rgba(255,255,255,.62);
        }

        .menu a,
        .logout-button {
            width: 100%;

            display: flex;
            align-items: center;
            gap: 13px;

            padding: 13px 15px;
            margin-bottom: 4px;

            border: none;
            border-radius: 11px;

            background: transparent;
            color: white;

            text-decoration: none;
            font-size: 16px;

            cursor: pointer;
            text-align: left;
        }

        .menu a:hover,
        .menu a.active,
        .logout-button:hover {
            background: rgba(255,255,255,.14);
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .logout-form {
            margin: 0;
        }

        /* =========================
           MAIN
        ========================= */

        .main {
            width: calc(100% - 315px);
            margin-left: 315px;
            min-height: 100vh;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            height: 98px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 40px;

            background: white;

            border-bottom: 1px solid #e4e9e7;
        }

        .page-title h1 {
            margin: 0;

            font-size: 29px;
            color: #20333b;
        }

        .page-title p {
            margin: 5px 0 0;

            color: #82908d;
            font-size: 16px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 52px;
            height: 52px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #e7f5f0;
            color: #087f5b;

            font-size: 21px;
            font-weight: bold;
        }

        .user-info strong {
            display: block;

            font-size: 16px;
            color: #20333b;
        }

        .user-info span {
            display: block;

            margin-top: 4px;

            color: #899692;
            font-size: 14px;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 38px 40px 50px;
        }

        /* =========================
           WELCOME
        ========================= */

        .welcome {
            padding: 30px 33px;

            border-radius: 17px;

            background: linear-gradient(
                135deg,
                #087f5b,
                #07825d
            );

            color: white;

            margin-bottom: 32px;
        }

        .welcome h2 {
            margin: 0;

            font-size: 30px;
        }

        .welcome p {
            margin: 9px 0 0;

            font-size: 17px;
            opacity: .9;
        }

        /* =========================
           STAT CARDS
        ========================= */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 24px;

            margin-bottom: 32px;
        }

        .stat-card {
            min-height: 160px;

            padding: 24px 26px;

            background: white;

            border: 1px solid #e2e9e6;

            border-radius: 17px;

            box-shadow:
                0 2px 8px rgba(31, 55, 47, .03);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 14px;
        }

        .stat-title {
            color: #71817d;
            font-size: 16px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;

            background: #e7f5f0;

            font-size: 22px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;

            color: #20333b;
        }

        /* =========================
           QUICK ACCESS
        ========================= */

        .quick-section {
            background: white;

            border: 1px solid #e2e9e6;

            border-radius: 17px;

            padding: 28px;

            margin-bottom: 30px;
        }

        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h2 {
            margin: 0;

            font-size: 23px;
        }

        .section-heading p {
            margin: 6px 0 0;

            color: #82908d;
            font-size: 15px;
        }

        .quick-grid {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 18px;
        }

        .quick-card {
            display: block;

            padding: 22px;

            border: 1px solid #e0e8e5;

            border-radius: 14px;

            color: #20333b;
            text-decoration: none;

            transition: .2s;
        }

        .quick-card:hover {
            border-color: #087f5b;
            transform: translateY(-2px);
            box-shadow:
                0 5px 15px rgba(8,127,91,.08);
        }

        .quick-icon {
            font-size: 26px;
            margin-bottom: 14px;
        }

        .quick-card h3 {
            margin: 0 0 6px;

            font-size: 17px;
        }

        .quick-card p {
            margin: 0;

            color: #82908d;
            font-size: 14px;
        }

        /* =========================
           INFO
        ========================= */

        .info-section {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 24px;
        }

        .info-card {
            background: white;

            border: 1px solid #e2e9e6;

            border-radius: 17px;

            padding: 26px;
        }

        .info-card h3 {
            margin: 0 0 18px;

            font-size: 20px;
        }

        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 14px 0;

            border-bottom: 1px solid #edf1ef;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #6f7e7a;
        }

        .info-value {
            font-weight: bold;
            color: #20333b;
        }

        .badge {
            display: inline-block;

            padding: 6px 11px;

            border-radius: 20px;

            background: #e7f5f0;
            color: #087f5b;

            font-size: 13px;
            font-weight: bold;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1200px) {

            .stats {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .quick-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 900px) {

            .sidebar {
                width: 245px;
            }

            .main {
                width: calc(100% - 245px);
                margin-left: 245px;
            }

            .topbar {
                padding: 0 25px;
            }

            .content {
                padding: 28px 25px;
            }

            .info-section {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .layout {
                display: block;
            }

            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }

            .main {
                width: 100%;
                margin-left: 0;
            }

            .topbar {
                height: auto;
                padding: 20px;
                gap: 20px;
            }

            .content {
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 24px;
            }

        }
    </style>
</head>

<body>

<div class="layout">

    {{-- =========================
         SIDEBAR
    ========================== --}}

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                🌿
            </div>

            <div class="brand-text">
                <h2>Bansos Desa</h2>
                <p>Panel Administrator</p>
            </div>

        </div>


        <nav class="menu">

            <div class="menu-title">
                MENU UTAMA
            </div>


            <a href="{{ route('admin.dashboard') }}" class="active">

                <span class="menu-icon">⌂</span>

                <span>Dashboard</span>

            </a>


            <div class="menu-title">
                DATA MASTER
            </div>


            <a href="{{ route('penduduk.index') }}">

                <span class="menu-icon">👥</span>

                <span>Data Penduduk</span>

            </a>


            <a href="{{ route('jenis-bantuan.index') }}">

                <span class="menu-icon">🎁</span>

                <span>Jenis Bantuan</span>

            </a>


            <a href="{{ route('kriteria.index') }}">

                <span class="menu-icon">✓</span>

                <span>Kriteria</span>

            </a>


            <div class="menu-title">
                DATA BANTUAN
            </div>


            <a href="{{ route('penerima-bantuan.index') }}">

                <span class="menu-icon">📋</span>

                <span>Penerima Bantuan</span>

            </a>


            <a href="{{ route('pengajuan.index') }}">

                <span class="menu-icon">📝</span>

                <span>Pengajuan Bantuan</span>

            </a>


            <div class="menu-title">
                AKUN
            </div>


            <a href="{{ route('akun-masyarakat.index') }}">

                <span class="menu-icon">👤</span>

                <span>Akun Masyarakat</span>

            </a>


            <a href="{{ route('akun-petugas.index') }}">

                <span class="menu-icon">🧑‍💼</span>

                <span>Akun Petugas</span>

            </a>


            <div class="menu-title">
                LAPORAN
            </div>


            <a href="{{ route('laporan.index') }}">

                <span class="menu-icon">📊</span>

                <span>Laporan</span>

            </a>


            <div class="menu-title">
                AKUN SAYA
            </div>


            <form
                action="{{ route('logout') }}"
                method="POST"
                class="logout-form"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >

                    <span class="menu-icon">🚪</span>

                    <span>Keluar</span>

                </button>

            </form>

        </nav>

    </aside>


    {{-- =========================
         MAIN CONTENT
    ========================== --}}

    <main class="main">


        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="page-title">

                <h1>Dashboard</h1>

                <p>
                    Ringkasan sistem bantuan sosial desa
                </p>

            </div>


            <div class="user-profile">

                <div class="avatar">

                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}

                </div>


                <div class="user-info">

                    <strong>
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}

        <section class="content">


            {{-- WELCOME --}}

            <div class="welcome">

                <h2>
                    Selamat Datang,
                    {{ auth()->user()->name ?? 'Administrator' }}
                    👋
                </h2>

                <p>
                    Kelola data bantuan sosial desa melalui panel administrator.
                </p>

            </div>


            {{-- STATISTIK --}}

            <div class="stats">


                {{-- PENDUDUK --}}

                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-title">
                            Total Penduduk
                        </div>

                        <div class="stat-icon">
                            👥
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahPenduduk }}
                    </div>

                </div>


                {{-- JENIS BANTUAN --}}

                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-title">
                            Jenis Bantuan
                        </div>

                        <div class="stat-icon">
                            🎁
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahJenisBantuan }}
                    </div>

                </div>


                {{-- PENERIMA --}}

                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-title">
                            Penerima Bantuan
                        </div>

                        <div class="stat-icon">
                            ✓
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahPenerima }}
                    </div>

                </div>


                {{-- PENGAJUAN --}}

                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-title">
                            Pengajuan
                        </div>

                        <div class="stat-icon">
                            📝
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahPengajuan }}
                    </div>

                </div>

            </div>


            {{-- AKSES CEPAT --}}

            <div class="quick-section">

                <div class="section-heading">

                    <h2>
                        Akses Cepat
                    </h2>

                    <p>
                        Kelola data utama sistem Bansos Desa
                    </p>

                </div>


                <div class="quick-grid">


                    <a
                        href="{{ route('penduduk.index') }}"
                        class="quick-card"
                    >

                        <div class="quick-icon">
                            👥
                        </div>

                        <h3>
                            Data Penduduk
                        </h3>

                        <p>
                            Kelola data penduduk desa
                        </p>

                    </a>


                    <a
                        href="{{ route('jenis-bantuan.index') }}"
                        class="quick-card"
                    >

                        <div class="quick-icon">
                            🎁
                        </div>

                        <h3>
                            Jenis Bantuan
                        </h3>

                        <p>
                            Kelola jenis bantuan sosial
                        </p>

                    </a>


                    <a
                        href="{{ route('kriteria.index') }}"
                        class="quick-card"
                    >

                        <div class="quick-icon">
                            ✓
                        </div>

                        <h3>
                            Kriteria
                        </h3>

                        <p>
                            Kelola kriteria bantuan
                        </p>

                    </a>


                    <a
                        href="{{ route('penerima-bantuan.index') }}"
                        class="quick-card"
                    >

                        <div class="quick-icon">
                            📋
                        </div>

                        <h3>
                            Penerima Bantuan
                        </h3>

                        <p>
                            Kelola data penerima bantuan
                        </p>

                    </a>


                    <a
                        href="{{ route('pengajuan.index') }}"
                        class="quick-card"
                    >

                        <div class="quick-icon">
                            📝
                        </div>

                        <h3>
                            Pengajuan Bantuan
                        </h3>

                        <p>
                            Kelola pengajuan bantuan
                        </p>

                    </a>


                    <a
                        href="{{ route('laporan.index') }}"
                        class="quick-card"
                    >

                        <div class="quick-icon">
                            📊
                        </div>

                        <h3>
                            Laporan
                        </h3>

                        <p>
                            Lihat laporan bantuan sosial
                        </p>

                    </a>

                </div>

            </div>


            {{-- INFORMASI SISTEM --}}

            <div class="info-section">


                <div class="info-card">

                    <h3>
                        Ringkasan Data
                    </h3>


                    <div class="info-row">

                        <span class="info-label">
                            Total Penduduk
                        </span>

                        <span class="info-value">
                            {{ $jumlahPenduduk }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Jenis Bantuan
                        </span>

                        <span class="info-value">
                            {{ $jumlahJenisBantuan }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Penerima Bantuan
                        </span>

                        <span class="info-value">
                            {{ $jumlahPenerima }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Total Pengajuan
                        </span>

                        <span class="info-value">
                            {{ $jumlahPengajuan }}
                        </span>

                    </div>

                </div>


                <div class="info-card">

                    <h3>
                        Status Sistem
                    </h3>


                    <div class="info-row">

                        <span class="info-label">
                            Sistem
                        </span>

                        <span class="badge">
                            Aktif
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Data Penduduk
                        </span>

                        <span class="info-value">
                            {{ $jumlahPenduduk }} Data
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Data Bantuan
                        </span>

                        <span class="info-value">
                            {{ $jumlahJenisBantuan }} Jenis
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Pengajuan Masuk
                        </span>

                        <span class="info-value">
                            {{ $jumlahPengajuan }} Pengajuan
                        </span>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>