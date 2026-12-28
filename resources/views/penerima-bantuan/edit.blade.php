<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penerima Bantuan - Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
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
            padding: 22px 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: white;
            color: #087f5b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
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
            margin: 20px 12px 8px;
            font-weight: bold;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #056b4d;
        }

        .main {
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
            font-size: 21px;
        }

        .content {
            padding: 30px;
        }

        .breadcrumb {
            font-size: 14px;
            color: #777;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #087f5b;
            text-decoration: none;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            max-width: 850px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .card-title {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d8d8d8;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        .form-control:focus {
            border-color: #087f5b;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        .btn-secondary {
            background: #e9ecef;
            color: #333;
        }

        .btn-secondary:hover {
            background: #ddd;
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

        <a href="{{ route('jenis-bantuan.index') }}">
            📦 Jenis Bantuan
        </a>

        <div class="menu-title">DATA BANTUAN</div>

        <a href="{{ route('penerima-bantuan.index') }}" class="active">
            🎁 Penerima Bantuan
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
                    style="width:100%; text-align:left; background:none; border:none; color:white; padding:11px 12px; cursor:pointer; font-size:14px;">
                🚪 Keluar
            </button>
        </form>

    </nav>

</aside>


<main class="main">

    <header class="header">
        <h1>Edit Penerima Bantuan</h1>

        <div>
            {{ auth()->user()->name }}
        </div>
    </header>


    <section class="content">

        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &nbsp;/&nbsp;
            <a href="{{ route('penerima-bantuan.index') }}">
                Penerima Bantuan
            </a>
            &nbsp;/&nbsp;
            Edit
        </div>


        <div class="card">

            <div class="card-title">
                Form Edit Penerima Bantuan
            </div>

            <form action="{{ route('penerima-bantuan.update', $penerimaBantuan) }}"
                  method="POST">

                @csrf
                @method('PUT')


                <div class="form-group">

                    <label for="penduduk_id">
                        Penduduk
                    </label>

                    <select name="penduduk_id"
                            id="penduduk_id"
                            class="form-control"
                            required>

                        <option value="">-- Pilih Penduduk --</option>

                        @foreach($penduduks as $penduduk)

                            <option value="{{ $penduduk->id }}"
                                {{ old('penduduk_id', $penerimaBantuan->penduduk_id) == $penduduk->id ? 'selected' : '' }}>

                                {{ $penduduk->nik }} - {{ $penduduk->nama }}

                            </option>

                        @endforeach

                    </select>

                    @error('penduduk_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="jenis_bantuan_id">
                        Jenis Bantuan
                    </label>

                    <select name="jenis_bantuan_id"
                            id="jenis_bantuan_id"
                            class="form-control"
                            required>

                        <option value="">-- Pilih Jenis Bantuan --</option>

                        @foreach($jenisBantuans as $jenisBantuan)

                            <option value="{{ $jenisBantuan->id }}"
                                {{ old('jenis_bantuan_id', $penerimaBantuan->jenis_bantuan_id) == $jenisBantuan->id ? 'selected' : '' }}>

                                {{ $jenisBantuan->nama_bantuan }}

                            </option>

                        @endforeach

                    </select>

                    @error('jenis_bantuan_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="tanggal_terima">
                        Tanggal Terima
                    </label>

                    <input type="date"
                           name="tanggal_terima"
                           id="tanggal_terima"
                           class="form-control"
                           value="{{ old('tanggal_terima', optional($penerimaBantuan->tanggal_terima)->format('Y-m-d')) }}">

                    @error('tanggal_terima')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="status">
                        Status
                    </label>

                    <select name="status"
                            id="status"
                            class="form-control"
                            required>

                        <option value="Menunggu"
                            {{ old('status', $penerimaBantuan->status) == 'Menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="Diterima"
                            {{ old('status', $penerimaBantuan->status) == 'Diterima' ? 'selected' : '' }}>
                            Diterima
                        </option>

                        <option value="Ditolak"
                            {{ old('status', $penerimaBantuan->status) == 'Ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="keterangan">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control"
                              placeholder="Masukkan keterangan">{{ old('keterangan', $penerimaBantuan->keterangan) }}</textarea>

                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="actions">

                    <a href="{{ route('penerima-bantuan.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        💾 Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </section>

</main>

</body>
</html>