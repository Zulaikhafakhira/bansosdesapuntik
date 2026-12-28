<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengajuan - Bansos Desa</title>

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
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            max-width: 850px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        .required {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d8dedb;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            font-family: inherit;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #087f5b;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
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
            cursor: pointer;
            padding: 11px 18px;
            border-radius: 7px;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #056b4d;
        }

        .btn-secondary {
            background: #e9eceb;
            color: #555;
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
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


    {{-- CONTENT --}}
    <div class="content">

        <header class="header">

            <h1>Tambah Pengajuan Bantuan</h1>

            <div class="user">
                👤 {{ auth()->user()->name ?? 'Administrator' }}
            </div>

        </header>


        <main class="main">

            <div class="page-title">

                <h2>Form Pengajuan Bantuan</h2>

                <p>
                    Tambahkan data pengajuan bantuan masyarakat.
                </p>

            </div>


            <div class="card">

                <form action="{{ route('pengajuan.store') }}" method="POST">

                    @csrf


                    {{-- PENDUDUK --}}
                    <div class="form-group">

                        <label>
                            Penduduk <span class="required">*</span>
                        </label>

                        <select name="penduduk_id" required>

                            <option value="">
                                -- Pilih Penduduk --
                            </option>

                            @foreach($penduduks as $penduduk)

                                <option value="{{ $penduduk->id }}"
                                    {{ old('penduduk_id') == $penduduk->id ? 'selected' : '' }}>

                                    {{ $penduduk->nama }}
                                    - {{ $penduduk->nik }}

                                </option>

                            @endforeach

                        </select>

                        @error('penduduk_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- JENIS BANTUAN --}}
                    <div class="form-group">

                        <label>
                            Jenis Bantuan <span class="required">*</span>
                        </label>

                        <select name="jenis_bantuan_id" required>

                            <option value="">
                                -- Pilih Jenis Bantuan --
                            </option>

                            @foreach($jenisBantuans as $jenisBantuan)

                                <option value="{{ $jenisBantuan->id }}"
                                    {{ old('jenis_bantuan_id') == $jenisBantuan->id ? 'selected' : '' }}>

                                    {{ $jenisBantuan->nama_bantuan }}

                                    @if($jenisBantuan->nominal)
                                        - Rp {{ number_format($jenisBantuan->nominal, 0, ',', '.') }}
                                    @endif

                                </option>

                            @endforeach

                        </select>

                        @error('jenis_bantuan_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- TANGGAL --}}
                    <div class="form-group">

                        <label>
                            Tanggal Pengajuan <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal_pengajuan"
                            value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                            required
                        >

                        @error('tanggal_pengajuan')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- STATUS --}}
                    <div class="form-group">

                        <label>
                            Status <span class="required">*</span>
                        </label>

                        <select name="status" required>

                            <option value="Diajukan"
                                {{ old('status', 'Diajukan') == 'Diajukan' ? 'selected' : '' }}>
                                Diajukan
                            </option>

                            <option value="Diproses"
                                {{ old('status') == 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="Diterima"
                                {{ old('status') == 'Diterima' ? 'selected' : '' }}>
                                Diterima
                            </option>

                            <option value="Ditolak"
                                {{ old('status') == 'Ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>

                        @error('status')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- ALASAN --}}
                    <div class="form-group">

                        <label>
                            Alasan Pengajuan
                        </label>

                        <textarea
                            name="alasan"
                            placeholder="Tuliskan alasan pengajuan bantuan..."
                        >{{ old('alasan') }}</textarea>

                        @error('alasan')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- KETERANGAN --}}
                    <div class="form-group">

                        <label>
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            placeholder="Tambahkan keterangan jika diperlukan..."
                        >{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- BUTTON --}}
                    <div class="actions">

                        <button type="submit" class="btn btn-primary">
                            💾 Simpan Pengajuan
                        </button>

                        <a href="{{ route('pengajuan.index') }}"
                           class="btn btn-secondary">
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

</body>
</html>