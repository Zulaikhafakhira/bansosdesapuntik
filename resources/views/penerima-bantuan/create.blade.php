
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penerima Bantuan | Bansos Desa</title>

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
            margin-top: 4px;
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
            font-size: 13px;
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #eee;
        }

        .header h1 {
            font-size: 19px;
        }

        .main {
            padding: 30px;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h2 {
            font-size: 23px;
        }

        .page-title p {
            color: #888;
            font-size: 13px;
            margin-top: 7px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            max-width: 850px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 13px;
            font-family: Arial, sans-serif;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #087f5b;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
        }

        .required {
            color: red;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-save {
            background: #087f5b;
            color: white;
        }

        .btn-back {
            background: #eee;
            color: #555;
        }

        .alert {
            background: #fbe4e4;
            color: #c0392b;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand > div:last-child,
            .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
            }

            .content {
                margin-left: 70px;
            }

            .main {
                padding: 15px;
            }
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

        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>

        <div class="menu-title">DATA MASTER</div>

        <a href="{{ route('penduduk.index') }}">👥 Data Penduduk</a>

        <a href="{{ route('jenis-bantuan.index') }}">🎁 Jenis Bantuan</a>

        <div class="menu-title">DATA BANTUAN</div>

        <a href="{{ route('penerima-bantuan.index') }}" class="active">
            📦 Penerima Bantuan
        </a>

        <a href="{{ route('pengajuan.index') }}">📝 Pengajuan Bantuan</a>

    </nav>

</aside>

<div class="content">

    <header class="header">
        <h1>Tambah Penerima Bantuan</h1>

        <div>
            {{ auth()->user()->name ?? 'Administrator' }}
        </div>
    </header>

    <main class="main">

        <div class="page-title">
            <h2>Form Tambah Penerima</h2>
            <p>Masukkan data masyarakat yang menerima bantuan sosial.</p>
        </div>

        <div class="card">

            @if($errors->any())
                <div class="alert">
                    <strong>Periksa kembali data yang dimasukkan.</strong>
                    <ul style="margin:8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('penerima-bantuan.store') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label>
                        Nama Penduduk <span class="required">*</span>
                    </label>

                    <select name="penduduk_id" required>
                        <option value="">-- Pilih Penduduk --</option>

                        @foreach($penduduk as $item)
                            <option value="{{ $item->id }}"
                                {{ old('penduduk_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nik }} - {{ $item->nama }}
                            </option>
                        @endforeach

                    </select>

                    @error('penduduk_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label>
                        Jenis Bantuan <span class="required">*</span>
                    </label>

                    <select name="jenis_bantuan_id" required>
                        <option value="">-- Pilih Jenis Bantuan --</option>

                        @foreach($jenisBantuan as $jenis)
                            <option value="{{ $jenis->id }}"
                                {{ old('jenis_bantuan_id') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->nama_bantuan }}
                            </option>
                        @endforeach

                    </select>

                    @error('jenis_bantuan_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label>
                        Tanggal Terima <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal_terima"
                        value="{{ old('tanggal_terima') }}"
                        required
                    >

                    @error('tanggal_terima')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label>
                        Status Penerimaan <span class="required">*</span>
                    </label>

                    <select name="status" required>

                        <option value="">-- Pilih Status --</option>

                        <option value="Menunggu"
                            {{ old('status') == 'Menunggu' ? 'selected' : '' }}>
                            Menunggu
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
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Keterangan</label>

                    <textarea
                        name="keterangan"
                        placeholder="Masukkan keterangan tambahan jika ada..."
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="buttons">

                    <button type="submit" class="btn btn-save">
                        💾 Simpan Data
                    </button>

                    <a href="{{ route('penerima-bantuan.index') }}"
                       class="btn btn-back">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
