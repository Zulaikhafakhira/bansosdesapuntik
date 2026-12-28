<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penerima Bantuan - Bansos Desa</title>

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

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #087f5b;
            color: white;
            padding: 25px 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
            padding: 0 10px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: white;
            color: #087f5b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 18px;
        }

        .brand p {
            font-size: 12px;
            opacity: .8;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 11px;
            opacity: .65;
            margin: 20px 10px 8px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #056b4d;
        }

        .content {
            margin-left: 250px;
            min-height: 100vh;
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
            font-size: 20px;
        }

        .user {
            font-size: 14px;
            color: #666;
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
            margin-top: 5px;
            color: #777;
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 7px;
            border: 0;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-detail {
            background: #e9f4f0;
            color: #087f5b;
        }

        .btn-edit {
            background: #fff3cd;
            color: #856404;
        }

        .btn-delete {
            background: #fbe4e4;
            color: #c0392b;
        }

        .alert {
            background: #dff6ec;
            color: #087f5b;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 13px;
            background: #f7f9f8;
            font-size: 12px;
            color: #555;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .diterima {
            background: #dff6ec;
            color: #087f5b;
        }

        .ditolak {
            background: #fbe4e4;
            color: #c0392b;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .actions form {
            display: inline;
        }
    </style>
</head>

<body>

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

        <a href="{{ route('penduduk.index') }}">
            👥 Data Penduduk
        </a>

        <a href="{{ route('jenis-bantuan.index') }}">
            🎁 Jenis Bantuan
        </a>

        <a href="#">
            📋 Kriteria
        </a>

        <div class="menu-title">DATA BANTUAN</div>

        <a href="{{ route('penerima-bantuan.index') }}" class="active">
            📦 Penerima Bantuan
        </a>

        <a href="{{ route('pengajuan.index') }}">
            📝 Pengajuan Bantuan
        </a>

        <div class="menu-title">AKUN</div>

        <a href="{{ route('akun-masyarakat.index') }}">
            👤 Akun Masyarakat
        </a>

        <a href="{{ route('akun-petugas.index') }}">
            👨‍💼 Akun Petugas
        </a>

        <div class="menu-title">LAPORAN</div>

        <a href="{{ route('laporan.index') }}">
            📊 Laporan
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top:10px;">
            @csrf

            <button type="submit"
                    style="width:100%; border:0; background:transparent; color:white; text-align:left; padding:12px 14px; cursor:pointer; font-size:14px;">
                🚪 Keluar
            </button>
        </form>

    </nav>

</aside>


<div class="content">

    <header class="header">

        <h1>Penerima Bantuan</h1>

        <div class="user">
            {{ auth()->user()->name ?? 'Administrator' }}
        </div>

    </header>


    <main class="main">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif


        <div class="page-title">

            <div>
                <h2>Daftar Penerima Bantuan</h2>

                <p>
                    Kelola data masyarakat penerima bantuan sosial.
                </p>
            </div>

            <a href="{{ route('penerima-bantuan.create') }}"
               class="btn btn-primary">
                + Tambah Penerima
            </a>

        </div>


        <div class="card">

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

                @forelse($penerimaBantuans as $penerima)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $penerima->penduduk->nik ?? '-' }}
                        </td>

                        <td>
                            <strong>
                                {{ $penerima->penduduk->nama ?? '-' }}
                            </strong>
                        </td>

                        <td>
                            {{ $penerima->jenisBantuan->nama_bantuan ?? '-' }}
                        </td>

                        <td>
                            {{ $penerima->tanggal_terima?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>

                            @if($penerima->status === 'Diterima')

                                <span class="badge diterima">
                                    Diterima
                                </span>

                            @elseif($penerima->status === 'Ditolak')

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

                                <a href="{{ route('penerima-bantuan.show', $penerima) }}"
                                   class="btn btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('penerima-bantuan.edit', $penerima) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('penerima-bantuan.destroy', $penerima) }}"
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

                @empty

                    <tr>

                        <td colspan="7"
                            style="text-align:center; padding:40px; color:#777;">

                            Belum ada data penerima bantuan.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>