
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengajuan Bantuan - Petugas</title>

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
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            color: white;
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
            color: #c7e5de;
        }

        .menu {
            margin-top: 22px;
        }

        .menu-title {
            font-size: 12px;
            font-weight: 700;
            color: #91c9be;
            margin: 22px 10px 10px;
            letter-spacing: .6px;
        }

        .menu a,
        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            color: #dceeea;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            background: transparent;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active,
        .logout-btn:hover {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .logout-btn {
            cursor: pointer;
            font-family: inherit;
            text-align: left;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            min-height: 100vh;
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

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #66736f;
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
        }

        /* PAGE */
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
            margin-bottom: 6px;
            color: #263d39;
        }

        .page-header p {
            color: #71807b;
            font-size: 14px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-family: inherit;
            white-space: nowrap;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        /* ALERT */
        .alert {
            background: #e8f7f0;
            color: #087f5b;
            border: 1px solid #c9eadc;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        /* TABLE CARD */
        .table-card {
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            background: #f8faf9;
            padding: 14px 15px;
            font-size: 13px;
            font-weight: 600;
            color: #66736f;
            white-space: nowrap;
        }

        td {
            padding: 16px 15px;
            border-top: 1px solid #edf1ef;
            font-size: 13px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #fbfcfc;
        }

        .name {
            font-weight: 600;
            font-size: 14px;
            color: #263d39;
        }

        .nik {
            color: #8a9591;
            font-size: 11px;
            margin-top: 4px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .diajukan {
            background: #e8f0ff;
            color: #3568d4;
        }

        .diproses {
            background: #fff4dc;
            color: #b77900;
        }

        .diterima {
            background: #e4f7ed;
            color: #087f5b;
        }

        .ditolak {
            background: #ffe8e8;
            color: #d64545;
        }

        /* AKSI */
        .aksi {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .aksi form {
            margin: 0;
        }

        .aksi a,
        .aksi button {
            border: none;
            padding: 8px 11px;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 11px;
            font-family: inherit;
            white-space: nowrap;
        }

        .detail {
            background: #e8f4f1;
            color: #087f5b;
        }

        .edit {
            background: #fff2d6;
            color: #a86c00;
        }

        .hapus {
            background: #ffe4e4;
            color: #d64545;
        }

        .detail:hover {
            background: #d5ebe4;
        }

        .edit:hover {
            background: #ffe9ad;
        }

        .hapus:hover {
            background: #fbd5d5;
        }

        /* EMPTY */
        .empty {
            text-align: center;
            padding: 40px;
            color: #7b8783;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .sidebar {
                width: 230px;
            }

            .content {
                margin-left: 230px;
            }

            .page {
                padding: 22px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 200px;
                padding: 18px 10px;
            }

            .content {
                margin-left: 200px;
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

        <div class="menu-title">
            MENU UTAMA
        </div>

        <a href="{{ route('petugas.dashboard') }}">
            🏠 Dashboard
        </a>

        <div class="menu-title">
            DATA BANTUAN
        </div>

        <a href="{{ route('petugas.penerima-bantuan.index') }}">
            👥 Penerima Bantuan
        </a>

        <a href="{{ route('petugas.pengajuan.index') }}" class="active">
            📝 Pengajuan Bantuan
        </a>

        @if(Route::has('petugas.verifikasi-kriteria.index'))
            <a href="{{ route('petugas.verifikasi-kriteria.index') }}"
               class="{{ request()->routeIs('petugas.verifikasi-kriteria.*') ? 'active' : '' }}">
                ☑️ Verifikasi Kriteria
            </a>
        @endif

        @if(Route::has('petugas.laporan.index'))
            <div class="menu-title">
                LAPORAN
            </div>

            <a href="{{ route('petugas.laporan.index') }}">
                📊 Laporan
            </a>
        @endif

        <div class="menu-title">
            AKUN
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                🚪 Keluar
            </button>
        </form>

    </nav>

</aside>


<!-- KONTEN UTAMA -->
<main class="content">

    <!-- TOPBAR -->
    <header class="topbar">

        <h1>Pengajuan Bantuan</h1>

        <div class="user">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <span>{{ auth()->user()->name }}</span>

        </div>

    </header>


    <!-- HALAMAN -->
    <section class="page">

        <!-- JUDUL -->
        <div class="page-header">

            <div>
                <h2>Daftar Pengajuan Bantuan</h2>

                <p>
                    Kelola data pengajuan bantuan masyarakat.
                </p>
            </div>

            <a href="{{ route('petugas.pengajuan.create') }}"
               class="btn btn-primary">
                + Tambah Pengajuan
            </a>

        </div>


        <!-- NOTIFIKASI -->
        @if(session('success'))

            <div class="alert">
                ✓ {{ session('success') }}
            </div>

        @endif


        <!-- TABEL PENGAJUAN -->
        <div class="table-card">

            <div class="card-header">
                Daftar Pengajuan Bantuan
            </div>

            <div class="table-wrapper">

                @if($pengajuans->count() > 0)

                    <table>

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Penduduk</th>
                                <th>Jenis Bantuan</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th>Keterangan</th>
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

                                        <div class="name">
                                            {{ $pengajuan->penduduk->nama ?? '-' }}
                                        </div>

                                        <div class="nik">
                                            NIK:
                                            {{ $pengajuan->penduduk->nik ?? '-' }}
                                        </div>

                                    </td>

                                    <td>
                                        {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $pengajuan->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td>

                                        @php
                                            $statusClass = match($pengajuan->status) {
                                                'Diajukan' => 'diajukan',
                                                'Diproses' => 'diproses',
                                                'Diterima' => 'diterima',
                                                'Ditolak' => 'ditolak',
                                                default => 'diajukan'
                                            };
                                        @endphp

                                        <span class="status {{ $statusClass }}">
                                            {{ $pengajuan->status }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $pengajuan->keterangan ?: '-' }}
                                    </td>

                                    <td>

                                        <div class="aksi">

                                            <a href="{{ route('petugas.pengajuan.show', $pengajuan) }}"
                                               class="detail">
                                                Detail
                                            </a>

                                            <a href="{{ route('petugas.pengajuan.edit', $pengajuan) }}"
                                               class="edit">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('petugas.pengajuan.destroy', $pengajuan) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="hapus">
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
                        📄
                        <p style="margin-top:10px;">
                            Belum ada data pengajuan bantuan.
                        </p>
                    </div>

                @endif

            </div>

        </div>

    </section>

</main>

</body>
</html>
