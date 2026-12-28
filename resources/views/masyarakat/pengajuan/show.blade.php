<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengajuan - Bansos Desa</title>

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
            max-width: 900px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #89938f;
            margin-bottom: 8px;
        }

        .page-header {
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

        .card {
            background: white;
            border: 1px solid #e8ecea;
            border-radius: 12px;
            padding: 25px;
        }

        .status-box {
            background: #f8faf9;
            padding: 18px;
            border-radius: 9px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-title {
            font-size: 12px;
            color: #89938f;
            margin-bottom: 5px;
        }

        .status-value {
            font-size: 16px;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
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

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            padding: 14px;
            background: #f8faf9;
            border-radius: 8px;
        }

        .item.full {
            grid-column: 1 / -1;
        }

        .item label {
            display: block;
            color: #89938f;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .item div {
            font-size: 13px;
            line-height: 1.6;
        }

        .actions {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #edf0ef;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            background: #087f5b;
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 12px;
        }

        .btn:hover {
            background: #056b4d;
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

            .content {
                padding: 18px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .item.full {
                grid-column: auto;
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

        <form action="{{ route('logout') }}" method="POST">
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

        <h1>Detail Pengajuan</h1>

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
            Pengajuan Bantuan / Detail
        </div>

        <div class="page-header">

            <h2>Detail Pengajuan Bantuan</h2>

            <p>
                Informasi lengkap pengajuan bantuan Anda.
            </p>

        </div>


        <div class="card">

            <div class="status-box">

                <div>

                    <div class="status-title">
                        Status Pengajuan
                    </div>

                    <div class="status-value">
                        Pengajuan Bantuan
                    </div>

                </div>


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

            </div>


            <div class="grid">

                <div class="item">

                    <label>Nama Penduduk</label>

                    <div>
                        {{ $pengajuan->penduduk->nama ?? '-' }}
                    </div>

                </div>


                <div class="item">

                    <label>NIK</label>

                    <div>
                        {{ $pengajuan->penduduk->nik ?? '-' }}
                    </div>

                </div>


                <div class="item">

                    <label>Jenis Bantuan</label>

                    <div>
                        {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                    </div>

                </div>


                <div class="item">

                    <label>Tanggal Pengajuan</label>

                    <div>
                        {{ $pengajuan->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                    </div>

                </div>


                <div class="item full">

                    <label>Alasan Pengajuan</label>

                    <div>
                        {{ $pengajuan->alasan ?: '-' }}
                    </div>

                </div>


                <div class="item full">

                    <label>Keterangan</label>

                    <div>
                        {{ $pengajuan->keterangan ?: '-' }}
                    </div>

                </div>

            </div>


            <div class="actions">

                <a
                    href="{{ route('masyarakat.pengajuan.index') }}"
                    class="btn"
                >
                    ← Kembali ke Pengajuan
                </a>

            </div>

        </div>

    </section>

</main>

</body>
</html>