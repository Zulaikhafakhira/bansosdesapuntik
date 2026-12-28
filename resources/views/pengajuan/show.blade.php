<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengajuan - Bansos Desa</title>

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
        }

        .user {
            font-size: 14px;
            color: #555;
        }

        .main {
            padding: 30px;
        }

        .page-title {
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

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            max-width: 850px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .detail {
            display: grid;
            grid-template-columns: 200px 1fr;
            border-bottom: 1px solid #eee;
            padding: 14px 0;
        }

        .detail:last-child {
            border-bottom: none;
        }

        .label {
            color: #777;
            font-size: 14px;
        }

        .value {
            font-size: 14px;
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .diajukan {
            background: #e8f1ff;
            color: #2563eb;
        }

        .diproses {
            background: #fff4d6;
            color: #a16207;
        }

        .diterima {
            background: #dff5ea;
            color: #087f5b;
        }

        .ditolak {
            background: #ffe5e5;
            color: #dc2626;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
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

        .btn-secondary {
            background: #e9eceb;
            color: #555;
        }
    </style>
</head>

<body>

<div class="layout">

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

            <a href="{{ route('kriteria.index') }}">
                📋 Kriteria
            </a>

            <div class="menu-title">DATA BANTUAN</div>

            <a href="{{ route('penerima-bantuan.index') }}">
                🤝 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}" class="active">
                📝 Pengajuan Bantuan
            </a>

            <div class="menu-title">AKUN</div>

            <a href="#">👤 Akun Masyarakat</a>
            <a href="#">👨‍💼 Akun Petugas</a>

            <div class="menu-title">LAPORAN</div>

            <a href="#">📊 Laporan</a>

            <div class="menu-title">AKUN SAYA</div>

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


    <div class="content">

        <header class="header">

            <h1>Detail Pengajuan</h1>

            <div class="user">
                👤 {{ auth()->user()->name ?? 'Administrator' }}
            </div>

        </header>


        <main class="main">

            <div class="page-title">

                <h2>Detail Pengajuan Bantuan</h2>

                <p>
                    Informasi lengkap pengajuan bantuan.
                </p>

            </div>


            <div class="card">

                <div class="detail">

                    <div class="label">
                        Nama Penduduk
                    </div>

                    <div class="value">
                        {{ $pengajuan->penduduk->nama ?? '-' }}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        NIK
                    </div>

                    <div class="value">
                        {{ $pengajuan->penduduk->nik ?? '-' }}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Jenis Bantuan
                    </div>

                    <div class="value">
                        {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Tanggal Pengajuan
                    </div>

                    <div class="value">

                        {{ $pengajuan->tanggal_pengajuan
                            ? $pengajuan->tanggal_pengajuan->format('d F Y')
                            : '-' }}

                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Status
                    </div>

                    <div class="value">

                        @if($pengajuan->status === 'Diajukan')

                            <span class="badge diajukan">
                                Diajukan
                            </span>

                        @elseif($pengajuan->status === 'Diproses')

                            <span class="badge diproses">
                                Diproses
                            </span>

                        @elseif($pengajuan->status === 'Diterima')

                            <span class="badge diterima">
                                Diterima
                            </span>

                        @else

                            <span class="badge ditolak">
                                Ditolak
                            </span>

                        @endif

                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Alasan
                    </div>

                    <div class="value">
                        {{ $pengajuan->alasan ?: '-' }}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Keterangan
                    </div>

                    <div class="value">
                        {{ $pengajuan->keterangan ?: '-' }}
                    </div>

                </div>


                <div class="actions">

                    <a href="{{ route('pengajuan.edit', $pengajuan) }}"
                       class="btn btn-primary">
                        ✏️ Edit
                    </a>

                    <a href="{{ route('pengajuan.index') }}"
                       class="btn btn-secondary">
                        ← Kembali
                    </a>

                </div>

            </div>

        </main>

    </div>

</div>

</body>
</html>