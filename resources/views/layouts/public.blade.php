
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Bansos Desa Puntik</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f4f8f5;
            color: #294c3b;
        }

        header {
            background: linear-gradient(100deg, #fff, #c9ead7, #087f5b);
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px #0002;
        }

        header h2 {
            color: #087f5b;
            margin: 0;
            font-size: 20px;
        }

        header p {
            margin: 3px 0 0;
            font-size: 11px;
        }

        header a {
            color: #087f5b;
            text-decoration: none;
            font-weight: 600;
        }

        main {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 20px;
            min-height: 450px;
        }

        .back {
            color: #087f5b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .page-title {
            text-align: center;
            color: #087f5b;
            font-size: 30px;
            margin: 25px 0 10px;
        }

        .subtitle {
            text-align: center;
            color: #829187;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .panel {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #0000000b;
            border: 1px solid #e4eee7;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce8df;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #087f5b;
        }

        button {
            background: #087f5b;
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 13px 24px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 15px;
        }

        button:hover {
            background: #056b4d;
        }

        .result {
            margin-top: 25px;
            padding: 20px;
            border-radius: 10px;
            background: #e9f7ee;
            border: 1px solid #cce9d5;
        }

        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 8px;
        }

        .item {
            border: 1px solid #e2eee6;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            background: white;
        }

        .item h3 {
            color: #087f5b;
            margin-top: 0;
        }

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            background: #e3f5e9;
            color: #087f5b;
            font-size: 12px;
            font-weight: 700;
        }

        footer {
            background: #087f5b;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        @media(max-width:600px) {
            header {
                flex-wrap: wrap;
                gap: 15px;
            }

            .page-title {
                font-size: 23px;
            }

            .panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div>
        <h2><i class="fas fa-hand-holding-heart"></i> BANSOS DESA PUNTIK</h2>
        <p>Sistem Informasi Bantuan Sosial Desa Puntik</p>
    </div>

    <a href="{{ route('login') }}">
        <i class="fas fa-user"></i> Login
    </a>
</header>

<main>
    @yield('content')
</main>

<footer>
    <strong>BANSOS DESA PUNTIK</strong>
    <p>Sistem Informasi Bantuan Sosial Desa Puntik</p>
    &copy; {{ date('Y') }} Semua Hak Dilindungi.
</footer>

</body>
</html>