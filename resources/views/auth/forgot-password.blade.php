<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Bansos Desa</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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
            justify-content: center;
            align-items: center;
            background: #f3f7f5;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo h2 {
            color: #087f5b;
            margin-bottom: 8px;
        }

        .logo p {
            color: #777;
            font-size: 13px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 18px;
            outline: none;
        }

        input:focus {
            border-color: #087f5b;
        }

        button {
            width: 100%;
            min-height: 42px;
            padding: 13px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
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
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,.4);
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

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #087f5b;
            font-size: 13px;
            text-decoration: none;
        }

        .message {
            padding: 10px;
            background: #e8f7ef;
            color: #087f5b;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        <h2>Bansos Desa</h2>
        <p>Reset Password Akun Anda</p>
    </div>

    @if (session('status'))
        <div class="message">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="message" style="background:#fff0f0;color:#c0392b;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" id="resetForm">
        @csrf

        <label>Email Terdaftar</label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email akun Anda"
            required
        >

        <button type="submit" id="btnReset">
            Kirim Link Reset Password
        </button>
    </form>

    <a href="{{ route('login') }}" class="back">
        ← Kembali ke halaman login
    </a>

</div>

<script>
const resetForm = document.getElementById('resetForm');
const btnReset = document.getElementById('btnReset');
const teksAsli = btnReset.innerHTML;

// Ganti tulisan tombol dengan lingkaran berputar saat form dikirim
resetForm.addEventListener('submit', function () {
    btnReset.disabled = true;
    btnReset.innerHTML = '<span class="spinner" role="status" aria-label="Mengirim"></span>';
});

// Kembalikan tombol kalau pengguna menekan "Back" di browser
window.addEventListener('pageshow', function () {
    btnReset.disabled = false;
    btnReset.innerHTML = teksAsli;
});
</script>

</body>
</html>