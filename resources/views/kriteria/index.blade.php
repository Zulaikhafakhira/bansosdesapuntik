<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kriteria - Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #333;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #087f5b;
            color: white;
            padding: 22px 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: white;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .brand p {
            font-size: 11px;
            opacity: .8;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            opacity: .65;
            margin: 20px 12px 8px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.15);
        }

        .content {
            flex: 1;
        }

        .header {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e5e5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .header h1 {
            font-size: 22px;
            color: #222;
        }

        .user {
            font-size: 14px;
            color: #555;
        }

        .main {
            padding: 30px;
        }

        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-title h2 {
            font-size: 22px;
        }

        .page-title p {
            color: #777;
            font-size: 14px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            overflow: hidden;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            background: #dff5ea;
            color: #087f5b;
            margin-bottom: 20px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8faf9;
            color: #555;
            font-size: 13px;
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #dff5ea;
            color: #087f5b;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .btn-detail {
            background: #e8f1ff;
            color: #2563eb;
        }

        .btn-edit {
            background: #fff4d6;
            color: #a16207;
        }

        .btn-delete {
            background: #ffe5e5;
            color: #dc2626;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #888;
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">🌿</div>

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

            <a href="{{ route('kriteria.index') }}" class="active">
                📋 Kriteria
            </a>

            <div class="menu-title">
                DATA BANTUAN
            </div>

            <a href="{{ route('penerima-bantuan.index') }}">
                🤝 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}">
                📝 Pengajuan Bantuan
            </a>

            <div class="menu-title">
                AKUN
            </div>

            <a href="{{ route('akun-masyarakat.index') }}">
                👤 Akun Masyarakat
            </a>

            <a href="{{ route('akun-petugas.index') }}">
                👨‍💼 Akun Petugas
            </a>

            <div class="menu-title">
                LAPORAN
            </div>

            <a href="{{ route('laporan.index') }}">
                📊 Laporan
            </a>

            <div class="menu-title">
                AKUN SAYA
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    style="
                        width:100%;
                        text-align:left;
                        border:0;
                        background:transparent;
                        color:white;
                        padding:11px 12px;
                        border-radius:8px;
                        cursor:pointer;
                        font-size:14px;
                    ">
                    🚪 Keluar
                </button>
            </form>

        </nav>

    </aside>


    {{-- CONTENT --}}
    <div class="content">

        <header class="header">

            <h1>Data Kriteria</h1>

            <div class="user">
                👤 {{ auth()->user()->name ?? 'Administrator' }}
            </div>

        </header>


        <main class="main">

            <div class="page-title">

                <div>
                    <h2>Daftar Kriteria</h2>
                    <p>Kelola kriteria penerima bantuan sosial desa.</p>
                </div>

                <a href="{{ route('kriteria.create') }}"
                   class="btn btn-primary">
                    + Tambah Kriteria
                </a>

            </div>


            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif


            <div class="card">

                <table>

                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Kriteria</th>
                            <th>Deskripsi</th>
                            <th width="120">Status</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kriterias as $kriteria)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $kriteria->nama_kriteria }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $kriteria->deskripsi ?: '-' }}
                                </td>

                                <td>

                                    @if($kriteria->status === 'Aktif')
                                        <span class="badge">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge"
                                              style="background:#eee;color:#777;">
                                            Tidak Aktif
                                        </span>
                                    @endif

                                </td>

                                <td>

                                    <div class="actions">

                                        <a href="{{ route('kriteria.show', $kriteria) }}"
                                           class="btn btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('kriteria.edit', $kriteria) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('kriteria.destroy', $kriteria) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kriteria ini?');">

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

                        @empty

                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada data kriteria.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </main>

    </div>

</div>

</body>
</html>