<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Penduduk - Bansos Desa</title>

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

        /* SIDEBAR */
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

        /* MAIN */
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

        /* CONTENT */
        .content {
            padding: 30px;
        }

        .page-header {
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

        .form-card {
            background: white;
            border: 1px solid #e7eeeb;
            border-radius: 12px;
            padding: 28px;
            max-width: 1000px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #34413c;
        }

        .required {
            color: #d64545;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d9e2de;
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 13px;
            color: #26332f;
            background: white;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #087f5b;
            box-shadow: 0 0 0 3px rgba(8,127,91,.08);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #d64545;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #edf1ef;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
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

        .btn-secondary:hover {
            background: #e1e7e4;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                width: calc(100% - 210px);
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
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

            <a href="#">
                🎁 Jenis Bantuan
            </a>

            <a href="#">
                ✓ Kriteria
            </a>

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


    <!-- MAIN -->
    <main class="main">

        <!-- HEADER -->
        <header class="header">

            <div>
                <h1>Tambah Penduduk</h1>
                <p>Tambahkan data penduduk baru</p>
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


        <!-- CONTENT -->
        <section class="content">

            <div class="page-header">

                <h2>Form Tambah Penduduk</h2>

                <p>
                    Isi data penduduk dengan lengkap dan benar.
                </p>

            </div>


            <div class="form-card">

                <form
                    action="{{ route('penduduk.store') }}"
                    method="POST">

                    @csrf

                    <div class="form-grid">

                        <!-- NIK -->
                        <div class="form-group">

                            <label for="nik">
                                NIK <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                value="{{ old('nik') }}"
                                maxlength="16"
                                placeholder="Masukkan NIK 16 digit">

                            @error('nik')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- NAMA -->
                        <div class="form-group">

                            <label for="nama">
                                Nama Lengkap <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap">

                            @error('nama')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- TEMPAT LAHIR -->
                        <div class="form-group">

                            <label for="tempat_lahir">
                                Tempat Lahir <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="tempat_lahir"
                                name="tempat_lahir"
                                value="{{ old('tempat_lahir') }}"
                                placeholder="Contoh: Banjarmasin">

                            @error('tempat_lahir')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- TANGGAL LAHIR -->
                        <div class="form-group">

                            <label for="tanggal_lahir">
                                Tanggal Lahir <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                id="tanggal_lahir"
                                name="tanggal_lahir"
                                value="{{ old('tanggal_lahir') }}">

                            @error('tanggal_lahir')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- JENIS KELAMIN -->
                        <div class="form-group">

                            <label for="jenis_kelamin">
                                Jenis Kelamin <span class="required">*</span>
                            </label>

                            <select
                                id="jenis_kelamin"
                                name="jenis_kelamin">

                                <option value="">
                                    -- Pilih Jenis Kelamin --
                                </option>

                                <option
                                    value="Laki-laki"
                                    {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option
                                    value="Perempuan"
                                    {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>

                            @error('jenis_kelamin')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- NO HP -->
                        <div class="form-group">

                            <label for="no_hp">
                                No. HP
                            </label>

                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp') }}"
                                placeholder="Contoh: 081234567890">

                            @error('no_hp')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- PEKERJAAN -->
                        <div class="form-group">

                            <label for="pekerjaan">
                                Pekerjaan
                            </label>

                            <input
                                type="text"
                                id="pekerjaan"
                                name="pekerjaan"
                                value="{{ old('pekerjaan') }}"
                                placeholder="Contoh: Petani">

                            @error('pekerjaan')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- ALAMAT -->
                        <div class="form-group full">

                            <label for="alamat">
                                Alamat <span class="required">*</span>
                            </label>

                            <textarea
                                id="alamat"
                                name="alamat"
                                placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

                            @error('alamat')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <!-- BUTTON -->
                    <div class="form-actions">

                        <a
                            href="{{ route('penduduk.index') }}"
                            class="btn btn-secondary">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary">
                            Simpan Data
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>