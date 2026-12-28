<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Penduduk - Bansos Desa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7f6;
            color: #26332f;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #087f5b;
            color: white;
            position: fixed;
            inset: 0 auto 0 0;
            overflow-y: auto;
        }

        .brand {
            height: 75px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .brand h2 {
            font-size: 17px;
        }

        .brand p {
            font-size: 11px;
            opacity: .75;
            margin-top: 3px;
        }

        .menu {
            padding: 20px 12px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: bold;
            opacity: .65;
            padding: 10px 12px;
            letter-spacing: .8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            color: white;
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.14);
        }

        .logout {
            width: 100%;
            border: 0;
            background: rgba(255,255,255,.1);
            color: white;
            padding: 11px;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            margin-top: 15px;
        }

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .header {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e5ebe8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .header h1 {
            font-size: 21px;
        }

        .header p {
            color: #8a9691;
            font-size: 13px;
            margin-top: 4px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e5f5ef;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .profile-name {
            font-size: 13px;
            font-weight: bold;
        }

        .profile-role {
            color: #8a9691;
            font-size: 11px;
            margin-top: 2px;
        }

        .content {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .page-header h2 {
            font-size: 22px;
        }

        .page-header p {
            color: #89938f;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        .table-card {
            background: white;
            border: 1px solid #e7eeeb;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #f7faf9;
            color: #66736e;
            font-size: 12px;
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #e5ebe8;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #edf1ef;
            font-size: 13px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .btn-detail {
            background: #e8f3ff;
            color: #2472b8;
        }

        .btn-edit {
            background: #fff5df;
            color: #a66b00;
        }

        .btn-delete {
            background: #fff0f0;
            color: #c0392b;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #89938f;
        }

        .alert {
            background: #eaf8f1;
            border: 1px solid #c9ead9;
            color: #087f5b;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">🌿</div>

            <div>
                <h2>Bansos Desa</h2>
                <p>Panel Administrator</p>
            </div>
        </div>

        <nav class="menu">

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('admin.dashboard') }}">
                🏠 Dashboard
            </a>

            <div class="menu-title">DATA MASTER</div>

            <a href="{{ route('penduduk.index') }}" class="active">
                👥 Data Penduduk
            </a>

            <a href="{{ route('jenis-bantuan.index') }}" class="active">
                🎁 Jenis Bantuan
            </a>

            <a href="{{ route('kriteria.index') }}" class="active">
                ✓ Kriteria
            </a>

            <div class="menu-title">DATA BANTUAN</div>

            <a href="{{ route('penerima-bantuan.index') }}" class="active">📋 Penerima Bantuan</a>

            <a href="{{ route('pengajuan.index') }}" class="active">📝 Pengajuan Bantuan</a>

            <div class="menu-title">AKUN</div>

            <a href="{{ route('akun-masyarakat.index') }}" class="active">👤 Akun Masyarakat</a>

            <a href="{{ route('akun-petugas.index') }}" class="active">👨‍💼 Akun Petugas</a>

            <div class="menu-title">LAPORAN</div>

            <a href="{{ route('laporan.index') }}" class="active">📊 Laporan</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    ⇥ &nbsp; Keluar
                </button>
            </form>

        </nav>

    </aside>


    <main class="main">

        <header class="header">

            <div>
                <h1>Data Penduduk</h1>
                <p>Kelola data penduduk desa</p>
            </div>

            <div class="profile">

                <div class="profile-icon">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="profile-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="profile-role">
                        Administrator
                    </div>
                </div>

            </div>

        </header>


        <section class="content">

            <div class="page-header">

                <div>
                    <h2>Daftar Penduduk</h2>
                    <p>Data seluruh penduduk yang terdaftar dalam sistem.</p>
                </div>

                <a href="{{ route('penduduk.create') }}"
                   class="btn btn-primary">
                    + Tambah Penduduk
                </a>

            </div>


            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif


            <div class="table-card">

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Pekerjaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($penduduks as $penduduk)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $penduduk->nik }}
                                    </td>

                                    <td>
                                        {{ $penduduk->nama }}
                                    </td>

                                    <td>
                                        {{ $penduduk->tempat_lahir }}
                                    </td>

                                    <td>
                                        {{ $penduduk->tanggal_lahir?->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        {{ $penduduk->jenis_kelamin }}
                                    </td>

                                    <td>
                                        {{ $penduduk->pekerjaan ?? '-' }}
                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a
                                                href="{{ route('penduduk.show', $penduduk) }}"
                                                class="btn btn-detail">
                                                Detail
                                            </a>

                                            <a
                                                href="{{ route('penduduk.edit', $penduduk) }}"
                                                class="btn btn-edit">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('penduduk.destroy', $penduduk) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8">

                                        <div class="empty">
                                            Belum ada data penduduk.
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>