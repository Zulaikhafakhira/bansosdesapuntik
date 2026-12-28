<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Penduduk - Bansos Desa</title>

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
            font-size: 20px;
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
            font-size: 14px;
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
            align-items: flex-start;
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

        .actions {
            display: flex;
            gap: 8px;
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

        .btn-secondary {
            background: #eef2f0;
            color: #53615c;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        .detail-card {
            background: white;
            border: 1px solid #e7eeeb;
            border-radius: 12px;
            max-width: 1000px;
            overflow: hidden;
        }

        .card-title {
            padding: 20px 25px;
            border-bottom: 1px solid #edf1ef;
            font-size: 16px;
            font-weight: bold;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .detail-item {
            padding: 18px 25px;
            border-bottom: 1px solid #edf1ef;
        }

        .detail-item:nth-child(odd) {
            border-right: 1px solid #edf1ef;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-label {
            color: #89938f;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #26332f;
        }

        .nik {
            color: #087f5b;
            letter-spacing: .3px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                width: calc(100% - 210px);
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-item:nth-child(odd) {
                border-right: none;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
            }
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

            <a href="#">🎁 Jenis Bantuan</a>
            <a href="#">✓ Kriteria</a>

            <div class="menu-title">DATA BANTUAN</div>

            <a href="#">📋 Penerima Bantuan</a>
            <a href="#">📝 Pengajuan Bantuan</a>

            <div class="menu-title">AKUN</div>

            <a href="#">👤 Akun Masyarakat</a>
            <a href="#">👨‍💼 Akun Petugas</a>

            <div class="menu-title">LAPORAN</div>

            <a href="#">📊 Laporan</a>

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
                <h1>Detail Penduduk</h1>
                <p>Informasi lengkap data penduduk</p>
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
                    <h2>{{ $penduduk->nama }}</h2>

                    <p>
                        Detail informasi penduduk yang terdaftar.
                    </p>
                </div>

                <div class="actions">

                    <a
                        href="{{ route('penduduk.index') }}"
                        class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <a
                        href="{{ route('penduduk.edit', $penduduk) }}"
                        class="btn btn-primary">
                        Edit Data
                    </a>

                </div>

            </div>


            <div class="detail-card">

                <div class="card-title">
                    Informasi Penduduk
                </div>

                <div class="detail-grid">

                    <div class="detail-item">

                        <div class="detail-label">
                            NIK
                        </div>

                        <div class="detail-value nik">
                            {{ $penduduk->nik }}
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Nama Lengkap
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->nama }}
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Tempat Lahir
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->tempat_lahir }}
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Tanggal Lahir
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Jenis Kelamin
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->jenis_kelamin }}
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            No. HP
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->no_hp ?? '-' }}
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Pekerjaan
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->pekerjaan ?? '-' }}
                        </div>

                    </div>


                    <div class="detail-item full">

                        <div class="detail-label">
                            Alamat
                        </div>

                        <div class="detail-value">
                            {{ $penduduk->alamat }}
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>