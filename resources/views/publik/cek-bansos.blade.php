
@extends('layouts.public')

@section('title', 'Cek Bansos')

@section('content')

<style>
    .check-container {
        max-width: 850px;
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
        margin-top: 28px;
        padding: 25px;
        border-radius: 12px;
        background: #f5faf6;
        border: 1px solid #e0eee4;
    }

    .result h3 {
        color: #087f5b;
        margin-bottom: 15px;
    }

    .result p {
        color: #65766b;
        line-height: 1.8;
        font-size: 14px;
    }

    .profile-info {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-top: 18px;
        border: 1px solid #e3eee7;
    }

    .profile-info p {
        margin-bottom: 9px;
    }

    .assistance-card {
        background: white;
        border: 1px solid #e3eee7;
        border-radius: 12px;
        padding: 20px;
        margin-top: 15px;
    }

    .assistance-card h4 {
        color: #087f5b;
        font-size: 17px;
        margin-bottom: 12px;
    }

    .status {
        display: inline-block;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        margin-top: 10px;
    }

    .diterima {
        background: #d8f4e3;
        color: #087f5b;
    }

    .menunggu {
        background: #fff1cc;
        color: #a16b00;
    }

    .ditolak {
        background: #ffe1e1;
        color: #c62828;
    }

    .lainnya {
        background: #e8edf0;
        color: #52636d;
    }

    .not-found {
        background: #fff5f5;
        border-color: #f5dddd;
    }

    .empty {
        text-align: center;
        padding: 25px;
        color: #75877c;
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

    <!-- KEMBALI -->

    <a href="{{ route('beranda') }}" class="back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Beranda
    </a>


    <!-- JUDUL -->

    <h1 class="page-title">
        Cek Bantuan Sosial
    </h1>

    <p class="subtitle">
        Periksa informasi status bantuan sosial
        masyarakat Desa Puntik.
    </p>


    <!-- FORM PENCARIAN -->

    <div class="panel">

        <form action="{{ route('publik.cek-bansos') }}" method="GET">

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
                Cek Status Bantuan
            </button>

        </form>


        <!-- HASIL PENCARIAN -->

        @if(request()->filled('nik'))

            <div class="result">

                @if($penduduk)

                    <h3>
                        <i class="fas fa-user-check"></i>
                        Data Masyarakat Ditemukan
                    </h3>

                    <p>
                        Berikut informasi status bantuan sosial
                        berdasarkan NIK yang Anda masukkan.
                    </p>


                    <!-- IDENTITAS -->

                    <div class="profile-info">

                        <p>
                            <strong>Nama:</strong>
                            {{ $penduduk->nama }}
                        </p>

                        <p>
                            <strong>NIK:</strong>
                            **** **** ****
                            {{ substr($penduduk->nik, -4) }}
                        </p>

                        <p>
                            <strong>Status Data:</strong>
                            <span style="color:#087f5b;font-weight:700">
                                Terdaftar
                            </span>
                        </p>

                    </div>


                    <!-- INFORMASI BANTUAN -->

                    <h3 style="margin-top:28px">
                        <i class="fas fa-hand-holding-heart"></i>
                        Informasi Bantuan Sosial
                    </h3>


                    @if($penerima->count() > 0)

                        @foreach($penerima as $item)

                            <div class="assistance-card">

                                <h4>
                                    {{ $item->jenisBantuan->nama_bantuan ?? 'Jenis bantuan tidak tersedia' }}
                                </h4>

                                <p>
                                    <strong>Tanggal Pengajuan:</strong>

                                    {{ $item->tanggal_pengajuan
                                        ? \Illuminate\Support\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y')
                                        : '-' }}
                                </p>

                                <p>
                                    <strong>Tanggal Penerimaan:</strong>

                                    {{ $item->tanggal_terima
                                        ? \Illuminate\Support\Carbon::parse($item->tanggal_terima)->format('d-m-Y')
                                        : '-' }}
                                </p>

                                <p>
                                    <strong>Keterangan:</strong>
                                    {{ $item->keterangan ?: '-' }}
                                </p>

                                @php
                                    $status = strtolower(trim($item->status ?? ''));
                                @endphp

                                <p>
                                    <strong>Status Bantuan:</strong>
                                </p>

                                @if($status == 'diterima')

                                    <span class="status diterima">
                                        <i class="fas fa-check-circle"></i>
                                        Diterima
                                    </span>

                                @elseif($status == 'menunggu')

                                    <span class="status menunggu">
                                        <i class="fas fa-clock"></i>
                                        Menunggu Verifikasi
                                    </span>

                                @elseif($status == 'ditolak')

                                    <span class="status ditolak">
                                        <i class="fas fa-times-circle"></i>
                                        Ditolak
                                    </span>

                                @else

                                    <span class="status lainnya">
                                        {{ $item->status ?: 'Belum ada status' }}
                                    </span>

                                @endif

                            </div>

                        @endforeach

                    @else

                        <div class="empty">

                            <i class="fas fa-info-circle"
                               style="font-size:35px;color:#087f5b;margin-bottom:15px">
                            </i>

                            <h4>
                                Belum Ada Data Bantuan
                            </h4>

                            <p>
                                Data Anda sudah terdaftar sebagai penduduk
                                Desa Puntik, tetapi belum ditemukan
                                catatan bantuan sosial.
                            </p>

                        </div>

                    @endif

                @else

                    <div class="not-found">

                        <h3 style="color:#c62828">
                            <i class="fas fa-times-circle"></i>
                            Data Tidak Ditemukan
                        </h3>

                        <p>
                            NIK yang Anda masukkan belum ditemukan
                            dalam database penduduk Desa Puntik.
                        </p>

                        <p>
                            Silakan periksa kembali NIK Anda
                            atau hubungi petugas desa.
                        </p>

                    </div>

                @endif

            </div>

        @endif

    </div>

</div>

@endsection
