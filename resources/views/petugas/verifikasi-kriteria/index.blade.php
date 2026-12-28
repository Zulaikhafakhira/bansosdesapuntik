<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verifikasi Kriteria - Bansos Desa</title>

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
        }

        .brand p {
            font-size: 11px;
            opacity: .7;
            margin-top: 3px;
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
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.15);
            color: white;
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

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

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
            border-radius: 50%;
            background: #e3f4ef;
            color: #087f5b;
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

        .content {
            padding: 28px 30px;
        }

        .page-header {
            margin-bottom: 22px;
        }

        .page-header h2 {
            font-size: 22px;
            color: #173c35;
            margin-bottom: 5px;
        }

        .page-header p {
            font-size: 12px;
            color: #7f8c88;
        }

        .info-box {
            background: #e8f6f1;
            border: 1px solid #c9e8de;
            color: #236b57;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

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
        }

        .table-header h3 {
            font-size: 15px;
            color: #183d35;
        }

        .table-header p {
            margin-top: 4px;
            font-size: 11px;
            color: #8a9692;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #f7f9f8;
            color: #66736f;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 12px;
            border-bottom: 1px solid #e8eeeb;
        }

        td {
            padding: 13px 12px;
            font-size: 12px;
            border-bottom: 1px solid #edf1ef;
            vertical-align: middle;
        }

        .name {
            font-weight: 600;
            color: #25443c;
        }

        .nik {
            font-family: monospace;
            font-size: 11px;
        }

        .criteria-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .criteria {
            display: inline-flex;
            padding: 5px 8px;
            border-radius: 6px;
            background: #f0f5f3;
            color: #53625e;
            font-size: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 7px;
            background: #087f5b;
            color: white;
            text-decoration: none;
            border: none;
            font-size: 11px;
            font-weight: 600;
        }

        .btn:hover {
            background: #056b4d;
        }

        .badge {
            display: inline-flex;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-diajukan {
            background: #fff5d9;
            color: #96711a;
        }

        .badge-diproses {
            background: #e8f1ff;
            color: #376da8;
        }

        .empty {
            padding: 50px 20px;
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

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 15px;
                height: auto;
            }

            .content {
                padding: 20px 12px;
            }

            .user-info {
                display: none;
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

        <a
            href="{{ route('petugas.verifikasi-kriteria.index') }}"
            class="active"
        >
            ✅
            <span>Verifikasi Kriteria</span>
        </a>


        <div class="menu-title">
            LAPORAN
        </div>

        <a href="{{ route('petugas.laporan.index') }}">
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

    <header class="topbar">

        <div>
            <h1>Verifikasi Kriteria</h1>

            <p>
                Pemeriksaan kriteria calon penerima bantuan
            </p>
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


    <section class="content">

        <div class="page-header">

            <h2>
                Verifikasi Kriteria Calon Penerima
            </h2>

            <p>
                Periksa kesesuaian calon penerima dengan kriteria bantuan.
            </p>

        </div>


        <div class="info-box">

            <strong>Petunjuk:</strong>

            Periksa data pengajuan yang masuk dan cocokkan dengan
            kriteria aktif yang telah ditentukan oleh administrator.
            Setelah pemeriksaan selesai, petugas dapat melanjutkan
            proses pengajuan melalui menu Pengajuan Bantuan.

        </div>


        <div class="table-card">

            <div class="table-header">

                <h3>
                    Daftar Pengajuan yang Perlu Diverifikasi
                </h3>

                <p>
                    {{ $pengajuans->count() }} pengajuan perlu diperiksa
                </p>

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

                                <th>Kriteria Aktif</th>

                                <th>Status</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($pengajuans as $index => $pengajuan)

                                <tr>

                                    <td>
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

                                        <div class="criteria-list">

                                            @forelse($kriterias as $kriteria)

                                                <span class="criteria">
                                                    {{ $kriteria->nama_kriteria }}
                                                </span>

                                            @empty

                                                <span class="criteria">
                                                    Belum ada kriteria
                                                </span>

                                            @endforelse

                                        </div>

                                    </td>


                                    <td>

                                        @if($pengajuan->status === 'Diajukan')

                                            <span class="badge badge-diajukan">
                                                Diajukan
                                            </span>

                                        @else

                                            <span class="badge badge-diproses">
                                                Diproses
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        <a
                                            href="{{ route('petugas.pengajuan.show', $pengajuan) }}"
                                            class="btn"
                                        >
                                            🔍 Periksa
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty">

                    <div class="empty-icon">
                        ✅
                    </div>

                    <h4>
                        Tidak Ada Pengajuan
                    </h4>

                    <p>
                        Saat ini tidak ada pengajuan yang perlu
                        diverifikasi.
                    </p>

                </div>

            @endif

        </div>

    </section>

</main>

</body>
</html>