
@extends('layouts.public')

@section('title', 'Data Masyarakat')

@section('content')

<style>
    .check-container {
        max-width: 750px;
        margin: 40px auto;
        padding: 20px;
    }

    .back {
        display: inline-block;
        color: #087f5b;
        text-decoration: none;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .page-title {
        text-align: center;
        color: #087f5b;
        font-size: 32px;
        font-weight: 800;
    }

    .subtitle {
        text-align: center;
        color: #84958b;
        margin: 12px 0 35px;
    }

    .panel {
        background: white;
        border: 1px solid #e3eee7;
        padding: 35px;
        border-radius: 16px;
        box-shadow: 0 8px 25px #0000000c;
    }

    .panel label {
        display: block;
        font-weight: 600;
        margin-bottom: 12px;
        color: #345443;
    }

    .panel input {
        width: 100%;
        padding: 15px;
        border: 1px solid #dce8df;
        border-radius: 8px;
        outline: none;
        font-size: 15px;
    }

    .panel input:focus {
        border-color: #087f5b;
    }

    .panel button {
        width: 100%;
        margin-top: 18px;
        padding: 14px;
        background: #087f5b;
        border: none;
        color: white;
        font-weight: 700;
        border-radius: 8px;
        cursor: pointer;
    }

    .panel button:hover {
        background: #056b4d;
    }

    .result {
        margin-top: 25px;
        padding: 25px;
        border-radius: 12px;
        background: #f5faf6;
        border: 1px solid #e0eee4;
    }

    .result h3 {
        margin-bottom: 12px;
    }

    .result p {
        color: #65766b;
        line-height: 1.8;
    }

    .status {
        display: inline-block;
        margin-top: 15px;
        background: #d8f4e3;
        color: #087f5b;
        padding: 8px 18px;
        border-radius: 30px;
        font-weight: 700;
    }

    .not-found {
        background: #fff5f5;
        border-color: #f5dddd;
    }

    .error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 8px;
    }

    @media(max-width: 600px) {
        .panel {
            padding: 22px;
        }

        .page-title {
            font-size: 25px;
        }
    }
</style>

<div class="check-container">

    <a href="{{ route('beranda') }}" class="back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Beranda
    </a>

    <h1 class="page-title">Data Masyarakat</h1>

    <p class="subtitle">
        Periksa apakah NIK Anda sudah terdaftar
        di database Desa Puntik.
    </p>

    <div class="panel">

        <form action="{{ route('publik.data-masyarakat') }}" method="GET">

            <label>
                Nomor Induk Kependudukan (NIK)
            </label>

            <input
                type="text"
                name="nik"
                maxlength="16"
                minlength="16"
                pattern="[0-9]{16}"
                inputmode="numeric"
                value="{{ request('nik') }}"
                placeholder="Masukkan 16 digit NIK"
                required
            >

            @error('nik')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">
                <i class="fas fa-search"></i>
                Periksa Data Saya
            </button>

        </form>

        @if(request()->filled('nik'))

            <div class="result">

                @if($penduduk)

                    <h3 style="color:#087f5b">
                        <i class="fas fa-check-circle"></i>
                        Data Ditemukan!
                    </h3>

                    <p>
                        Selamat, data Anda sudah terdaftar
                        dalam database masyarakat Desa Puntik.
                    </p>

                    <hr style="margin:18px 0;border:0;border-top:1px solid #dce8df">

                    <p><strong>Nama:</strong>
                        {{ $penduduk->nama }}
                    </p>

                    <p><strong>NIK:</strong>
                        **** **** **** {{ substr($penduduk->nik, -4) }}
                    </p>

                    <span class="status">
                        <i class="fas fa-check"></i>
                        Terdaftar
                    </span>

                @else

                    <h3 style="color:#c62828">
                        <i class="fas fa-times-circle"></i>
                        Data Tidak Ditemukan
                    </h3>

                    <p>
                        Mohon maaf, NIK yang Anda masukkan
                        belum ditemukan dalam database
                        masyarakat Desa Puntik.
                    </p>

                    <p style="margin-top:10px">
                        Silakan periksa kembali NIK Anda
                        atau hubungi petugas desa.
                    </p>

                @endif

            </div>

        @endif

    </div>

</div>

@endsection
