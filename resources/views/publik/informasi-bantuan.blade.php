
@extends('layouts.public')

@section('title', 'Informasi Bantuan')

@section('content')

<a href="{{ route('beranda') }}" class="back">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
</a>

<h1 class="page-title">Informasi Bantuan Sosial</h1>

<p class="subtitle">
    Daftar jenis bantuan sosial yang tersedia di Desa Puntik.
</p>

<div class="panel">

    @forelse($bantuan as $item)

        <div class="item">

            <h3>
                <i class="fas fa-hand-holding-heart"></i>
                {{ $item->nama_bantuan }}
            </h3>

            <p>
                {{ $item->deskripsi ?: 'Informasi lebih lanjut mengenai bantuan ini dapat diperoleh melalui petugas Desa Puntik.' }}
            </p>

            <span class="status">
                {{ $item->status ?? 'Informasi Bantuan' }}
            </span>

        </div>

    @empty

        <div class="result">
            <h3>Belum Ada Informasi Bantuan</h3>
            <p>
                Saat ini belum terdapat jenis bantuan
                yang ditampilkan dalam sistem.
            </p>
        </div>

    @endforelse

</div>

@endsection