
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penerima Bantuan | Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #26332e;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #087f5b;
            color: white;
            padding: 25px 15px;
            overflow-y: auto;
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
            margin-top: 4px;
        }

        .menu-title {
            font-size: 11px;
            opacity: .65;
            margin: 22px 10px 9px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 13px;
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
            font-size: 19px;
        }

        .user {
            font-size: 13px;
            color: #666;
        }

        .main {
            padding: 30px;
        }

        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-title h2 {
            font-size: 23px;
        }

        .page-title p {
            margin-top: 7px;
            color: #888;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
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

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            border-left: 4px solid #087f5b;
        }

        .stat-card h3 {
            font-size: 12px;
            color: #888;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 26px;
            color: #087f5b;
        }

        .stat-card.menunggu {
            border-color: #e0a800;
        }

        .stat-card.menunggu h2 {
            color: #d69e00;
        }

        .stat-card.ditolak {
            border-color: #dc3545;
        }

        .stat-card.ditolak h2 {
            color: #c0392b;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .filter input,
        .filter select {
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 12px;
            outline: none;
        }

        .filter input {
            flex: 1;
            min-width: 180px;
        }

        .filter select {
            min-width: 150px;
            background: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            text-align: left;
            padding: 14px;
            background: #f7f9f8;
            font-size: 12px;
            color: #555;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        tr:hover td {
            background: #fafdfb;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge.diterima {
            background: #dff6ec;
            color: #087f5b;
        }

        .badge.menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .badge.ditolak {
            background: #fbe4e4;
            color: #c0392b;
        }

        .actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .actions form {
            display: inline;
        }

        .alert {
            background: #dff6ec;
            color: #087f5b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand > div:last-child,
            .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 13px 5px;
            }

            .content {
                margin-left: 70px;
            }

            .main {
                padding: 15px;
            }

            .header {
                padding: 0 15px;
            }

            .page-title {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 22px;
            }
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

        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>

        <div class="menu-title">DATA MASTER</div>

        <a href="{{ route('penduduk.index') }}">👥 Data Penduduk</a>

        <a href="{{ route('jenis-bantuan.index') }}">🎁 Jenis Bantuan</a>

        <a href="#">📋 Kriteria</a>

        <div class="menu-title">DATA BANTUAN</div>

        <a href="{{ route('penerima-bantuan.index') }}" class="active">
            📦 Penerima Bantuan
        </a>

        <a href="{{ route('pengajuan.index') }}">📝 Pengajuan Bantuan</a>

        <div class="menu-title">AKUN</div>

        <a href="{{ route('akun-masyarakat.index') }}">👤 Akun Masyarakat</a>

        <a href="{{ route('akun-petugas.index') }}">👨‍💼 Akun Petugas</a>

        <div class="menu-title">LAPORAN</div>

        <a href="{{ route('laporan.index') }}">📊 Laporan</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                style="width:100%; border:0; background:transparent; color:white; text-align:left; padding:12px 14px; cursor:pointer; font-size:13px;">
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
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert" style="background:#fbe4e4;color:#c0392b;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="page-title">

            <div>
                <h2>Daftar Penerima Bantuan</h2>
                <p>Kelola data masyarakat penerima bantuan sosial desa.</p>
            </div>

            <a href="{{ route('penerima-bantuan.create') }}"
               class="btn btn-primary">
                + Tambah Penerima
            </a>

        </div>

        <!-- Statistik -->

        <div class="stats">

            <div class="stat-card">
                <h3>Total Penerima</h3>
                <h2>{{ $jumlahPenerima }}</h2>
            </div>

            <div class="stat-card">
                <h3>Bantuan Diterima</h3>
                <h2>{{ $jumlahDiterima }}</h2>
            </div>

            <div class="stat-card menunggu">
                <h3>Menunggu</h3>
                <h2>{{ $jumlahMenunggu }}</h2>
            </div>

            <div class="stat-card ditolak">
                <h3>Ditolak</h3>
                <h2>{{ $jumlahDitolak }}</h2>
            </div>

        </div>

        <!-- Tabel penerima -->

        <div class="card">

            <form action="{{ route('penerima-bantuan.index') }}"
                  method="GET"
                  class="filter">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau NIK penduduk..."
                    value="{{ request('search') }}"
                >

                <select name="jenis_bantuan_id">
                    <option value="">Semua Jenis Bantuan</option>

                    @foreach($jenisBantuan as $jenis)
                        <option value="{{ $jenis->id }}"
                            {{ request('jenis_bantuan_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama_bantuan }}
                        </option>
                    @endforeach
                </select>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('penerima-bantuan.index') }}"
                   class="btn btn-edit">
                    Reset
                </a>

            </form>

            <div class="table-wrapper">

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
                                    {{ $penerimaBantuans->firstItem() + $loop->index }}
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

                                        <a href="{{ route('penerima-bantuan.show', $penerima->id) }}"
                                           class="btn btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('penerima-bantuan.edit', $penerima->id) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('penerima-bantuan.destroy', $penerima->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data penerima ini?')">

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
                                    style="text-align:center;padding:40px;color:#888;">

                                    <div style="font-size:35px;margin-bottom:10px;">
                                        📭
                                    </div>

                                    <strong>Belum Ada Data Penerima Bantuan</strong>

                                    <p style="margin-top:7px;">
                                        Silakan tambahkan data penerima bantuan terlebih dahulu.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->

            <div class="pagination">
                {{ $penerimaBantuans->links() }}
            </div>

        </div>

    </main>

</div>

</body>
</html>
