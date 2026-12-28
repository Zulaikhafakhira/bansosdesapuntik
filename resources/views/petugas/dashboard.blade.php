<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Dashboard Petugas - Bansos Desa
    </title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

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

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;

            background:
                linear-gradient(
                    180deg,
                    #006b57,
                    #004b3e
                );

            color: white;

            padding: 22px 16px;

            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 0 10px 25px;

            border-bottom:
                1px solid
                rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;

            border-radius: 12px;

            background:
                rgba(255,255,255,.15);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
        }

        .brand h2 {
            font-size: 17px;
        }

        .brand p {
            margin-top: 3px;

            font-size: 11px;

            opacity: .7;
        }

        .menu-title {
            font-size: 10px;

            font-weight: 700;

            letter-spacing: 1px;

            opacity: .55;

            margin:
                25px 10px 10px;
        }

        .menu a {
            display: flex;
            align-items: center;

            gap: 11px;

            padding: 11px 13px;

            margin-bottom: 5px;

            color:
                rgba(255,255,255,.82);

            text-decoration: none;

            border-radius: 9px;

            font-size: 13px;

            transition: .2s;
        }

        .menu a:hover {
            background:
                rgba(255,255,255,.10);

            color: white;
        }

        .menu a.active {
            background:
                rgba(255,255,255,.16);

            color: white;

            font-weight: 600;
        }

        .logout-form {
            margin-top: 25px;
        }

        .logout-btn {
            width: 100%;

            border: none;

            background:
                rgba(255,255,255,.08);

            color: white;

            padding: 11px 13px;

            border-radius: 9px;

            cursor: pointer;

            text-align: left;

            font-family: inherit;

            font-size: 13px;
        }

        .logout-btn:hover {
            background:
                rgba(255,255,255,.15);
        }


        /* =========================
           MAIN
        ========================= */

        .main {
            margin-left: 250px;

            min-height: 100vh;
        }


        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            height: 70px;

            background: white;

            border-bottom:
                1px solid #e7ecea;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding:
                0 30px;
        }

        .topbar h1 {
            font-size: 20px;

            color: #173c35;
        }

        .topbar p {
            margin-top: 4px;

            color: #84918d;

            font-size: 12px;
        }

        .user-info {
            display: flex;

            align-items: center;

            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;

            background: #e3f4ef;

            color: #087f5b;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: 700;
        }

        .user-text strong {
            display: block;

            font-size: 13px;
        }

        .user-text span {
            font-size: 11px;

            color: #8a9692;
        }


        /* =========================
           CONTENT
        ========================= */

        .content {
            padding:
                28px 30px;
        }


        /* =========================
           WELCOME
        ========================= */

        .welcome {
            background:
                linear-gradient(
                    135deg,
                    #087f5b,
                    #056b4d
                );

            color: white;

            padding: 25px;

            border-radius: 14px;

            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;

            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 13px;

            opacity: .86;
        }


        /* =========================
           STATISTICS
        ========================= */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 17px;

            margin-bottom: 28px;
        }

        .stat-card {
            background: white;

            border:
                1px solid #e7ecea;

            border-radius: 13px;

            padding: 19px;

            box-shadow:
                0 3px 12px
                rgba(0,0,0,.03);
        }

        .stat-top {
            display: flex;

            justify-content: space-between;

            align-items: center;
        }

        .stat-icon {
            width: 40px;
            height: 40px;

            border-radius: 10px;

            background: #e5f5ef;

            color: #087f5b;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 18px;
        }

        .stat-title {
            color: #7d8985;

            font-size: 12px;
        }

        .stat-number {
            font-size: 25px;

            font-weight: 700;

            margin-top: 11px;

            color: #183d35;
        }


        /* =========================
           SECTION
        ========================= */

        .section-title {
            margin-bottom: 14px;
        }

        .section-title h3 {
            font-size: 17px;

            color: #183d35;
        }

        .section-title p {
            font-size: 12px;

            color: #87928f;

            margin-top: 4px;
        }


        /* =========================
           QUICK MENU
        ========================= */

        .quick-menu {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 17px;
        }

        .quick-card {
            background: white;

            border:
                1px solid #e7ecea;

            border-radius: 13px;

            padding: 20px;

            text-decoration: none;

            color: inherit;

            transition: .2s;
        }

        .quick-card:hover {
            transform:
                translateY(-2px);

            border-color:
                #b9ded4;

            box-shadow:
                0 7px 20px
                rgba(0,0,0,.06);
        }

        .quick-icon {
            width: 43px;
            height: 43px;

            border-radius: 11px;

            background: #e5f5ef;

            color: #087f5b;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

            margin-bottom: 13px;
        }

        .quick-card h4 {
            font-size: 14px;

            margin-bottom: 6px;

            color: #183d35;
        }

        .quick-card p {
            color: #84918d;

            font-size: 11px;

            line-height: 1.5;
        }

        .arrow {
            display: inline-block;

            margin-top: 12px;

            color: #087f5b;

            font-size: 12px;

            font-weight: 600;
        }


        /* =========================
           REPORT CARD
        ========================= */

        .report-card {
            background:
                linear-gradient(
                    135deg,
                    #ffffff,
                    #f0faf7
                );

            border-color:
                #b8ddd3;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1200px) {

            .stats {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .quick-menu {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 750px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .topbar {
                padding:
                    0 18px;
            }

            .content {
                padding:
                    20px 18px;
            }

        }


        @media (max-width: 550px) {

            .sidebar {
                position: relative;

                width: 100%;

                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .stats,
            .quick-menu {
                grid-template-columns: 1fr;
            }

            .topbar {
                height: auto;

                padding: 15px;

                flex-direction: column;

                align-items: flex-start;

                gap: 10px;
            }

            .user-info {
                display: none;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar">


    <div class="brand">

        <div class="brand-icon">
            🌿
        </div>

        <div>

            <h2>
                Bansos Desa
            </h2>

            <p>
                Panel Petugas
            </p>

        </div>

    </div>


    <nav class="menu">


        <!-- MENU UTAMA -->

        <div class="menu-title">
            MENU UTAMA
        </div>


        <a
            href="{{ route('petugas.dashboard') }}"
            class="active"
        >

            🏠

            <span>
                Dashboard
            </span>

        </a>


        <!-- DATA BANTUAN -->

        <div class="menu-title">
            DATA BANTUAN
        </div>


        <a
            href="{{ route('petugas.penerima-bantuan.index') }}"
        >

            👥

            <span>
                Penerima Bantuan
            </span>

        </a>


        <a
            href="{{ route('petugas.pengajuan.index') }}"
        >

            📝

            <span>
                Pengajuan Bantuan
            </span>

        </a>


        <a
            href="{{ route('petugas.verifikasi-kriteria.index') }}"
        >

            ✅

            <span>
                Verifikasi Kriteria
            </span>

        </a>


        <!-- LAPORAN -->

        <div class="menu-title">
            LAPORAN
        </div>


        <a
            href="{{ route('petugas.laporan.index') }}"
        >

            📊

            <span>
                Laporan
            </span>

        </a>


        <!-- AKUN -->

        <div class="menu-title">
            AKUN
        </div>


        <form
            action="{{ route('logout') }}"
            method="POST"
            class="logout-form"
        >

            @csrf

            <button
                type="submit"
                class="logout-btn"
            >

                🚪

                Keluar

            </button>

        </form>


    </nav>

</aside>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">


        <div>

            <h1>
                Dashboard Petugas
            </h1>

            <p>
                Sistem Informasi Pendataan Bantuan Sosial Desa
            </p>

        </div>


        <div class="user-info">


            <div class="avatar">

                {{ strtoupper(
                    substr(
                        auth()->user()->name ?? 'P',
                        0,
                        1
                    )
                ) }}

            </div>


            <div class="user-text">

                <strong>

                    {{ auth()->user()->name ?? 'Petugas' }}

                </strong>

                <span>
                    Petugas
                </span>

            </div>


        </div>


    </header>



    <!-- CONTENT -->

    <section class="content">


        <!-- WELCOME -->

        <div class="welcome">


            <h2>

                Selamat Datang,
                {{ auth()->user()->name ?? 'Petugas' }}
                👋

            </h2>


            <p>

                Kelola penerima bantuan, pengajuan,
                verifikasi kriteria, dan laporan bantuan
                sosial desa melalui dashboard ini.

            </p>


        </div>



        <!-- STATISTICS -->

        <div class="stats">


            <!-- PENDUDUK -->

            <div class="stat-card">


                <div class="stat-top">


                    <div>

                        <div class="stat-title">
                            Total Penduduk
                        </div>

                        <div class="stat-number">

                            {{ $jumlahPenduduk ?? 0 }}

                        </div>

                    </div>


                    <div class="stat-icon">
                        👥
                    </div>


                </div>


            </div>



            <!-- PENERIMA -->

            <div class="stat-card">


                <div class="stat-top">


                    <div>

                        <div class="stat-title">
                            Penerima Bantuan
                        </div>

                        <div class="stat-number">

                            {{ $jumlahPenerima ?? 0 }}

                        </div>

                    </div>


                    <div class="stat-icon">
                        🎁
                    </div>


                </div>


            </div>



            <!-- PENGAJUAN -->

            <div class="stat-card">


                <div class="stat-top">


                    <div>

                        <div class="stat-title">
                            Total Pengajuan
                        </div>

                        <div class="stat-number">

                            {{ $jumlahPengajuan ?? 0 }}

                        </div>

                    </div>


                    <div class="stat-icon">
                        📝
                    </div>


                </div>


            </div>



            <!-- MENUNGGU -->

            <div class="stat-card">


                <div class="stat-top">


                    <div>

                        <div class="stat-title">
                            Pengajuan Menunggu
                        </div>

                        <div class="stat-number">

                            {{ $pengajuanMenunggu ?? 0 }}

                        </div>

                    </div>


                    <div class="stat-icon">
                        ⏳
                    </div>


                </div>


            </div>


        </div>



        <!-- QUICK MENU -->

        <div class="section-title">


            <h3>
                Menu Petugas
            </h3>


            <p>
                Pilih menu untuk menjalankan tugas pengelolaan bantuan sosial.
            </p>


        </div>



        <div class="quick-menu">


            <!-- PENERIMA -->

            <a
                href="{{ route('petugas.penerima-bantuan.index') }}"
                class="quick-card"
            >


                <div class="quick-icon">
                    👥
                </div>


                <h4>
                    Penerima Bantuan
                </h4>


                <p>

                    Kelola data masyarakat
                    yang menerima bantuan sosial.

                </p>


                <span class="arrow">
                    Kelola Data →
                </span>


            </a>



            <!-- PENGAJUAN -->

            <a
                href="{{ route('petugas.pengajuan.index') }}"
                class="quick-card"
            >


                <div class="quick-icon">
                    📝
                </div>


                <h4>
                    Pengajuan Bantuan
                </h4>


                <p>

                    Periksa dan kelola
                    pengajuan bantuan masyarakat.

                </p>


                <span class="arrow">
                    Lihat Pengajuan →
                </span>


            </a>



            <!-- VERIFIKASI -->

            <a
                href="{{ route('petugas.verifikasi-kriteria.index') }}"
                class="quick-card"
            >


                <div class="quick-icon">
                    ✅
                </div>


                <h4>
                    Verifikasi Kriteria
                </h4>


                <p>

                    Periksa kesesuaian calon penerima
                    berdasarkan kriteria bantuan.

                </p>


                <span class="arrow">
                    Mulai Verifikasi →
                </span>


            </a>



            <!-- LAPORAN -->

            <a
                href="{{ route('petugas.laporan.index') }}"
                class="quick-card report-card"
            >


                <div class="quick-icon">
                    📊
                </div>


                <h4>
                    Laporan
                </h4>


                <p>

                    Lihat laporan pengajuan
                    dan export data laporan.

                </p>


                <span class="arrow">
                    Buka Laporan →
                </span>


            </a>


        </div>


    </section>


</main>


</body>

</html>