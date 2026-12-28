
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penerima Bantuan - Petugas</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        /* =========================
           LAYOUT
        ========================= */

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            width: 260px;
            min-width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #006b57, #004b3e);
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
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 19px;
            font-weight: 700;
            color: white;
        }

        .brand p {
            font-size: 13px;
            color: #c7e5de;
            margin-top: 3px;
        }

        .menu {
            margin-top: 22px;
        }

        .menu-title {
            font-size: 12px;
            font-weight: 700;
            color: #91c9be;
            margin: 22px 10px 10px;
            letter-spacing: .7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #dceeea;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .menu form {
            margin: 0;
        }

        .logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            border: 0;
            background: transparent;
            color: #dceeea;
            text-align: left;
            padding: 12px 14px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            border-radius: 9px;
            transition: .2s;
        }

        .logout:hover {
            background: rgba(255,255,255,.17);
            color: white;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            height: 78px;
            background: white;
            border-bottom: 1px solid #e4e9e7;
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
            gap: 10px;
            color: #66736f;
            font-size: 14px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e5f6f0;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
        }

        /* =========================
           PAGE
        ========================= */

        .page {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-header h2 {
            font-size: 25px;
            font-weight: 700;
            color: #263d39;
        }

        .page-header p {
            color: #7a8783;
            font-size: 14px;
            margin-top: 6px;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            background: white;
            border: 1px solid #e4e9e7;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        .card-header {
            padding: 19px 23px;
            border-bottom: 1px solid #edf0ef;
            font-weight: 600;
            font-size: 17px;
            color: #263d39;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f8faf9;
            color: #66736f;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            padding: 14px 15px;
            white-space: nowrap;
        }

        td {
            padding: 16px 15px;
            border-top: 1px solid #edf0ef;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #fbfcfc;
        }

        /* =========================
           STATUS
        ========================= */

        .badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff4d6;
            color: #9a7200;
        }

        .diterima {
            background: #e5f6f0;
            color: #087f5b;
        }

        .ditolak {
            background: #fdeaea;
            color: #c0392b;
        }

        /* =========================
           BUTTON
        ========================= */

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .actions form {
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            padding: 8px 11px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-detail {
            background: #e8f4f1;
            color: #087f5b;
        }

        .btn-detail:hover {
            background: #d5ebe4;
        }

        .btn-edit {
            background: #fff4d6;
            color: #806000;
        }

        .btn-edit:hover {
            background: #ffe9ad;
        }

        .btn-delete {
            background: #fdeaea;
            color: #c0392b;
        }

        .btn-delete:hover {
            background: #fbd5d5;
        }

        .btn-add {
            background: #087f5b;
            color: white;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-add:hover {
            background: #056b4d;
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            background: #e8f7f1;
            color: #087f5b;
            margin-bottom: 18px;
            font-size: 13px;
        }

        /* =========================
           EMPTY
        ========================= */

        .empty {
            padding: 40px;
            text-align: center;
            color: #7a8783;
            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {
            .sidebar {
                width: 230px;
                min-width: 230px;
            }

            .content {
                margin-left: 230px;
                width: calc(100% - 230px);
            }

            .page {
                padding: 22px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 200px;
                min-width: 200px;
                padding: 18px 10px;
            }

            .content {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .brand h2 {
                font-size: 16px;
            }

            .brand p {
                font-size: 11px;
            }

            .menu a,
            .logout {
                font-size: 12px;
                padding: 11px;
            }

            .topbar {
                padding: 0 15px;
            }

            .topbar h1 {
                font-size: 18px;
            }

            .page {
                padding: 18px 12px;
            }

            .page-header {
                align-items: flex-start;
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
                <p>Panel Petugas</p>
            </div>

        </div>

        <nav class="menu">

            <!-- MENU UTAMA -->
            <div class="menu-title">
                MENU UTAMA
            </div>

            <a href="{{ route('petugas.dashboard') }}"
               class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                🏠 <span>Dashboard</span>
            </a>


            <!-- DATA BANTUAN -->
            <div class="menu-title">
                DATA BANTUAN
            </div>

            <a href="{{ route('petugas.penerima-bantuan.index') }}"
               class="{{ request()->routeIs('petugas.penerima-bantuan.*') ? 'active' : '' }}">
                👥 <span>Penerima Bantuan</span>
            </a>

            <a href="{{ route('petugas.pengajuan.index') }}"
               class="{{ request()->routeIs('petugas.pengajuan.*') ? 'active' : '' }}">
                📝 <span>Pengajuan Bantuan</span>
            </a>

            @if(Route::has('petugas.verifikasi-kriteria.index'))

                <a href="{{ route('petugas.verifikasi-kriteria.index') }}"
                   class="{{ request()->routeIs('petugas.verifikasi-kriteria.*') ? 'active' : '' }}">
                    ☑️ <span>Verifikasi Kriteria</span>
                </a>

            @else

                <a href="#"
                   class="{{ request()->is('petugas/verifikasi-kriteria*') ? 'active' : '' }}">
                    ☑️ <span>Verifikasi Kriteria</span>
                </a>

            @endif


            <!-- LAPORAN -->
            <div class="menu-title">
                LAPORAN
            </div>

            @if(Route::has('petugas.laporan.index'))

                <a href="{{ route('petugas.laporan.index') }}"
                   class="{{ request()->routeIs('petugas.laporan.*') ? 'active' : '' }}">
                    📊 <span>Laporan</span>
                </a>

            @else

                <a href="#"
                   class="{{ request()->is('petugas/laporan*') ? 'active' : '' }}">
                    📊 <span>Laporan</span>
                </a>

            @endif


            <!-- AKUN -->
            <div class="menu-title">
                AKUN
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    🚪 <span>Keluar</span>
                </button>
            </form>

        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="content">

        <!-- TOPBAR -->
        <header class="topbar">

            <h1>Penerima Bantuan</h1>

            <div class="user-info">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <span>{{ auth()->user()->name }}</span>

            </div>

        </header>


        <!-- HALAMAN -->
        <section class="page">

            <!-- JUDUL HALAMAN -->
            <div class="page-header">

                <div>
                    <h2>Data Penerima Bantuan</h2>

                    <p>
                        Kelola data masyarakat penerima bantuan sosial.
                    </p>
                </div>

                <a href="{{ route('petugas.penerima-bantuan.create') }}"
                   class="btn btn-add">
                    + Tambah Penerima
                </a>

            </div>


            <!-- NOTIFIKASI -->
            @if(session('success'))

                <div class="alert">
                    ✓ {{ session('success') }}
                </div>

            @endif


            <!-- DAFTAR PENERIMA -->
            <div class="card">

                <div class="card-header">
                    Daftar Penerima Bantuan
                </div>

                <div class="table-wrapper">

                    @if($penerimaBantuans->count())

                        <table>

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama Penduduk</th>
                                    <th>Jenis Bantuan</th>
                                    <th>Tanggal Terima</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($penerimaBantuans as $item)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ $item->penduduk->nik ?? '-' }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $item->penduduk->nama ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $item->jenisBantuan->nama_bantuan ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $item->tanggal_terima
                                                ? $item->tanggal_terima->format('d-m-Y')
                                                : '-'
                                            }}
                                        </td>

                                        <td>

                                            @if($item->status === 'Diterima')

                                                <span class="badge diterima">
                                                    Diterima
                                                </span>

                                            @elseif($item->status === 'Ditolak')

                                                <span class="badge ditolak">
                                                    Ditolak
                                                </span>

                                            @else

                                                <span class="badge menunggu">
                                                    Menunggu
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <div class="actions">

                                                <a href="{{ route('petugas.penerima-bantuan.show', $item) }}"
                                                   class="btn btn-detail">
                                                    Detail
                                                </a>

                                                <a href="{{ route('petugas.penerima-bantuan.edit', $item) }}"
                                                   class="btn btn-edit">
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('petugas.penerima-bantuan.destroy', $item) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-delete">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    @else

                        <div class="empty">
                            Belum ada data penerima bantuan.
                        </div>

                    @endif

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
