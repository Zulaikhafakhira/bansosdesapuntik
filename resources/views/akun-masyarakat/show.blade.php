<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Akun Masyarakat</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: linear-gradient(180deg, #006b57, #004b3e);
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            padding: 22px 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand h2 {
            font-size: 17px;
            margin: 0;
        }

        .brand p {
            font-size: 11px;
            margin: 4px 0 0;
            opacity: .75;
        }

        .menu-title {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            opacity: .55;
            margin: 20px 10px 8px;
        }

        .menu a {
            display: block;
            color: rgba(255,255,255,.82);
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e9e7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 20px;
            margin: 0;
        }

        .content {
            padding: 30px;
        }

        .card {
            background: white;
            border: 1px solid #e5e9e7;
            border-radius: 10px;
            padding: 25px;
            max-width: 850px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 22px;
            margin-bottom: 22px;
            border-bottom: 1px solid #edf0ef;
        }

        .avatar {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #e8f5f1;
            color: #087f5b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .profile h2 {
            margin: 0 0 5px;
            font-size: 20px;
        }

        .profile p {
            margin: 0;
            color: #78909c;
            font-size: 13px;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            background: #f8faf9;
            padding: 15px;
            border-radius: 8px;
        }

        .item label {
            display: block;
            color: #78909c;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .item strong {
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            padding: 10px 15px;
            margin-top: 25px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-back {
            background: #087f5b;
            color: white;
        }

        @media (max-width: 700px) {
            .info {
                grid-template-columns: 1fr;
            }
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
                👤 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}">
                📄 Pengajuan Bantuan
            </a>

            <div class="menu-title">
                AKUN
            </div>

            <a href="{{ route('akun-masyarakat.index') }}" class="active">
                👨‍👩‍👧 Akun Masyarakat
            </a>

            <a href="#">
                👨‍💼 Akun Petugas
            </a>

        </nav>

    </aside>


    <main class="main">

        <header class="topbar">

            <div>

                <h1>Detail Akun Masyarakat</h1>

                <small>
                    Sistem Informasi Pendataan Bantuan Sosial Desa
                </small>

            </div>

            <div>
                👤 {{ auth()->user()->name ?? 'Administrator' }}
            </div>

        </header>


        <section class="content">

            <div class="card">

                <div class="profile">

                    <div class="avatar">
                        👤
                    </div>

                    <div>

                        <h2>
                            {{ $user->name }}
                        </h2>

                        <p>
                            Akun Masyarakat
                        </p>

                    </div>

                </div>


                <div class="info">

                    <div class="item">

                        <label>
                            Nama Lengkap
                        </label>

                        <strong>
                            {{ $user->name }}
                        </strong>

                    </div>


                    <div class="item">

                        <label>
                            Username
                        </label>

                        <strong>
                            {{ $user->username ?? '-' }}
                        </strong>

                    </div>


                    <div class="item">

                        <label>
                            Email
                        </label>

                        <strong>
                            {{ $user->email }}
                        </strong>

                    </div>


                    <div class="item">

                        <label>
                            Role
                        </label>

                        <strong>
                            Masyarakat
                        </strong>

                    </div>


                    <div class="item">

                        <label>
                            Terdaftar
                        </label>

                        <strong>
                            {{ $user->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </strong>

                    </div>


                    <div class="item">

                        <label>
                            Terakhir diperbarui
                        </label>

                        <strong>
                            {{ $user->updated_at?->format('d-m-Y H:i') ?? '-' }}
                        </strong>

                    </div>

                </div>


                <a href="{{ route('akun-masyarakat.index') }}"
                   class="btn btn-back">

                    ← Kembali

                </a>

            </div>

        </section>

    </main>

</div>

</body>

</html>