<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Jenis Bantuan - Bansos Desa</title>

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

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #087f5b;
            color: white;
            padding: 25px 15px;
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
            margin-top: 3px;
        }

        .menu-title {
            font-size: 11px;
            opacity: .65;
            margin: 20px 10px 8px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 14px;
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
            font-size: 20px;
            color: #222;
        }

        .user {
            font-size: 14px;
            color: #666;
        }

        .main {
            padding: 30px;
        }

        .page-title {
            margin-bottom: 20px;
        }

        .page-title h2 {
            font-size: 22px;
            color: #222;
        }

        .page-title p {
            margin-top: 5px;
            color: #777;
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            max-width: 850px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
            color: #444;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #087f5b;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 17px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        .btn-secondary {
            background: #eee;
            color: #555;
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

        <a href="{{ route('admin.dashboard') }}">
            🏠 Dashboard
        </a>

        <div class="menu-title">DATA MASTER</div>

        <a href="{{ route('penduduk.index') }}">
            👥 Data Penduduk
        </a>

        <a href="{{ route('jenis-bantuan.index') }}" class="active">
            🎁 Jenis Bantuan
        </a>

        <a href="#">
            📋 Kriteria
        </a>

        <div class="menu-title">DATA BANTUAN</div>

        <a href="#">
            📦 Penerima Bantuan
        </a>

        <a href="#">
            📝 Pengajuan Bantuan
        </a>

        <div class="menu-title">AKUN</div>

        <a href="#">
            👤 Akun Masyarakat
        </a>

        <a href="#">
            👨‍💼 Akun Petugas
        </a>

        <div class="menu-title">LAPORAN</div>

        <a href="#">
            📊 Laporan
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top:10px;">
            @csrf

            <button type="submit"
                    style="width:100%; border:0; background:transparent; color:white; text-align:left; padding:12px 14px; cursor:pointer; font-size:14px;">
                🚪 Keluar
            </button>
        </form>

    </nav>

</aside>


<div class="content">

    <header class="header">
        <h1>Jenis Bantuan</h1>

        <div class="user">
            {{ auth()->user()->name ?? 'Administrator' }}
        </div>
    </header>


    <main class="main">

        <div class="page-title">
            <h2>Tambah Jenis Bantuan</h2>
            <p>Tambahkan data bantuan sosial baru.</p>
        </div>


        <div class="card">

            <form action="{{ route('jenis-bantuan.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="nama_bantuan">
                        Nama Bantuan
                    </label>

                    <input
                        type="text"
                        id="nama_bantuan"
                        name="nama_bantuan"
                        value="{{ old('nama_bantuan') }}"
                        placeholder="Contoh: BLT Dana Desa"
                        required
                    >

                    @error('nama_bantuan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="deskripsi">
                        Deskripsi
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        placeholder="Masukkan deskripsi bantuan">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="nominal">
                        Nominal Bantuan
                    </label>

                    <input
                        type="number"
                        id="nominal"
                        name="nominal"
                        value="{{ old('nominal') }}"
                        placeholder="Contoh: 600000"
                        min="0"
                    >

                    @error('nominal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="status">
                        Status
                    </label>

                    <select id="status" name="status" required>

                        <option value="">-- Pilih Status --</option>

                        <option value="Aktif"
                            {{ old('status') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="buttons">

                    <a href="{{ route('jenis-bantuan.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Simpan Bantuan
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>