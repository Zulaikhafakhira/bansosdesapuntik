<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengajuan Bantuan - Bansos Desa</title>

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

        /* SIDEBAR */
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

        /* CONTENT */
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

        /* BUTTON */
        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 9px 13px;
            border-radius: 7px;
            font-size: 12px;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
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

        /* CARD */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            overflow: hidden;
        }

        /* ALERT */
        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            background: #dff5ea;
            color: #087f5b;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* TABLE */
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
            font-size: 13px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        /* STATUS */
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .status-diajukan {
            background: #e8f1ff;
            color: #2563eb;
        }

        .status-diproses {
            background: #fff4d6;
            color: #a16207;
        }

        .status-diterima {
            background: #dff5ea;
            color: #087f5b;
        }

        .status-ditolak {
            background: #ffe5e5;
            color: #dc2626;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #888;
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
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
                🤝 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}"
               class="active">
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

            <h1>
                Pengajuan Bantuan
            </h1>

            <div class="user">
                👤 {{ auth()->user()->name ?? 'Administrator' }}
            </div>

        </header>


        <main class="main">

            <div class="page-title">

                <div>

                    <h2>
                        Daftar Pengajuan Bantuan
                    </h2>

                    <p>
                        Kelola data pengajuan bantuan masyarakat.
                    </p>

                </div>

                <a href="{{ route('pengajuan.create') }}"
                   class="btn btn-primary">

                    + Tambah Pengajuan

                </a>

            </div>


            {{-- SUCCESS --}}
            @if(session('success'))

                <div class="alert">
                    {{ session('success') }}
                </div>

            @endif


            <div class="card">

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

                        @forelse($pengajuans as $pengajuan)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>

                                    <strong>
                                        {{ $pengajuan->penduduk->nama ?? '-' }}
                                    </strong>

                                    <br>

                                    <small style="color:#888;">
                                        NIK:
                                        {{ $pengajuan->penduduk->nik ?? '-' }}
                                    </small>

                                </td>


                                <td>
                                    {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                                </td>


                                <td>

                                    @if($pengajuan->tanggal_pengajuan)

                                        {{ $pengajuan->tanggal_pengajuan->format('d-m-Y') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    @if($pengajuan->status === 'Diajukan')

                                        <span class="badge status-diajukan">
                                            Diajukan
                                        </span>

                                    @elseif($pengajuan->status === 'Diproses')

                                        <span class="badge status-diproses">
                                            Diproses
                                        </span>

                                    @elseif($pengajuan->status === 'Diterima')

                                        <span class="badge status-diterima">
                                            Diterima
                                        </span>

                                    @elseif($pengajuan->status === 'Ditolak')

                                        <span class="badge status-ditolak">
                                            Ditolak
                                        </span>

                                    @endif

                                </td>


                                <td>
                                    {{ $pengajuan->keterangan ?: '-' }}
                                </td>


                                <td>

                                    <div class="actions">

                                        <a href="{{ route('pengajuan.show', $pengajuan) }}"
                                           class="btn btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('pengajuan.edit', $pengajuan) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('pengajuan.destroy', $pengajuan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?');">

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

                                <td colspan="7"
                                    class="empty">

                                    Belum ada data pengajuan bantuan.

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