<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengajuan - Petugas</title>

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
            gap: 12px;
            align-items: center;
            padding: 5px 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: white;
            border-radius: 10px;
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
            background: white;
            max-width: 900px;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .row {
            display: grid;
            grid-template-columns: 220px 1fr;
            padding: 15px 0;
            border-bottom: 1px solid #edf1ef;
        }

        .row:last-child {
            border-bottom: none;
        }

        .label {
            color: #71807b;
            font-size: 13px;
        }

        .value {
            font-size: 14px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
        }

        .diajukan {
            background: #e8f0ff;
            color: #3568d4;
        }

        .diproses {
            background: #fff4dc;
            color: #b77900;
        }

        .diterima {
            background: #e4f7ed;
            color: #087f5b;
        }

        .ditolak {
            background: #ffe8e8;
            color: #d64545;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .back {
            background: #e9eeec;
            color: #45534e;
        }

        .edit {
            background: #087f5b;
            color: white;
        }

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

        <a href="{{ route('petugas.penerima-bantuan.index') }}">
            🤝 Penerima Bantuan
        </a>

        <a
            href="{{ route('petugas.pengajuan.index') }}"
            class="active"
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

        <h1>
            Detail Pengajuan
        </h1>

        <span>
            👤 {{ auth()->user()->name }}
        </span>

    </header>



    <section class="page">


        <div class="page-title">

            <h2>
                Detail Pengajuan Bantuan
            </h2>

            <p>
                Informasi lengkap pengajuan bantuan.
            </p>

        </div>



        <div class="card">


            <div class="row">

                <div class="label">
                    Penduduk
                </div>

                <div class="value">

                    {{ $pengajuan->penduduk->nama ?? '-' }}

                    <br>

                    <small style="color:#71807b;font-weight:normal;">
                        NIK:
                        {{ $pengajuan->penduduk->nik ?? '-' }}
                    </small>

                </div>

            </div>


            <div class="row">

                <div class="label">
                    Jenis Bantuan
                </div>

                <div class="value">
                    {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    Tanggal Pengajuan
                </div>

                <div class="value">
                    {{ $pengajuan->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    Status
                </div>

                <div>

                    @php

                        $statusClass = match($pengajuan->status) {

                            'Diajukan' => 'diajukan',

                            'Diproses' => 'diproses',

                            'Diterima' => 'diterima',

                            'Ditolak' => 'ditolak',

                            default => 'diajukan'

                        };

                    @endphp


                    <span class="status {{ $statusClass }}">
                        {{ $pengajuan->status }}
                    </span>

                </div>

            </div>


            <div class="row">

                <div class="label">
                    Alasan
                </div>

                <div class="value">
                    {{ $pengajuan->alasan ?: '-' }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    Keterangan
                </div>

                <div class="value">
                    {{ $pengajuan->keterangan ?: '-' }}
                </div>

            </div>



            <div class="buttons">

                <a
                    href="{{ route('petugas.pengajuan.index') }}"
                    class="btn back"
                >
                    ← Kembali
                </a>

                <a
                    href="{{ route('petugas.pengajuan.edit', $pengajuan) }}"
                    class="btn edit"
                >
                    Edit Pengajuan
                </a>

            </div>


        </div>


    </section>

</main>


</body>

</html>