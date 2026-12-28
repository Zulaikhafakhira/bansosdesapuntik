<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Akun Petugas - Bansos Desa</title>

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

        .content {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        h1 {
            color: #174d3b;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
            color: #40534c;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d8e0dd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #087f5b;
        }

        .error {
            color: #c53030;
            font-size: 12px;
            margin-top: 5px;
        }

        .actions {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .save {
            background: #087f5b;
            color: white;
        }

        .back {
            background: #edf2f0;
            color: #40534c;
        }

        .role-info {
            background: #e6f0ff;
            color: #2463b5;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 13px;
        }

    </style>

</head>

<body>

<div class="content">

    <div class="card">

        <h1>
            Tambah Akun Petugas
        </h1>

        <p class="subtitle">
            Buat akun baru untuk petugas desa
        </p>


        <div class="role-info">
            Akun yang dibuat melalui halaman ini otomatis memiliki role
            <strong>Petugas</strong>.
        </div>


        <form
            action="{{ route('akun-petugas.store') }}"
            method="POST">

            @csrf


            <div class="form-group">

                <label>
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap">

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
                    value="{{ old('username') }}"
                    placeholder="Masukkan username">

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
                    value="{{ old('email') }}"
                    placeholder="Masukkan email">

                @error('email')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter">

                @error('password')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password">

            </div>


            <div class="actions">

                <a
                    href="{{ route('akun-petugas.index') }}"
                    class="btn back">

                    ← Kembali

                </a>


                <button
                    type="submit"
                    class="btn save">

                    + Simpan Akun

                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>