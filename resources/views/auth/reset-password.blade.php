<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Bansos Desa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f7f4;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        .logo {
            width: 55px;
            height: 55px;
            background: #087f5b;
            color: white;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            color: #173b30;
            font-size: 23px;
            margin-bottom: 10px;
        }

        .desc {
            text-align: center;
            color: #78877f;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #344b40;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce6e0;
            border-radius: 9px;
            outline: none;
            margin-bottom: 18px;
            font-size: 14px;
        }

        input:focus {
            border-color: #087f5b;
        }

        button {
            width: 100%;
            height: 46px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #056b4d;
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

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .success {
            background: #e9f8ef;
            color: #087f5b;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="logo">🔐</div>

    <h2>Ganti Password</h2>

    <p class="desc">
        Silakan masukkan password baru untuk akun Sistem Bansos Desa Anda.
    </p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST" id="gantiForm">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', request('email')) }}" required placeholder="Masukkan email akun">

        <label>Password Baru</label>
        <input type="password" name="password" required placeholder="Masukkan password baru">

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required placeholder="Ulangi password baru">

        <button type="submit" id="btnSimpan">Simpan Password Baru</button>
    </form>

</div>

<script>
const gantiForm = document.getElementById('gantiForm');
const btnSimpan = document.getElementById('btnSimpan');
const teksAsli = btnSimpan.innerHTML;

gantiForm.addEventListener('submit', function (e) {
    e.preventDefault();

    btnSimpan.disabled = true;
    btnSimpan.innerHTML = '<span class="spinner" role="status" aria-label="Menyimpan"></span>';

    // ditahan 1 detik supaya spinner terlihat
    setTimeout(function () {
        gantiForm.submit();
    }, 1000);
});

// kembalikan tombol kalau pengguna menekan "Back" di browser
window.addEventListener('pageshow', function () {
    btnSimpan.disabled = false;
    btnSimpan.innerHTML = teksAsli;
});
</script>

</body>
</html>