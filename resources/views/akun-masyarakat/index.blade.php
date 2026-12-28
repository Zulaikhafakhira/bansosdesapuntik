<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Akun Masyarakat - Bansos Desa</title>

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

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 245px;
            background: linear-gradient(
                180deg,
                #087f5b,
                #056b4d
            );
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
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
            display: flex;
            align-items: center;
            gap: 10px;

            width: 100%;

            color: white;
            text-decoration: none;

            padding: 11px 12px;
            margin-bottom: 4px;

            border-radius: 7px;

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

        /* ================= CONTENT ================= */

        .content {
            margin-left: 245px;
            width: calc(100% - 245px);
            min-height: 100vh;
        }

        /* ================= TOPBAR ================= */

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
            color: #333;
        }

        .admin-text span {
            font-size: 11px;
            color: #888;
        }

        /* ================= MAIN ================= */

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

        /* ================= CARD ================= */

        .card {
            background: white;

            border-radius: 10px;

            border: 1px solid #e7ecea;

            box-shadow: 0 2px 8px rgba(0,0,0,.03);

            overflow: hidden;
        }

        .card-header {
            padding: 20px 22px;

            border-bottom: 1px solid #edf0ef;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;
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

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ================= BADGE ================= */

        .badge-count {
            background: #e8f6f1;
            color: #087f5b;

            padding: 7px 11px;

            border-radius: 20px;

            font-size: 12px;
            font-weight: bold;

            white-space: nowrap;
        }

        /* ================= BUTTON ================= */

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            background: #087f5b;
            color: white;

            text-decoration: none;

            padding: 9px 14px;

            border-radius: 7px;

            font-size: 12px;
            font-weight: bold;

            white-space: nowrap;
        }

        .btn-add:hover {
            background: #056b4d;
        }

        /* ================= ALERT ================= */

        .alert {
            margin: 20px 22px 0;

            padding: 11px 14px;

            background: #e8f6f1;

            border: 1px solid #b8e3d4;

            color: #087f5b;

            border-radius: 7px;

            font-size: 13px;
        }

        /* ================= TABLE ================= */

        .table-wrapper {
            padding: 20px 22px 25px;

            overflow-x: auto;
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 750px;
        }

        thead th {
            background: #f7f9f8;

            color: #68716e;

            font-size: 11px;

            text-align: left;

            padding: 12px 13px;

            border-bottom: 1px solid #e5eae8;

            text-transform: uppercase;

            letter-spacing: .3px;
        }

        tbody td {
            padding: 13px;

            border-bottom: 1px solid #edf0ef;

            font-size: 13px;

            color: #444;

            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafcfb;
        }

        .number {
            width: 45px;
            color: #888;
        }

        .name {
            font-weight: bold;
            color: #184d3e;
        }

        .username {
            color: #087f5b;
            font-weight: 600;
        }

        .email {
            color: #666;
        }

        .role-badge {
            display: inline-block;

            background: #e8f6f1;
            color: #087f5b;

            padding: 5px 9px;

            border-radius: 15px;

            font-size: 11px;
            font-weight: bold;
        }

        /* ================= ACTION ================= */

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-detail {
            background: #e9f3f0;
            color: #087f5b;

            text-decoration: none;

            padding: 6px 9px;

            border-radius: 5px;

            font-size: 11px;
        }

        .btn-detail:hover {
            background: #d8ebe5;
        }

        .btn-delete {
            border: none;

            background: #fff0f0;
            color: #d64545;

            padding: 6px 9px;

            border-radius: 5px;

            font-size: 11px;

            cursor: pointer;
        }

        .btn-delete:hover {
            background: #ffe1e1;
        }

        /* ================= EMPTY ================= */

        .empty {
            text-align: center;

            padding: 55px 20px;

            color: #888;
        }

        .empty-icon {
            font-size: 38px;

            margin-bottom: 12px;

            opacity: .6;
        }

        .empty h3 {
            font-size: 15px;

            color: #555;

            margin-bottom: 6px;
        }

        .empty p {
            font-size: 12px;

            margin-bottom: 18px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 800px) {

            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;

                width: calc(100% - 210px);
            }

            .topbar {
                padding: 0 20px;
            }

            .main {
                padding: 20px;
            }

            .card-header {
                align-items: flex-start;

                flex-direction: column;
            }

            .header-right {
                width: 100%;

                justify-content: space-between;
            }
        }
    </style>

