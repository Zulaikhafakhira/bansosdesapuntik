<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya - Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            width: 245px;

            background: #087f5b;
            color: white;

            padding: 22px 16px;

            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 5px 10px 25px;

            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;

            border-radius: 10px;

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
            opacity: .75;
        }

        .menu {
            margin-top: 25px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: bold;

            opacity: .6;

            margin: 18px 10px 8px;

            letter-spacing: .5px;
        }

        .menu a,
        .logout-btn {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 11px;

            padding: 11px 12px;

            color: rgba(255,255,255,.85);

            text-decoration: none;

            border-radius: 8px;

            margin-bottom: 4px;

            font-size: 13px;

            background: transparent;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.14);
            color: white;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            border: none;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.14);
        }


        /* ================= CONTENT ================= */

        .content {
            margin-left: 245px;
            min-height: 100vh;
        }


        /* ================= TOPBAR ================= */

        .topbar {
            height: 72px;

            background: white;

            border-bottom: 1px solid #e6ebe9;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 21px;
            color: #263238;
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

            background: #dff5ed;
            color: #087f5b;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
        }

        .user-info strong {
            font-size: 13px;
        }

        .user-info small {
            display: block;

            color: #7b8783;

            margin-top: 2px;
        }


        /* ================= PAGE ================= */

        .page {
            padding: 28px 30px;

            max-width: 1100px;
        }

        .breadcrumb {
            color: #7b8783;

            font-size: 13px;

            margin-bottom: 20px;
        }

        .breadcrumb span {
            color: #087f5b;
        }


        /* ================= ALERT ================= */

        .success {
            background: #e8f7f0;
            color: #087f5b;

            border: 1px solid #c8ecdd;

            padding: 13px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 13px;
        }


        /* ================= GRID ================= */

        .grid {
            display: grid;

            grid-template-columns: 1.2fr 1fr;

            gap: 20px;
        }


        /* ================= CARD ================= */

        .card {
            background: white;

            border-radius: 12px;

            padding: 24px;

            box-shadow: 0 2px 8px rgba(0,0,0,.04);

            border: 1px solid #e8eeeb;
        }

        .card h2 {
            font-size: 18px;

            color: #087f5b;

            margin-bottom: 6px;
        }

        .description {
            color: #7b8783;

            font-size: 12px;

            margin-bottom: 22px;
        }


        /* ================= PROFILE ================= */

        .profile-header {
            text-align: center;

            padding: 10px 0 22px;

            border-bottom: 1px solid #edf1ef;

            margin-bottom: 18px;
        }

        .big-avatar {
            width: 78px;
            height: 78px;

            border-radius: 50%;

            background: #dff5ed;

            color: #087f5b;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 12px;

            font-size: 28px;

            font-weight: bold;
        }

        .profile-header h3 {
            font-size: 18px;
        }

        .profile-header p {
            color: #7b8783;

            font-size: 12px;

            margin-top: 5px;
        }

        .role {
            display: inline-block;

            margin-top: 10px;

            padding: 5px 12px;

            border-radius: 20px;

            background: #e8f7f0;

            color: #087f5b;

            font-size: 11px;

            font-weight: bold;
        }


        /* ================= INFO ================= */

        .info-row {
            display: flex;

            justify-content: space-between;

            gap: 20px;

            padding: 13px 0;

            border-bottom: 1px solid #edf1ef;

            font-size: 13px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #7b8783;
        }

        .info-value {
            font-weight: bold;

            text-align: right;

            word-break: break-word;
        }


        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;

            font-size: 12px;

            font-weight: bold;

            color: #45534e;

            margin-bottom: 7px;
        }

        input {
            width: 100%;

            padding: 11px 12px;

            border: 1px solid #d9e1de;

            border-radius: 7px;

            font-size: 13px;

            outline: none;
        }

        input:focus {
            border-color: #087f5b;
        }

        .error {
            color: #d64545;

            font-size: 11px;

            margin-top: 5px;
        }


        /* ================= BUTTON ================= */

        .btn {
            border: none;

            background: #087f5b;

            color: white;

            padding: 11px 17px;

            border-radius: 7px;

            cursor: pointer;

            font-size: 13px;

            font-weight: bold;
        }

        .btn:hover {
            background: #056b4d;
        }


        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
            }

            .topbar {
                padding: 0 20px;
            }

            .page {
                padding: 20px;
            }

        }

        @media (max-width: 600px) {

            .sidebar {
                display: none;
            }

            .content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .page {
                padding: 18px;
            }

            .topbar h1 {
                font-size: 18px;
            }

        }

    </style>
