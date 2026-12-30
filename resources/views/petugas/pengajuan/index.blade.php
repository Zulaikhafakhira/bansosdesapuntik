<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penerima Bantuan - Petugas</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 245px;
            background: #087f5b;
            color: white;
            padding: 22px 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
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
            margin-top: 25px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: bold;
            opacity: .6;
            margin: 18px 16px 8px;
        }

        .menu a,
        .logout-btn {
            width: 100%;
            display: flex;
            gap: 10px;
            padding: 11px 14px;
            color: white;
            text-decoration: none;
            border: none;
            background: transparent;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 13px;
            cursor: pointer;
            text-align: left;
        }

        .menu a:hover,
        .menu a.active,
        .logout-btn:hover {
            background: rgba(255,255,255,.14);
        }

        .content {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e6ebe9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 38px;
        }

        .topbar h1 {
            font-size: 22px;
        }

        .page {
            padding: 38px;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h2 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .page-title p {
            color: #71807b;
            font-size: 14px;
        }

        .card {
            max-width: 850px;
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        select,
        input,
        textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d9e1de;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        select:focus,
        input:focus,
        textarea:focus {
            border-color: #087f5b;
        }

        .error {
            color: #d64545;
            font-size: 11px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-secondary {
            background: #e9eeec;
            color: #45534e;
        }

        .card { max-width: none; overflow-x: auto; }
        .btn { display: inline-block; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e6ebe9; }
        th { background: #f4f7f6; }
        .success { background: #e3f4ec; color: #087f5b; padding: 12px; border-radius: 7px; margin-bottom: 18px; font-size: 13px; }

    </style>

</head>

<body>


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

        <a href="{{ route('petugas.penerima-bantuan.index') }}" class="active">
            🤝 Penerima Bantuan
        </a>

        <a
            href="{{ route('petugas.pengajuan.index') }}"
        >
            📄 Pengajuan Bantuan
        </a>


        <div class="menu-title">
            AKUN
        </div>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="logout-btn">
                🚪 Keluar
            </button>

        </form>

    </nav>

</aside>



<main class="content">


    <header class="topbar">

        <h1>Penerima Bantuan</h1>

        <span>👤 {{ auth()->user()->name }}</span>

    </header>


    <section class="page">

        <div class="page-title">
            <h2>Data Penerima Bantuan</h2>
            <p>Daftar masyarakat penerima bantuan.</p>
        </div>

        <div class="card">

            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            <a href="{{ url('petugas/penerima-bantuan/create') }}" class="btn btn-primary">
                + Tambah Penerima
            </a>

            @php
                $data = \App\Models\PenerimaBantuan::with(['penduduk', 'jenisBantuan'])->latest()->get();
            @endphp

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Jenis Bantuan</th>
                        <th>Tanggal Terima</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->penduduk->nama ?? '-' }}</td>
                            <td>{{ $item->penduduk->nik ?? '-' }}</td>
                            <td>{{ $item->jenisBantuan->nama_bantuan ?? '-' }}</td>
                            <td>{{ $item->tanggal_terima }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data penerima bantuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </section>

</main>

</body>
</html>