</head>

<body>

<div class="layout">

    <!-- ================= SIDEBAR ================= -->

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
                    Panel Administrator
                </p>

            </div>

        </div>


        <nav class="menu">

            <!-- MENU UTAMA -->

            <div class="menu-title">
                MENU UTAMA
            </div>

            <a href="{{ route('admin.dashboard') }}">
                🏠 Dashboard
            </a>


            <!-- DATA MASTER -->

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


            <!-- DATA BANTUAN -->

            <div class="menu-title">
                DATA BANTUAN
            </div>

            <a href="{{ route('penerima-bantuan.index') }}">
                👨‍👩‍👧 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}">
                📝 Pengajuan Bantuan
            </a>


            <!-- AKUN -->

            <div class="menu-title">
                AKUN
            </div>

            <a
                href="{{ route('akun-masyarakat.index') }}"
                class="active"
            >
                👨‍👩‍👧 Akun Masyarakat
            </a>

            <a href="{{ route('akun-petugas.index') }}">
                👨‍💼 Akun Petugas
            </a>


            <!-- LAPORAN -->

            <div class="menu-title">
                LAPORAN
            </div>

            <a href="{{ route('laporan.index') }}">
                📊 Laporan
            </a>


            <!-- AKUN SAYA -->

            <div class="menu-title">
                AKUN SAYA
            </div>

            <form
                action="{{ route('logout') }}"
                method="POST"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    🚪 Keluar
                </button>

            </form>

        </nav>

    </aside>


    <!-- ================= CONTENT ================= -->

    <div class="content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <h1>
                    Akun Masyarakat
                </h1>

                <p>
                    Kelola akun masyarakat sistem Bansos Desa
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

            <!-- BREADCRUMB -->

            <div class="breadcrumb">

                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>

                &nbsp;/&nbsp;

                Akun Masyarakat

            </div>


            <!-- CARD -->

            <div class="card">

                <!-- HEADER -->

                <div class="card-header">

                    <div>

                        <h2>
                            Daftar Akun Masyarakat
                        </h2>

                        <p>
                            Daftar seluruh akun masyarakat yang
                            terdaftar dalam sistem.
                        </p>

                    </div>


                    <div class="header-right">

                        <span class="badge-count">

                            {{ $masyarakats->count() }} Akun

                        </span>


                        <a
                            href="{{ route('akun-masyarakat.create') }}"
                            class="btn-add"
                        >

                            + Tambah Akun

                        </a>

                    </div>

                </div>


                <!-- SUCCESS -->

                @if(session('success'))

                    <div class="alert">

                        ✓ {{ session('success') }}

                    </div>

                @endif


                <!-- TABLE -->

                @if($masyarakats->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>

                                    <th class="number">
                                        No
                                    </th>

                                    <th>
                                        Nama
                                    </th>

                                    <th>
                                        Username
                                    </th>

                                    <th>
                                        Email
                                    </th>

                                    <th>
                                        Role
                                    </th>

                                    <th>
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach($masyarakats as $item)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>


                                        <td class="name">

                                            {{ $item->name }}

                                        </td>


                                        <td class="username">

                                            {{ $item->username }}

                                        </td>


                                        <td class="email">

                                            {{ $item->email }}

                                        </td>


                                        <td>

                                            <span class="role-badge">

                                                Masyarakat

                                            </span>

                                        </td>


                                        <td>

                                            <div class="actions">

                                                <a
                                                    href="{{ route('akun-masyarakat.show', $item->id) }}"
                                                    class="btn-detail"
                                                >
                                                    Detail
                                                </a>


                                                <form
                                                    action="{{ route('akun-masyarakat.destroy', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus akun masyarakat ini?')"
                                                >

                                                    @csrf

                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn-delete"
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <!-- EMPTY -->

                    <div class="empty">

                        <div class="empty-icon">
                            👨‍👩‍👧
                        </div>

                        <h3>
                            Belum Ada Akun Masyarakat
                        </h3>

                        <p>
                            Belum terdapat akun masyarakat
                            yang terdaftar.
                        </p>

                        <a
                            href="{{ route('akun-masyarakat.create') }}"
                            class="btn-add"
                        >
                            + Tambah Akun Masyarakat
                        </a>

                    </div>

                @endif

            </div>

        </main>

    </div>

</div>

</body>

</html>