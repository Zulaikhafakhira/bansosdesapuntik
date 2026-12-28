<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajukan Bantuan - Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #20333b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 315px;
            background: linear-gradient(180deg, #087f5b, #056b4d);
            color: white;
            padding: 25px 20px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,.18);
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 56px;
            height: 56px;
            background: rgba(255,255,255,.14);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .brand h2 {
            margin: 0;
            font-size: 23px;
        }

        .brand p {
            margin: 5px 0 0;
            font-size: 14px;
            opacity: .8;
        }

        .menu-title {
            font-size: 14px;
            letter-spacing: 1px;
            opacity: .7;
            margin: 25px 13px 10px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.15);
        }

        .main {
            margin-left: 315px;
            width: calc(100% - 315px);
        }

        .topbar {
            height: 95px;
            background: white;
            border-bottom: 1px solid #e5e9e7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 28px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background: #e5f5ef;
            color: #087f5b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
        }

        .profile strong {
            display: block;
        }

        .profile span {
            color: #8a9995;
            font-size: 14px;
        }

        .content {
            padding: 40px;
        }

        .breadcrumb {
            color: #81918d;
            margin-bottom: 12px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .heading h2 {
            margin: 0;
            font-size: 30px;
        }

        .heading p {
            margin: 7px 0 0;
            color: #82908d;
        }

        .card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e1e8e5;
            padding: 32px;
        }

        .info {
            background: #edf8f4;
            border-left: 6px solid #087f5b;
            padding: 17px 20px;
            border-radius: 8px;
            margin-bottom: 28px;
            color: #38514a;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .required {
            color: #dc3545;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d9e1de;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 15px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #087f5b;
        }

        input[readonly] {
            background: #f5f7f6;
            color: #65746f;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .section-title {
            font-size: 21px;
            margin: 32px 0 8px;
        }

        .section-description {
            color: #7c8c87;
            margin-bottom: 20px;
        }

        .criteria-box {
            border: 1px solid #e0e8e5;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 14px;
            background: #fbfcfc;
        }

        .criteria-name {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 7px;
        }

        .criteria-description {
            color: #7b8985;
            font-size: 14px;
            margin-bottom: 14px;
        }

        .criteria-box select,
        .criteria-box input {
            background: white;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e6ebe9;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            padding: 13px 22px;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-cancel {
            background: #edf0ef;
            color: #52605c;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-primary:hover {
            background: #066b4c;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 230px;
            }

            .main {
                margin-left: 230px;
                width: calc(100% - 230px);
            }

            .content {
                padding: 25px;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
            }

            .layout {
                display: block;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .topbar {
                padding: 20px;
            }

            .content {
                padding: 20px;
            }

            .heading {
                display: block;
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
                <p>Panel Masyarakat</p>
            </div>
        </div>

        <nav class="menu">

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('masyarakat.dashboard') }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('masyarakat.pengajuan.index') }}" class="active">
                📄 Pengajuan Bantuan
            </a>

            <a href="{{ route('masyarakat.status-pengajuan') }}">
                📋 Status Pengajuan
            </a>

            <div class="menu-title">AKUN</div>

            <a href="{{ route('masyarakat.profile') }}">
                👤 Profil Saya
            </a>

            <div class="menu-title">AKUN SAYA</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        style="
                            width:100%;
                            background:none;
                            border:0;
                            color:white;
                            text-align:left;
                            padding:15px;
                            border-radius:12px;
                            font-size:16px;
                            cursor:pointer;
                        ">
                    🚪 Keluar
                </button>
            </form>

        </nav>

    </aside>


    <main class="main">

        <header class="topbar">

            <h1>Ajukan Bantuan</h1>

            <div class="profile">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Masyarakat</span>
                </div>

            </div>

        </header>


        <section class="content">

            <div class="breadcrumb">
                Pengajuan Bantuan / Ajukan Bantuan
            </div>

            <div class="heading">

                <div>
                    <h2>Form Pengajuan Bantuan</h2>
                    <p>Lengkapi data pengajuan bantuan sosial Anda.</p>
                </div>

            </div>


            <div class="card">

                <div class="info">
                    Data identitas Anda diambil dari data penduduk yang
                    terdaftar pada sistem. Anda hanya perlu memilih jenis
                    bantuan, mengisi kriteria, dan alasan pengajuan.
                </div>


                <form action="{{ route('masyarakat.pengajuan.store') }}"
                      method="POST">

                    @csrf


                    {{-- DATA PENDUDUK --}}

                    <div class="form-group">

                        <label>Nama Penduduk</label>

                        <input
                            type="text"
                            value="{{ $penduduk->nama }}"
                            readonly
                        >

                    </div>


                    <div class="form-group">

                        <label>NIK</label>

                        <input
                            type="text"
                            value="{{ $penduduk->nik }}"
                            readonly
                        >

                    </div>


                    {{-- JENIS BANTUAN --}}

                    <div class="form-group">

                        <label>
                            Jenis Bantuan
                            <span class="required">*</span>
                        </label>

                        <select name="jenis_bantuan_id" required>

                            <option value="">
                                -- Pilih Jenis Bantuan --
                            </option>

                            @foreach($jenisBantuans as $jenis)

                                <option
                                    value="{{ $jenis->id }}"
                                    {{ old('jenis_bantuan_id') == $jenis->id ? 'selected' : '' }}
                                >
                                    {{ $jenis->nama_bantuan }}

                                    @if($jenis->nominal)
                                        - Rp {{ number_format($jenis->nominal, 0, ',', '.') }}
                                    @endif

                                </option>

                            @endforeach

                        </select>

                        @error('jenis_bantuan_id')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- TANGGAL --}}

                    <div class="form-group">

                        <label>
                            Tanggal Pengajuan
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal_pengajuan"
                            value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                            required
                        >

                        @error('tanggal_pengajuan')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- KRITERIA --}}

                    <h3 class="section-title">
                        Kriteria Calon Penerima
                    </h3>

                    <p class="section-description">
                        Isi kondisi Anda sesuai dengan keadaan sebenarnya.
                        Data ini akan diperiksa oleh petugas.
                    </p>


                    @foreach($kriterias as $kriteria)

                        <div class="criteria-box">

                            <div class="criteria-name">
                                {{ $kriteria->nama_kriteria }}
                            </div>

                            @if($kriteria->deskripsi)

                                <div class="criteria-description">
                                    {{ $kriteria->deskripsi }}
                                </div>

                            @endif


                            @if(strtolower($kriteria->nama_kriteria) === 'pekerjaan')

                                <input
                                    type="text"
                                    name="kriteria[{{ $kriteria->id }}]"
                                    value="{{ old('kriteria.' . $kriteria->id, $penduduk->pekerjaan) }}"
                                    placeholder="Masukkan pekerjaan Anda"
                                    required
                                >

                            @else

                                <select
                                    name="kriteria[{{ $kriteria->id }}]"
                                    required
                                >

                                    <option value="">
                                        -- Pilih Jawaban --
                                    </option>

                                    <option
                                        value="Ya"
                                        {{ old('kriteria.' . $kriteria->id) === 'Ya' ? 'selected' : '' }}
                                    >
                                        Ya
                                    </option>

                                    <option
                                        value="Tidak"
                                        {{ old('kriteria.' . $kriteria->id) === 'Tidak' ? 'selected' : '' }}
                                    >
                                        Tidak
                                    </option>

                                </select>

                            @endif

                            @error('kriteria.' . $kriteria->id)
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    @endforeach


                    {{-- ALASAN --}}

                    <div class="form-group">

                        <label>
                            Alasan Pengajuan
                            <span class="required">*</span>
                        </label>

                        <textarea
                            name="alasan"
                            placeholder="Jelaskan alasan Anda mengajukan bantuan..."
                            required
                        >{{ old('alasan') }}</textarea>

                        @error('alasan')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- KETERANGAN --}}

                    <div class="form-group">

                        <label>
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            placeholder="Keterangan tambahan jika diperlukan..."
                        >{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>


                    <div class="buttons">

                        <a
                            href="{{ route('masyarakat.pengajuan.index') }}"
                            class="btn btn-cancel"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Kirim Pengajuan
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>