</head>

<body>


<!-- ================= SIDEBAR ================= -->

<aside class="sidebar">

    <div class="brand">

        <div class="brand-icon">
            🌿
        </div>

        <div>
            <h2>Bansos Desa</h2>
            <p>Akun Masyarakat</p>
        </div>

    </div>


    <nav class="menu">

        <div class="menu-title">
            MENU UTAMA
        </div>


        <!-- DASHBOARD -->

        <a href="{{ route('masyarakat.dashboard') }}">
            🏠
            <span>Dashboard</span>
        </a>


        <!-- PENGAJUAN -->

        <a href="{{ route('masyarakat.pengajuan.index') }}">
            📝
            <span>Pengajuan Bantuan</span>
        </a>


        <!-- STATUS -->

        <a href="{{ route('masyarakat.status-pengajuan') }}">
            📋
            <span>Status Pengajuan</span>
        </a>


        <div class="menu-title">
            AKUN SAYA
        </div>


        <!-- PROFIL -->

        <a
            href="{{ route('masyarakat.profile') }}"
            class="active"
        >
            👤
            <span>Profil Saya</span>
        </a>


        <!-- LOGOUT -->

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
                <span>Keluar</span>
            </button>

        </form>

    </nav>

</aside>



<!-- ================= CONTENT ================= -->

<main class="content">


    <!-- TOPBAR -->

    <header class="topbar">

        <h1>
            Profil Saya
        </h1>


        <div class="user-info">

            <div class="avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>

                <strong>
                    {{ $user->name }}
                </strong>

                <small>
                    Masyarakat
                </small>

            </div>

        </div>

    </header>



    <!-- ================= PAGE ================= -->

    <section class="page">


        <div class="breadcrumb">

            Dashboard /
            <span>Profil Saya</span>

        </div>



        <!-- SUCCESS -->

        @if(session('success'))

            <div class="success">

                ✓ {{ session('success') }}

            </div>

        @endif



        <div class="grid">


            <!-- ================= INFORMASI AKUN ================= -->

            <div class="card">

                <h2>
                    Informasi Akun
                </h2>

                <p class="description">
                    Informasi akun masyarakat yang sedang digunakan.
                </p>


                <div class="profile-header">

                    <div class="big-avatar">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </div>


                    <h3>
                        {{ $user->name }}
                    </h3>


                    <p>
                        {{ $user->email }}
                    </p>


                    <span class="role">
                        MASYARAKAT
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Nama
                    </span>

                    <span class="info-value">
                        {{ $user->name }}
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Username
                    </span>

                    <span class="info-value">
                        {{ $user->username }}
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Email
                    </span>

                    <span class="info-value">
                        {{ $user->email }}
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Role
                    </span>

                    <span class="info-value">
                        Masyarakat
                    </span>

                </div>

            </div>



            <!-- ================= EDIT ================= -->

            <div>


                <!-- EDIT PROFIL -->

                <div class="card">

                    <h2>
                        Edit Profil
                    </h2>

                    <p class="description">
                        Perbarui informasi akun Anda.
                    </p>


                    <form
                        action="{{ route('masyarakat.profile.update') }}"
                        method="POST"
                    >

                        @csrf

                        @method('PUT')


                        <div class="form-group">

                            <label>
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                            >

                            @error('name')

                                <div class="error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="form-group">

                            <label>
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                value="{{ old('username', $user->username) }}"
                                required
                            >

                            @error('username')

                                <div class="error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                            >

                            @error('email')

                                <div class="error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <button
                            type="submit"
                            class="btn"
                        >
                            Simpan Perubahan
                        </button>

                    </form>

                </div>



                <!-- ================= UBAH PASSWORD ================= -->

                <div
                    class="card"
                    style="margin-top:20px;"
                >

                    <h2>
                        Ubah Password
                    </h2>

                    <p class="description">
                        Gunakan password baru yang aman.
                    </p>


                    <form
                        action="{{ route('masyarakat.profile.password') }}"
                        method="POST"
                    >

                        @csrf

                        @method('PUT')


                        <div class="form-group">

                            <label>
                                Password Lama
                            </label>

                            <input
                                type="password"
                                name="password_lama"
                                required
                            >

                            @error('password_lama')

                                <div class="error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="form-group">

                            <label>
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                required
                            >

                            @error('password')

                                <div class="error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="form-group">

                            <label>
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn"
                        >
                            Ubah Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

</main>


</body>
</html>