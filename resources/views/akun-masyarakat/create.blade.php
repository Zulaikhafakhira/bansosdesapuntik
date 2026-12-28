<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Akun Masyarakat - Bansos Desa</title>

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

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #087f5b;
            color: white;
            padding: 22px 16px;
            position: fixed;
            inset: 0 auto 0 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,.15);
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
            font-size: 11px;
            opacity: .8;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 10px;
            letter-spacing: 1px;
            opacity: .65;
            margin: 20px 10px 8px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;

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
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 28px;
        }

        .header {
            background: white;
            padding: 20px 24px;

            border-radius: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #174d3b;
            font-size: 23px;
        }

        .header p {
            color: #718096;
            font-size: 14px;
            margin-top: 5px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;

            max-width: 800px;

            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
            color: #40534c;
        }

        input {
            width: 100%;
            padding: 11px 13px;

            border: 1px solid #d8e0dd;
            border-radius: 7px;

            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #087f5b;
        }

        .error {
            color: #c53030;
            font-size: 12px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 7px;

            border: none;
            cursor: pointer;

            text-decoration: none;
            font-size: 13px;
        }

        .btn-save {
            background: #087f5b;
            color: white;
        }

        .btn-back {
            background: #edf2f0;
            color: #40534c;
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
                🤝 Penerima Bantuan
            </a>

            <a href="{{ route('pengajuan.index') }}">
                📝 Pengajuan Bantuan
            </a>


            <div class="menu-title">
                AKUN
            </div>

            <a href="{{ route('akun-masyarakat.index') }}"
               class="active">
                👨‍👩‍👧 Akun Masyarakat
            </a>

            <a href="{{ route('akun-petugas.index') }}">
                👮 Akun Petugas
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

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                    style="
                        width:100%;
                        border:0;
                        background:none;
                        color:white;
                        text-align:left;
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


    <main class="content">

        <div class="header">

            <h1>
                Tambah Akun Masyarakat
            </h1>

            <p>
                Buat akun baru untuk masyarakat
            </p>

        </div>


        <div class="card">

            <form
                action="{{ route('akun-masyarakat.store') }}"
                method="POST">

                @csrf


                <div class="form-group">

                    <label>
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap">

                    @error('name')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username">

                    @error('username')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email">

                    @error('email')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter">

                    @error('password')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password">

                </div>


                <div class="actions">

                    <a
                        href="{{ route('akun-masyarakat.index') }}"
                        class="btn btn-back">

                        ← Kembali

                    </a>


                    <button
                        type="submit"
                        class="btn btn-save">

                        + Simpan Akun

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>

</html>