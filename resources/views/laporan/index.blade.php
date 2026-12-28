<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan - Bansos Desa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7f6;
            color: #333;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 245px;
            background: linear-gradient(180deg, #087f5b, #056b4d);
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 18px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 17px;
            margin-bottom: 3px;
        }

        .brand p {
            font-size: 11px;
            opacity: .75;
        }

        .menu {
            padding: 18px 12px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            opacity: .6;
            margin: 15px 10px 8px;
        }

        .menu a,
        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .logout-button:hover {
            background: rgba(255,255,255,.12);
        }

        .menu a.active {
            background: rgba(255,255,255,.18);
            font-weight: bold;
        }

        .logout-button {
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        /* CONTENT */

        .content {
            margin-left: 245px;
            width: calc(100% - 245px);
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e7ecea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 21px;
            color: #184d3e;
        }

        .topbar p {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            background: #087f5b;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-text strong {
            display: block;
            font-size: 13px;
        }

        .admin-text span {
            font-size: 11px;
            color: #888;
        }

        /* MAIN */

        .main {
            padding: 28px 30px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #888;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #087f5b;
            text-decoration: none;
        }

        /* CARDS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e7ecea;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .stat-title {
            font-size: 12px;
            color: #888;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: bold;
            color: #087f5b;
        }

        .stat-icon {
            float: right;
            font-size: 24px;
            opacity: .7;
        }

        /* STATUS */

        .status-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .status-card {
            background: white;
            border: 1px solid #e7ecea;
            border-radius: 9px;
            padding: 15px;
        }

        .status-card h3 {
            font-size: 12px;
            color: #777;
            margin-bottom: 7px;
        }

        .status-card strong {
            font-size: 22px;
            color: #184d3e;
        }

        /* CARD */

        .card {
            background: white;
            border: 1px solid #e7ecea;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            padding: 20px 22px;
            border-bottom: 1px solid #edf0ef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            font-size: 17px;
            color: #184d3e;
        }

        .card-header p {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

        .header-actions {
            display: flex;
            gap: 8px;
        }

        .btn-print {
            border: none;
            background: #087f5b;
            color: white;
            padding: 9px 14px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-print:hover {
            background: #056b4d;
        }

        /* TABLE */

        .table-wrapper {
            padding: 20px 22px 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f7f9f8;
            color: #68716e;
            font-size: 11px;
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #e5eae8;
            text-transform: uppercase;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid #edf0ef;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #fafcfb;
        }

        .name {
            font-weight: bold;
            color: #184d3e;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
        }

        .diajukan {
            background: #fff4d6;
            color: #a97800;
        }

        .diproses {
            background: #e7f0ff;
            color: #3568a8;
        }

        .diterima {
            background: #e5f7ef;
            color: #087f5b;
        }

        .ditolak {
            background: #ffeaea;
            color: #c23b3b;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #888;
            font-size: 13px;
        }

        /* PRINT */

        @media print {

            .sidebar,
            .topbar,
            .breadcrumb,
            .header-actions,
            .btn-print {
                display: none !important;
            }

            .content {
                margin-left: 0;
                width: 100%;
            }

            .main {
                padding: 0;
            }

            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            body {
                background: white;
            }
        }

        @media (max-width: 1000px) {

            .stats,
            .status-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {

            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
                width: calc(100% - 210px);
            }

            .topbar {
                padding: 0 18px;
            }

            .main {
                padding: 20px;
            }

            .stats,
            .status-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                🌿
            </div>

            <div>
                <h2>Bansos Desa</h2>
                <p>Panel Administrator</p>
            </div>

        </div>


        <nav class="menu">

            <div class="menu-title">
                MENU UTAMA
            </div>

            <a href="{{ route('admin.dashboard') }}">
                🏠 Dashboard
            </a>


            <div class="menu-title">
                DATA MASTER
            </div>

            <a href="{{ route('penduduk.index') }}">
                👥 Data Penduduk
            </a>

            <a href="{{ route('jenis-bantuan.index') }}">
                🎁 Jenis Bantuan
            </a>

            <a href="{{ route('kriteria.index') }}">
                📋 Kriteria
            </a>


            <div class="menu-title">
                DATA BANTUAN
            </div>

            <a href="{{ route('penerima-bantuan.index') }}">
                👨‍👩‍👧 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}">
                📝 Pengajuan Bantuan
            </a>


            <div class="menu-title">
                AKUN
            </div>

            <a href="{{ route('akun-masyarakat.index') }}">
                👨‍👩‍👧 Akun Masyarakat
            </a>

            <a href="{{ route('akun-petugas.index') }}">
                👨‍💼 Akun Petugas
            </a>


            <div class="menu-title">
                LAPORAN
            </div>

            <a href="{{ route('laporan.index') }}" class="active">
                📊 Laporan
            </a>


            <div class="menu-title">
                AKUN SAYA
            </div>

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit" class="logout-button">
                    🚪 Keluar
                </button>

            </form>

        </nav>

    </aside>


    <!-- CONTENT -->

    <div class="content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <h1>
                    Laporan
                </h1>

                <p>
                    Ringkasan data dan aktivitas bantuan sosial desa
                </p>

            </div>


            <div class="admin-info">

                <div class="admin-avatar">
                    👤
                </div>

                <div class="admin-text">

                    <strong>
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </header>


        <!-- MAIN -->

        <main class="main">

            <div class="breadcrumb">

                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>

                &nbsp;/&nbsp;

                Laporan

            </div>


            <!-- STATISTIK -->

            <div class="stats">

                <div class="stat-card">

                    <span class="stat-icon">
                        👥
                    </span>

                    <div class="stat-title">
                        TOTAL PENDUDUK
                    </div>

                    <div class="stat-number">
                        {{ $jumlahPenduduk }}
                    </div>

                </div>


                <div class="stat-card">

                    <span class="stat-icon">
                        🎁
                    </span>

                    <div class="stat-title">
                        JENIS BANTUAN
                    </div>

                    <div class="stat-number">
                        {{ $jumlahJenisBantuan }}
                    </div>

                </div>


                <div class="stat-card">

                    <span class="stat-icon">
                        👨‍👩‍👧
                    </span>

                    <div class="stat-title">
                        PENERIMA BANTUAN
                    </div>

                    <div class="stat-number">
                        {{ $jumlahPenerima }}
                    </div>

                </div>


                <div class="stat-card">

                    <span class="stat-icon">
                        📝
                    </span>

                    <div class="stat-title">
                        TOTAL PENGAJUAN
                    </div>

                    <div class="stat-number">
                        {{ $jumlahPengajuan }}
                    </div>

                </div>

            </div>


            <!-- STATUS PENGAJUAN -->

            <div class="status-grid">

                <div class="status-card">

                    <h3>
                        Pengajuan Diajukan
                    </h3>

                    <strong>
                        {{ $pengajuanDiajukan }}
                    </strong>

                </div>


                <div class="status-card">

                    <h3>
                        Pengajuan Diproses
                    </h3>

                    <strong>
                        {{ $pengajuanDiproses }}
                    </strong>

                </div>


                <div class="status-card">

                    <h3>
                        Pengajuan Diterima
                    </h3>

                    <strong>
                        {{ $pengajuanDiterima }}
                    </strong>

                </div>


                <div class="status-card">

                    <h3>
                        Pengajuan Ditolak
                    </h3>

                    <strong>
                        {{ $pengajuanDitolak }}
                    </strong>

                </div>

            </div>


            <!-- LAPORAN PENGAJUAN -->

            <div class="card">

                <div class="card-header">

                    <div>

                        <h2>
                            Laporan Pengajuan Bantuan
                        </h2>

                        <p>
                            Daftar seluruh pengajuan bantuan yang tercatat.
                        </p>

                    </div>


                    <div class="header-actions">

                        <a href="{{ route('laporan.export') }}" class="btn-print">
                            📊 Export Excel
                        </a>

                        <button
                            type="button"
                            class="btn-print"
                            onclick="window.print()"
                        >
                            🖨 Cetak Laporan
                        </button>

                    </div>

                </div>


                @if($pengajuans->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        No
                                    </th>

                                    <th>
                                        Nama Penduduk
                                    </th>

                                    <th>
                                        Jenis Bantuan
                                    </th>

                                    <th>
                                        Tanggal Pengajuan
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Keterangan
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach($pengajuans as $pengajuan)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>


                                        <td class="name">

                                            {{ $pengajuan->penduduk->nama ?? '-' }}

                                        </td>


                                        <td>

                                            {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}

                                        </td>


                                        <td>

                                            {{ $pengajuan->tanggal_pengajuan
                                                ? $pengajuan->tanggal_pengajuan->format('d-m-Y')
                                                : '-'
                                            }}

                                        </td>


                                        <td>

                                            @if($pengajuan->status === 'Diajukan')

                                                <span class="badge diajukan">
                                                    Diajukan
                                                </span>

                                            @elseif($pengajuan->status === 'Diproses')

                                                <span class="badge diproses">
                                                    Diproses
                                                </span>

                                            @elseif($pengajuan->status === 'Diterima')

                                                <span class="badge diterima">
                                                    Diterima
                                                </span>

                                            @else

                                                <span class="badge ditolak">
                                                    Ditolak
                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            {{ $pengajuan->keterangan ?? '-' }}

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty">

                        📊

                        <br><br>

                        Belum ada data pengajuan bantuan.

                    </div>

                @endif

            </div>


            <!-- RINGKASAN -->

            <div class="card">

                <div class="card-header">

                    <div>

                        <h2>
                            Ringkasan Laporan
                        </h2>

                        <p>
                            Informasi singkat mengenai data sistem.
                        </p>

                    </div>

                </div>


                <div class="table-wrapper">

                    <table>

                        <tbody>

                            <tr>

                                <td>
                                    Total Penduduk
                                </td>

                                <td>
                                    <strong>
                                        {{ $jumlahPenduduk }}
                                    </strong>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    Total Jenis Bantuan
                                </td>

                                <td>
                                    <strong>
                                        {{ $jumlahJenisBantuan }}
                                    </strong>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    Total Penerima Bantuan
                                </td>

                                <td>
                                    <strong>
                                        {{ $jumlahPenerima }}
                                    </strong>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    Total Pengajuan
                                </td>

                                <td>
                                    <strong>
                                        {{ $jumlahPengajuan }}
                                    </strong>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    Pengajuan Diterima
                                </td>

                                <td>
                                    <strong>
                                        {{ $pengajuanDiterima }}
                                    </strong>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    Pengajuan Ditolak
                                </td>

                                <td>
                                    <strong>
                                        {{ $pengajuanDitolak }}
                                    </strong>
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

</div>

</body>

</html>