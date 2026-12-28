<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Jenis Bantuan - Bansos Desa</title>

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

        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            width: 220px;
            color: #777;
            font-size: 13px;
        }

        .detail-value {
            flex: 1;
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-active {
            background: #dff6ec;
            color: #087f5b;
        }

        .badge-inactive {
            background: #fbe4e4;
            color: #c0392b;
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

        .btn-delete {
            background: #fbe4e4;
            color: #c0392b;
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

            <h2>Detail Jenis Bantuan</h2>

            <p>
                Informasi lengkap jenis bantuan sosial.
            </p>

        </div>


        <div class="card">

            <div class="detail-row">

                <div class="detail-label">
                    Nama Bantuan
                </div>

                <div class="detail-value">
                    {{ $jenisBantuan->nama_bantuan }}
                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Deskripsi
                </div>

                <div class="detail-value">
                    {{ $jenisBantuan->deskripsi ?: '-' }}
                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Nominal Bantuan
                </div>

                <div class="detail-value">

                    @if($jenisBantuan->nominal !== null)

                        Rp {{ number_format($jenisBantuan->nominal, 0, ',', '.') }}

                    @else

                        -

                    @endif

                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Status
                </div>

                <div class="detail-value">

                    @if($jenisBantuan->status === 'Aktif')

                        <span class="badge badge-active">
                            Aktif
                        </span>

                    @else

                        <span class="badge badge-inactive">
                            Tidak Aktif
                        </span>

                    @endif

                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Dibuat
                </div>

                <div class="detail-value">
                    {{ $jenisBantuan->created_at?->format('d-m-Y H:i') ?? '-' }}
                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Terakhir Diperbarui
                </div>

                <div class="detail-value">
                    {{ $jenisBantuan->updated_at?->format('d-m-Y H:i') ?? '-' }}
                </div>

            </div>


            <div class="buttons">

                <a href="{{ route('jenis-bantuan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <a href="{{ route('jenis-bantuan.edit', $jenisBantuan) }}"
                   class="btn btn-primary">
                    Edit Bantuan
                </a>

                <form action="{{ route('jenis-bantuan.destroy', $jenisBantuan) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus jenis bantuan ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-delete">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </main>

</div>

</body>
</html>