<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Bansos Desa</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 600px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        .login-left {
            background: linear-gradient(150deg, #056b4d, #087f5b);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        .logo {
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }

        .login-left h1 {
            font-size: 28px;
            line-height: 1.3;
            margin-bottom: 14px;
        }

        .login-left p {
            line-height: 1.7;
            opacity: .9;
        }

        .login-right {
            padding: 55px;
            display: flex;
            align-items: center;
        }

        .form-box {
            width: 100%;
            max-width: 390px;
            margin: auto;
        }

        .form-box h2 {
            color: #075d49;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 28px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e7f8ef;
            color: #087f5b;
        }

        .alert-error {
            background: #fff0f0;
            color: #c53030;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            color: #344054;
            font-size: 14px;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            height: 46px;
            border: 1px solid #d8e1df;
            border-radius: 7px;
            padding: 0 42px 0 14px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #087f5b;
            box-shadow: 0 0 0 3px rgba(8,127,91,.08);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            cursor: pointer;
            color: #667085;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 5px 0 25px;
            font-size: 13px;
        }

        .remember {
            display: flex;
            gap: 7px;
            align-items: center;
            color: #667085;
        }

        .remember input {
            width: 15px;
            height: 15px;
        }

        a {
            color: #087f5b;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 7px;
            background: #087f5b;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #056b4d;
        }

        .btn-login:disabled {
            cursor: wait;
            opacity: .85;
        }

        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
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

        .register-text {
            text-align: center;
            margin-top: 24px;
            color: #667085;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            color: #98a2b3;
            font-size: 11px;
            margin-top: 35px;
        }

        @media (max-width: 800px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-left {
                padding: 35px 25px;
            }

            .login-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-left">

        <div class="logo">
            🌿
        </div>

        <h1>
            Sistem Informasi<br>
            Pendataan Bantuan Sosial Desa
        </h1>

        <p>
            Melayani dengan data,<br>
            membangun kesejahteraan bersama.
        </p>

    </div>


    <div class="login-right">

        <div class="form-box">

            <h2>Selamat Datang</h2>

            <p class="subtitle">
                Silakan masuk untuk melanjutkan
            </p>


            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif


            <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                @csrf

                <div class="form-group">

                    <label>
                        Email atau Username
                    </label>

                    <input
                        type="text"
                        name="login"
                        value="{{ old('login') }}"
                        placeholder="Masukkan email atau username"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            👁
                        </button>

                    </div>

                </div>


                <div class="form-row">

                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                        >

                        Ingat saya
                    </label>

                    <a href="{{ route('password.request') }}">
                        Lupa password?
                    </a>

                </div>


                <button type="submit" class="btn-login" id="btnLogin">
                    Login
                </button>

            </form>


            <div class="register-text">

                Belum punya akun?

                <a href="{{ route('register') }}">
                    Daftar sekarang
                </a>

            </div>


            <div class="footer">
                © {{ date('Y') }} Sistem Bansos Desa
            </div>

        </div>

    </div>

</div>


<script>
function togglePassword() {
    const password = document.getElementById('password');

    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }
}

const loginForm = document.getElementById('loginForm');
const btnLogin = document.getElementById('btnLogin');

// Ganti tulisan "Login" dengan lingkaran berputar saat form dikirim
loginForm.addEventListener('submit', function () {
    btnLogin.disabled = true;
    btnLogin.innerHTML = '<span class="spinner" role="status" aria-label="Memproses"></span>';
});

// Kembalikan tombol kalau pengguna menekan "Back" di browser
window.addEventListener('pageshow', function () {
    btnLogin.disabled = false;
    btnLogin.textContent = 'Login';
});
</script>

</body>
</html>