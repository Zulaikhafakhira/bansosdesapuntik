<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penerima Bantuan - Bansos Desa</title>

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

        .detail-row {
            display: grid;
            grid-template-columns: 220px 1fr;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #555;
            font-size: 14px;
        }

        .value {
            font-size: 14px;
            color: #333;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .badge-diterima {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-ditolak {
            background: #f8d7da;
            color: #842029;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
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

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #bb2d3b;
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
            📦 Jenis Bantuan
        </a>


        <div class="menu-title">
            DATA BANTUAN
        </div>

        <a href="{{ route('penerima-bantuan.index') }}"
           class="active">
            🎁 Penerima Bantuan
        </a>


        <div class="menu-title">
            AKUN
        </div>

        <a href="#">
            👤 Akun Masyarakat
        </a>

        <a href="#">
            👨‍💼 Akun Petugas
        </a>


        <div class="menu-title">
            LAPORAN
        </div>

        <a href="#">
            📊 Laporan
        </a>


        <div class="menu-title">
            AKUN SAYA
        </div>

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

        <h1>
            Detail Penerima Bantuan
        </h1>

        <div>
            {{ auth()->user()->name }}
        </div>

    </header>


    <section class="content">

        <div class="breadcrumb">

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            &nbsp;/&nbsp;

            <a href="{{ route('penerima-bantuan.index') }}">
                Penerima Bantuan
            </a>

            &nbsp;/&nbsp;

            Detail

        </div>


        <div class="card">

            <div class="card-title">
                Informasi Penerima Bantuan
            </div>


            <div class="detail-row">

                <div class="label">
                    NIK
                </div>

                <div class="value">
                    {{ $penerimaBantuan->penduduk->nik ?? '-' }}
                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Nama Penduduk
                </div>

                <div class="value">
                    {{ $penerimaBantuan->penduduk->nama ?? '-' }}
                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Jenis Bantuan
                </div>

                <div class="value">
                    {{ $penerimaBantuan->jenisBantuan->nama_bantuan ?? '-' }}
                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Tanggal Terima
                </div>

                <div class="value">

                    @if($penerimaBantuan->tanggal_terima)

                        {{ $penerimaBantuan->tanggal_terima->format('d-m-Y') }}

                    @else

                        -

                    @endif

                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Status
                </div>

                <div class="value">

                    @if($penerimaBantuan->status === 'Diterima')

                        <span class="badge badge-diterima">
                            Diterima
                        </span>

                    @elseif($penerimaBantuan->status === 'Ditolak')

                        <span class="badge badge-ditolak">
                            Ditolak
                        </span>

                    @else

                        <span class="badge badge-menunggu">
                            Menunggu
                        </span>

                    @endif

                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Keterangan
                </div>

                <div class="value">
                    {{ $penerimaBantuan->keterangan ?: '-' }}
                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Dibuat
                </div>

                <div class="value">

                    {{ $penerimaBantuan->created_at
                        ? $penerimaBantuan->created_at->format('d-m-Y H:i')
                        : '-' }}

                </div>

            </div>


            <div class="detail-row">

                <div class="label">
                    Terakhir Diperbarui
                </div>

                <div class="value">

                    {{ $penerimaBantuan->updated_at
                        ? $penerimaBantuan->updated_at->format('d-m-Y H:i')
                        : '-' }}

                </div>

            </div>


            <div class="actions">

                <a href="{{ route('penerima-bantuan.index') }}"
                   class="btn btn-secondary">
                    ← Kembali
                </a>

                <a href="{{ route('penerima-bantuan.edit', $penerimaBantuan) }}"
                   class="btn btn-primary">
                    ✏️ Edit
                </a>


                <form action="{{ route('penerima-bantuan.destroy', $penerimaBantuan) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger">
                        🗑 Hapus
                    </button>

                </form>

            </div>

        </div>

    </section>

</main>

</body>
</html>