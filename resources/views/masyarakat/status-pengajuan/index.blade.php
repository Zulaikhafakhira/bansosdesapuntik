<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status Pengajuan - Bansos Desa</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f6;
            color: #263238;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 245px;
            background: #087f5b;
            color: white;
            padding: 24px 18px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 17px;
        }

        .brand p {
            font-size: 11px;
            opacity: .8;
            margin-top: 3px;
        }

        .menu {
            margin-top: 25px;
        }

        .menu-title {
            font-size: 10px;
            opacity: .65;
            margin: 20px 10px 8px;
            letter-spacing: .8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            color: rgba(255,255,255,.85);
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 13px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.14);
            color: white;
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
            color: #263238;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #dff5ec;
            color: #087f5b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info strong {
            display: block;
            font-size: 13px;
        }

        .user-info span {
            font-size: 11px;
            color: #78909c;
        }

        /* MAIN */

        .main {
            padding: 30px;
        }

        .breadcrumb {
            color: #78909c;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .breadcrumb span {
            color: #087f5b;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .heading h2 {
            font-size: 24px;
            color: #263238;
        }

        .heading p {
            color: #78909c;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            text-decoration: none;
            background: #087f5b;
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn:hover {
            background: #056b4d;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
        }

        /* CARD */

        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e6ece9;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #edf1ef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 16px;
        }

        .total {
            background: #e7f6f0;
            color: #087f5b;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8faf9;
            color: #607d8b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 14px 18px;
            text-align: left;
        }

        td {
            padding: 15px 18px;
            border-top: 1px solid #edf1ef;
            font-size: 13px;
        }

        tr:hover td {
            background: #fafcfb;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .diajukan {
            background: #fff3cd;
            color: #856404;
        }

        .diproses {
            background: #cfe2ff;
            color: #084298;
        }

        .diterima {
            background: #d1e7dd;
            color: #0f5132;
        }

        .ditolak {
            background: #f8d7da;
            color: #842029;
        }

        .btn-detail {
            text-decoration: none;
            color: #087f5b;
            font-weight: 600;
            font-size: 12px;
        }

        .btn-detail:hover {
            text-decoration: underline;
        }

        /* EMPTY */

        .empty {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .empty p {
            color: #78909c;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {

            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
                width: calc(100% - 210px);
            }

            .main {
                padding: 20px;
            }

            .heading {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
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
                <p>Panel Masyarakat</p>
            </div>

        </div>


        <nav class="menu">

            <div class="menu-title">
                MENU UTAMA
            </div>

            <a href="{{ route('masyarakat.dashboard') }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('masyarakat.pengajuan.create') }}">
                📝 Ajukan Bantuan
            </a>

            <a href="{{ route('masyarakat.status-pengajuan') }}"
               class="active">
                📋 Status Pengajuan
            </a>


            <div class="menu-title">
                AKUN
            </div>

            <a href="#">
                👤 Profil Saya
            </a>

            <form action="{{ route('logout') }}"
                  method="POST"
                  style="margin:0;">

                @csrf

                <button type="submit"
                        style="
                            width:100%;
                            border:none;
                            background:transparent;
                            color:rgba(255,255,255,.85);
                            text-align:left;
                            padding:11px 12px;
                            border-radius:8px;
                            cursor:pointer;
                            font-size:13px;
                        ">
                    🚪 Keluar
                </button>

            </form>

        </nav>

    </aside>


    <!-- CONTENT -->

    <main class="content">

        <!-- TOPBAR -->

        <header class="topbar">

            <h1>Status Pengajuan</h1>

            <div class="user">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-info">

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <span>
                        Masyarakat
                    </span>

                </div>

            </div>

        </header>


        <!-- MAIN -->

        <section class="main">

            <div class="breadcrumb">
                Dashboard /
                <span>Status Pengajuan</span>
            </div>


            <div class="heading">

                <div>
                    <h2>Status Pengajuan Bantuan</h2>

                    <p>
                        Pantau perkembangan pengajuan bantuan sosial Anda.
                    </p>
                </div>

                <a href="{{ route('masyarakat.pengajuan.create') }}"
                   class="btn">
                    + Ajukan Bantuan
                </a>

            </div>


            <!-- SUCCESS -->

            @if(session('success'))

                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>

            @endif


            <!-- ERROR -->

            @if(session('error'))

                <div class="alert alert-error">
                    ⚠ {{ session('error') }}
                </div>

            @endif


            @if(!$penduduk)

                <div class="alert alert-error">
                    Data penduduk untuk akun Anda belum ditemukan.
                    Silakan hubungi admin desa.
                </div>

            @else

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Riwayat Pengajuan Saya
                        </h3>

                        <span class="total">
                            {{ $pengajuans->count() }} Pengajuan
                        </span>

                    </div>


                    @if($pengajuans->count() > 0)

                        <div class="table-wrapper">

                            <table>

                                <thead>

                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Bantuan</th>
                                        <th>Tanggal Pengajuan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                @foreach($pengajuans as $pengajuan)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $pengajuan->tanggal_pengajuan
                                                ? $pengajuan->tanggal_pengajuan->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td>

                                            @if($pengajuan->status === 'Diajukan')

                                                <span class="status diajukan">
                                                    Diajukan
                                                </span>

                                            @elseif($pengajuan->status === 'Diproses')

                                                <span class="status diproses">
                                                    Diproses
                                                </span>

                                            @elseif($pengajuan->status === 'Diterima')

                                                <span class="status diterima">
                                                    Diterima
                                                </span>

                                            @elseif($pengajuan->status === 'Ditolak')

                                                <span class="status ditolak">
                                                    Ditolak
                                                </span>

                                            @else

                                                <span class="status">
                                                    {{ $pengajuan->status }}
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <a
                                                href="{{ route('masyarakat.pengajuan.show', $pengajuan->id) }}"
                                                class="btn-detail"
                                            >
                                                Lihat Detail →
                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty">

                            <div class="empty-icon">
                                📋
                            </div>

                            <h3>
                                Belum Ada Pengajuan
                            </h3>

                            <p>
                                Anda belum memiliki pengajuan bantuan.
                            </p>

                            <a
                                href="{{ route('masyarakat.pengajuan.create') }}"
                                class="btn"
                            >
                                Ajukan Bantuan Sekarang
                            </a>

                        </div>

                    @endif

                </div>

            @endif

        </section>

    </main>

</div>

</body>

</html>