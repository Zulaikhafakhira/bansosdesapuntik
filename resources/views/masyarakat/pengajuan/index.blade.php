<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengajuan Bantuan - Bansos Desa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 245px;
            height: 100vh;
            background: linear-gradient(180deg, #087f5b, #056b4d);
            color: white;
            padding: 22px 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 22px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 18px;
        }

        .brand p {
            font-size: 11px;
            opacity: .75;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 10px;
            letter-spacing: 1px;
            opacity: .6;
            margin: 18px 10px 8px;
        }

        .menu a,
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            color: rgba(255,255,255,.85);
            text-decoration: none;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 9px;
            font-size: 13px;
        }

        .menu a:hover,
        .menu a.active,
        .logout-btn:hover {
            background: rgba(255,255,255,.14);
            color: white;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .main {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e8ecea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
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

        .user-text strong {
            display: block;
            font-size: 13px;
        }

        .user-text span {
            display: block;
            color: #89938f;
            font-size: 11px;
            margin-top: 2px;
        }

        .content {
            padding: 30px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #89938f;
            margin-bottom: 8px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 22px;
        }

        .page-header p {
            color: #89938f;
            font-size: 12px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            background: #087f5b;
            color: white;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn:hover {
            background: #056b4d;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #e8f7f0;
            color: #087f5b;
        }

        .error {
            background: #fdecec;
            color: #c0392b;
        }

        .card {
            background: white;
            border: 1px solid #e8ecea;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #edf0ef;
        }

        .table-header h3 {
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            background: #f8faf9;
            color: #68736f;
            font-size: 11px;
            padding: 13px 15px;
            border-bottom: 1px solid #edf0ef;
        }

        td {
            padding: 14px 15px;
            font-size: 12px;
            border-bottom: 1px solid #edf0ef;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .diajukan {
            background: #fff4d6;
            color: #9a6b00;
        }

        .diproses {
            background: #e8f0ff;
            color: #3b64b5;
        }

        .diterima {
            background: #e5f7ee;
            color: #087f5b;
        }

        .ditolak {
            background: #fde8e8;
            color: #c0392b;
        }

        .detail {
            color: #087f5b;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
            color: #89938f;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: #46514d;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .empty p {
            font-size: 12px;
            margin-bottom: 18px;
        }

        @media (max-width: 800px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .content {
                padding: 18px;
                overflow-x: auto;
            }

            .card {
                min-width: 700px;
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
            <p>Panel Masyarakat</p>
        </div>
    </div>

    <nav class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('masyarakat.dashboard') }}">
            🏠
            <span>Dashboard</span>
        </a>

        <a href="{{ route('masyarakat.pengajuan.index') }}" class="active">
            📄
            <span>Pengajuan Bantuan</span>
        </a>

        <a href="{{ route('masyarakat.pengajuan.index') }}">
            📋
            <span>Status Pengajuan</span>
        </a>

        <div class="menu-title">AKUN</div>

        <a href="#">
            👤
            <span>Profil Saya</span>
        </a>

        <div class="menu-title">AKUN SAYA</div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button type="submit" class="logout-btn">
                🚪
                <span>Keluar</span>
            </button>
        </form>

    </nav>

</aside>


<main class="main">

    <header class="topbar">

        <h1>Pengajuan Bantuan</h1>

        <div class="user-info">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="user-text">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Masyarakat</span>
            </div>

        </div>

    </header>


    <section class="content">

        <div class="breadcrumb">
            Dashboard / Pengajuan Bantuan
        </div>

        <div class="page-header">

            <div>
                <h2>Pengajuan Bantuan</h2>
                <p>
                    Daftar pengajuan bantuan sosial yang Anda ajukan.
                </p>
            </div>

            <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn">
                + Ajukan Bantuan
            </a>

        </div>


        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif


        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif


        <div class="card">

            <div class="table-header">
                <h3>Daftar Pengajuan Saya</h3>
            </div>

            @if($pengajuans->count() > 0)

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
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
                                    <strong>
                                        {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $pengajuan->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>

                                    @php
                                        $class = match($pengajuan->status) {
                                            'Diajukan' => 'diajukan',
                                            'Diproses' => 'diproses',
                                            'Diterima' => 'diterima',
                                            'Ditolak' => 'ditolak',
                                            default => 'diajukan',
                                        };
                                    @endphp

                                    <span class="badge {{ $class }}">
                                        {{ $pengajuan->status }}
                                    </span>

                                </td>

                                <td>
                                    {{ $pengajuan->keterangan ?: '-' }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('masyarakat.pengajuan.show', $pengajuan) }}"
                                        class="detail"
                                    >
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="empty">

                    <div class="empty-icon">
                        📄
                    </div>

                    <h3>Belum Ada Pengajuan</h3>

                    <p>
                        Anda belum memiliki pengajuan bantuan.
                    </p>

                    <a
                        href="{{ route('masyarakat.pengajuan.create') }}"
                        class="btn"
                    >
                        + Ajukan Bantuan
                    </a>

                </div>

            @endif

        </div>

    </section>

</main>

</body>
</html>