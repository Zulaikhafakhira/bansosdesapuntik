<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Sistem Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: #f4f7f6;
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .register-box {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        h1 {
            color: #075d49;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #667085;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
            color: #344054;
        }

        input {
            width: 100%;
            height: 44px;
            border: 1px solid #d8e1df;
            border-radius: 7px;
            padding: 0 13px;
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

        button {
            width: 100%;
            height: 45px;
            background: #087f5b;
            color: white;
            border: 0;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        button:hover {
            background: #056b4d;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #667085;
            font-size: 14px;
        }

        a {
            color: #087f5b;
            text-decoration: none;
        }

        button:disabled {
            cursor: wait;
            opacity: .85;
        }

        .spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255,255,255,.4);
            border-top-color: white;
            border-radius: 50%;
            animation: putar .8s linear infinite;
            vertical-align: middle;
        }

        @keyframes putar {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>

<div class="register-box">

    <h1>Daftar Akun</h1>

    <p class="subtitle">
        Buat akun masyarakat untuk menggunakan layanan bantuan sosial desa.
    </p>

    <form action="{{ route('register.process') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-group">
            <label>Username</label>

            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
            >

            @error('username')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-group">
            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-group">
            <label>Konfirmasi Password</label>

            <input
                type="password"
                name="password_confirmation"
                required
            >
        </div>


        <button type="submit">
            Daftar Akun
        </button>

    </form>


    <div class="login-link">
        Sudah punya akun?

        <a href="{{ route('login') }}">
            Login
        </a>
    </div>

</div>

<script>
const daftarForm = document.querySelector('form');
const btnDaftar = daftarForm.querySelector('button[type="submit"]');
const teksAsli = btnDaftar.innerHTML;

daftarForm.addEventListener('submit', function (e) {
    e.preventDefault();

    btnDaftar.disabled = true;
    btnDaftar.innerHTML = '<span class="spinner" role="status" aria-label="Mendaftar"></span>';

    // ditahan 1 detik supaya spinner terlihat
    setTimeout(function () {
        daftarForm.submit();
    }, 1000);
});

// kembalikan tombol kalau pengguna menekan "Back" di browser
window.addEventListener('pageshow', function () {
    btnDaftar.disabled = false;
    btnDaftar.innerHTML = teksAsli;
});
</script>

</body>
</html>