<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Petugas - Bansos Desa</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: linear-gradient(
                180deg,
                #006b57,
                #004b3e
            );
            color: white;
            padding: 22px 16px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 17px;
            margin-bottom: 3px;
        }

        .brand p {
            font-size: 11px;
            opacity: .7;
        }

        .menu-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            opacity: .55;
            margin: 25px 10px 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 13px;
            margin-bottom: 5px;
            color: rgba(255,255,255,.82);
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,.1);
            color: white;
        }

        .menu a.active {
            background: rgba(255,255,255,.16);
            color: white;
            font-weight: 600;
        }

        .logout-form {
            margin-top: 25px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: rgba(255,255,255,.08);
            color: white;
            padding: 11px 13px;
            border-radius: 9px;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.15);
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e7ecea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 20px;
            color: #173c35;
        }

        .topbar p {
            margin-top: 4px;
            color: #84918d;
            font-size: 12px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #e3f4ef;
            color: #087f5b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .user-text strong {
            display: block;
            font-size: 13px;
        }

        .user-text span {
            font-size: 11px;
            color: #8a9692;
        }

        /* CONTENT */
        .content {
            padding: 28px 30px;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .page-header h2 {
            color: #173c35;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #7f8c88;
            font-size: 12px;
        }

        /* BUTTON */
        .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-export {
            background: #087f5b;
            color: white;
        }

        .btn-export:hover {
            background: #056b4d;
        }

        .btn-print {
            background: white;
            color: #40504b;
            border: 1px solid #dce5e2;
        }

        .btn-print:hover {
            background: #f7f9f8;
        }

        /* ALERT */
        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #e7f7f0;
            color: #16724f;
            border: 1px solid #c9ebdc;
        }

        .alert-error {
            background: #fff0f0;
            color: #a63b3b;
            border: 1px solid #f2cccc;
        }

        /* STAT */
        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e6ecea;
            border-radius: 12px;
            padding: 17px;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        .stat-label {
            color: #7d8985;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .stat-number {
            color: #183d35;
            font-size: 24px;
            font-weight: 700;
        }

        .stat-card.active {
            border-color: #a9d9cb;
        }

        /* FILTER */
        .filter-card {
            background: white;
            border: 1px solid #e6ecea;
            border-radius: 12px;
            padding: 17px;
            margin-bottom: 18px;
        }

        .filter-form {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 11px;
            font-weight: 600;
            color: #53625e;
        }

        .form-group select {
            min-width: 220px;
            height: 39px;
            border: 1px solid #dce5e2;
            border-radius: 8px;
            padding: 0 11px;
            font-family: inherit;
            font-size: 12px;
            color: #374540;
            background: white;
            outline: none;
        }

        .form-group select:focus {
            border-color: #087f5b;
        }

        .btn-filter {
            height: 39px;
            background: #087f5b;
            color: white;
        }

        .btn-reset {
            height: 39px;
            background: #f1f4f3;
            color: #53625e;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid #e6ecea;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        .table-header {
            padding: 17px 19px;
            border-bottom: 1px solid #edf1ef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            color: #183d35;
            font-size: 15px;
        }

        .table-header span {
            color: #8a9692;
            font-size: 11px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #f7f9f8;
            color: #66736f;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 12px 13px;
            border-bottom: 1px solid #e8eeeb;
            white-space: nowrap;
        }

        td {
            padding: 13px;
            font-size: 12px;
            border-bottom: 1px solid #edf1ef;
            color: #46534f;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fbfdfc;
        }

        .number {
            width: 45px;
            color: #88948f;
        }

        .name {
            font-weight: 600;
            color: #25443c;
        }

        .nik {
            font-family: monospace;
            font-size: 11px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-diajukan {
            background: #fff5d9;
            color: #96711a;
        }

        .badge-diproses {
            background: #e8f1ff;
            color: #376da8;
        }

        .badge-diterima {
            background: #e4f7ee;
            color: #20734f;
        }

        .badge-ditolak {
            background: #ffebeb;
            color: #a44242;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
            color: #8a9692;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .empty h4 {
            color: #53625e;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .empty p {
            font-size: 11px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #9aa5a1;
            font-size: 10px;
            padding: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 20px 18px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .page-header {
                flex-direction: column;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                height: auto;
                padding: 15px;
                gap: 12px;
                flex-direction: column;
                align-items: flex-start;
            }

            .user-info {
                display: none;
            }

            .content {
                padding: 18px 12px;
            }
        }

        /* PRINT */
        @media print {

            .sidebar,
            .topbar,
            .actions,
            .filter-card,
            .footer {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            .page-header {
                margin-bottom: 15px;
            }

            .stats {
                grid-template-columns: repeat(5, 1fr);
            }

            .table-card {
                border: none;
                box-shadow: none;
            }

            .table-header {
                padding-left: 0;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">

        <div class="brand-icon">
            🌿
        </div>

        <div>
            <h2>Bansos Desa</h2>
            <p>Panel Petugas</p>
        </div>

    </div>


    <nav class="menu">

        <div class="menu-title">
            MENU UTAMA
        </div>

        <a href="{{ route('petugas.dashboard') }}">
            🏠
            <span>Dashboard</span>
        </a>


        <div class="menu-title">
            DATA BANTUAN
        </div>

        <a href="{{ route('petugas.penerima-bantuan.index') }}">
            👥
            <span>Penerima Bantuan</span>
        </a>

        <a href="{{ route('petugas.pengajuan.index') }}">
            📝
            <span>Pengajuan Bantuan</span>
        </a>


        <div class="menu-title">
            LAPORAN
        </div>

        <a
            href="{{ route('petugas.laporan.index') }}"
            class="active"
        >
            📊
            <span>Laporan</span>
        </a>


        <div class="menu-title">
            AKUN
        </div>

        <form
            action="{{ route('logout') }}"
            method="POST"
            class="logout-form"
        >
            @csrf

            <button
                type="submit"
                class="logout-btn"
            >
                🚪
                Keluar
            </button>

        </form>

    </nav>

</aside>


<!-- MAIN -->
<main class="main">

    <!-- TOPBAR -->
    <header class="topbar">

        <div>
            <h1>Laporan Petugas</h1>
            <p>Sistem Informasi Bantuan Sosial Desa</p>
        </div>

        <div class="user-info">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
            </div>

            <div class="user-text">

                <strong>
                    {{ auth()->user()->name ?? 'Petugas' }}
                </strong>

                <span>
                    Petugas
                </span>

            </div>

        </div>

    </header>


    <!-- CONTENT -->
    <section class="content">

        <!-- HEADER -->
        <div class="page-header">

            <div>
                <h2>Laporan Pengajuan Bantuan</h2>

                <p>
                    Lihat dan cetak data pengajuan bantuan masyarakat.
                </p>
            </div>


            <div class="actions">

                <a
                    href="{{ route('petugas.laporan.export', request()->query()) }}"
                    class="btn btn-export"
                >
                    📥 Export Laporan
                </a>

                <button
                    type="button"
                    onclick="window.print()"
                    class="btn btn-print"
                >
                    🖨️ Cetak
                </button>

            </div>

        </div>


        <!-- SUCCESS -->
        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        <!-- ERROR -->
        @if(session('error'))

            <div class="alert alert-error">
                {{ session('error') }}
            </div>

        @endif


        <!-- STATISTICS -->
        <div class="stats">

            <div class="stat-card active">

                <div class="stat-label">
                    Total Pengajuan
                </div>

                <div class="stat-number">
                    {{ $jumlahPengajuan ?? 0 }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Diajukan
                </div>

                <div class="stat-number">
                    {{ $jumlahDiajukan ?? 0 }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Diproses
                </div>

                <div class="stat-number">
                    {{ $jumlahDiproses ?? 0 }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Diterima
                </div>

                <div class="stat-number">
                    {{ $jumlahDiterima ?? 0 }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Ditolak
                </div>

                <div class="stat-number">
                    {{ $jumlahDitolak ?? 0 }}
                </div>

            </div>

        </div>


        <!-- FILTER -->
        <div class="filter-card">

            <form
                action="{{ route('petugas.laporan.index') }}"
                method="GET"
                class="filter-form"
            >

                <div class="form-group">

                    <label for="status">
                        Filter Status Pengajuan
                    </label>

                    <select
                        name="status"
                        id="status"
                    >

                        <option value="Semua"
                            {{ ($status ?? 'Semua') === 'Semua' ? 'selected' : '' }}>
                            Semua Status
                        </option>

                        <option value="Diajukan"
                            {{ ($status ?? '') === 'Diajukan' ? 'selected' : '' }}>
                            Diajukan
                        </option>

                        <option value="Diproses"
                            {{ ($status ?? '') === 'Diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="Diterima"
                            {{ ($status ?? '') === 'Diterima' ? 'selected' : '' }}>
                            Diterima
                        </option>

                        <option value="Ditolak"
                            {{ ($status ?? '') === 'Ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="btn btn-filter"
                >
                    🔍 Tampilkan
                </button>


                <a
                    href="{{ route('petugas.laporan.index') }}"
                    class="btn-reset"
                >
                    Reset
                </a>

            </form>

        </div>


        <!-- TABLE -->
        <div class="table-card">

            <div class="table-header">

                <h3>
                    Data Pengajuan Bantuan
                </h3>

                <span>
                    {{ $pengajuans->count() }} data
                </span>

            </div>


            @if($pengajuans->count() > 0)

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>NIK</th>

                                <th>Nama Penduduk</th>

                                <th>Jenis Bantuan</th>

                                <th>Tanggal Pengajuan</th>

                                <th>Status</th>

                                <th>Alasan</th>

                                <th>Keterangan</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($pengajuans as $index => $pengajuan)

                                <tr>

                                    <td class="number">
                                        {{ $index + 1 }}
                                    </td>


                                    <td class="nik">
                                        {{ $pengajuan->penduduk->nik ?? '-' }}
                                    </td>


                                    <td class="name">
                                        {{ $pengajuan->penduduk->nama ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $pengajuan->jenisBantuan->nama_bantuan ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $pengajuan->tanggal_pengajuan
                                            ? $pengajuan->tanggal_pengajuan->format('d-m-Y')
                                            : '-'
                                        }}
                                    </td>


                                    <td>

                                        @if($pengajuan->status === 'Diajukan')

                                            <span class="badge badge-diajukan">
                                                Diajukan
                                            </span>

                                        @elseif($pengajuan->status === 'Diproses')

                                            <span class="badge badge-diproses">
                                                Diproses
                                            </span>

                                        @elseif($pengajuan->status === 'Diterima')

                                            <span class="badge badge-diterima">
                                                Diterima
                                            </span>

                                        @elseif($pengajuan->status === 'Ditolak')

                                            <span class="badge badge-ditolak">
                                                Ditolak
                                            </span>

                                        @else

                                            <span class="badge">
                                                {{ $pengajuan->status ?? '-' }}
                                            </span>

                                        @endif

                                    </td>


                                    <td>
                                        {{ $pengajuan->alasan ?: '-' }}
                                    </td>


                                    <td>
                                        {{ $pengajuan->keterangan ?: '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty">

                    <div class="empty-icon">
                        📊
                    </div>

                    <h4>
                        Belum Ada Data Pengajuan
                    </h4>

                    <p>
                        Belum terdapat data pengajuan bantuan
                        yang dapat ditampilkan.
                    </p>

                </div>

            @endif

        </div>


        <div class="footer">
            Sistem Informasi Pendataan Bantuan Sosial Desa
        </div>

    </section>

</main>

</body>
</html>