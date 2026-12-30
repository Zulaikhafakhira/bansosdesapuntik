
@extends('layouts.app')

@section('title', 'Penerima Bantuan Petugas')

@section('content')

<style>
    .page-wrapper {
        padding: 20px;
        color: #263445;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .page-header h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .page-header p {
        color: #718096;
        margin: 5px 0 0;
        font-size: 13px;
    }

    .btn-add {
        background: #087f5b;
        color: white;
        padding: 10px 15px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-add:hover {
        background: #056b4d;
        color: white;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: white;
        padding: 17px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .stat-card p {
        color: #718096;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .stat-card h3 {
        font-size: 25px;
        margin: 0;
        font-weight: 700;
    }

    .table-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .filter-form input,
    .filter-form select {
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 13px;
        min-width: 170px;
    }

    .btn-search {
        background: #087f5b;
        color: white;
        border: none;
        padding: 9px 17px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-reset {
        background: #e5e7eb;
        color: #263445;
        padding: 9px 15px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    thead {
        background: #f1f5f9;
    }

    th, td {
        padding: 13px 10px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    th {
        color: #475569;
        font-weight: 700;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .menunggu {
        background: #fef3c7;
        color: #92400e;
    }

    .diterima {
        background: #dcfce7;
        color: #166534;
    }

    .ditolak {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-btn {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .pagination-wrapper {
        margin-top: 18px;
    }

    @media(max-width: 900px) {
        .stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 550px) {
        .stat-grid {
            grid-template-columns: 1fr;
        }

        .page-wrapper {
            padding: 12px;
        }
    }
</style>

<div class="page-wrapper">

    <div class="page-header">
        <div>
            <h2>Penerima Bantuan</h2>
            <p>Kelola data penerima bantuan sosial Desa Puntik.</p>
        </div>

        <a href="{{ route('petugas.penerima-bantuan.create') }}" class="btn-add">
            + Tambah Penerima
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="stat-grid">

        <div class="stat-card">
            <p>Total Penerima</p>
            <h3>{{ $jumlahPenerima }}</h3>
        </div>

        <div class="stat-card">
            <p>Menunggu</p>
            <h3>{{ $jumlahMenunggu }}</h3>
        </div>

        <div class="stat-card">
            <p>Diterima</p>
            <h3>{{ $jumlahDiterima }}</h3>
        </div>

        <div class="stat-card">
            <p>Ditolak</p>
            <h3>{{ $jumlahDitolak }}</h3>
        </div>

    </div>

    {{-- Tabel Data --}}
    <div class="table-card">

        <form action="{{ route('petugas.penerima-bantuan.index') }}"
              method="GET" class="filter-form">

            <input type="text"
                   name="search"
                   placeholder="Cari nama atau NIK..."
                   value="{{ request('search') }}">

            <select name="jenis_bantuan_id">
                <option value="">Semua Jenis Bantuan</option>

                @foreach($jenisBantuans as $jenis)
                    <option value="{{ $jenis->id }}"
                        {{ request('jenis_bantuan_id') == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->nama_bantuan }}
                    </option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <button type="submit" class="btn-search">Cari</button>

            <a href="{{ route('petugas.penerima-bantuan.index') }}"
               class="btn-reset">Reset</a>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penduduk</th>
                        <th>NIK</th>
                        <th>Jenis Bantuan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Terima</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penerimaBantuans as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($penerimaBantuans->currentPage() - 1) * $penerimaBantuans->perPage() }}</td>

                            <td>
                                {{ $item->penduduk->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->penduduk->nik ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jenisBantuan->nama_bantuan ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_terima ? \Carbon\Carbon::parse($item->tanggal_terima)->format('d-m-Y') : '-' }}
                            </td>

                            <td>
                                @if($item->status == 'Menunggu')
                                    <span class="status menunggu">Menunggu</span>
                                @elseif($item->status == 'Diterima')
                                    <span class="status diterima">Diterima</span>
                                @else
                                    <span class="status ditolak">Ditolak</span>
                                @endif
                            </td>

                            <td>{{ $item->keterangan ?? '-' }}</td>

                            <td>
                                <a href="{{ route('petugas.penerima-bantuan.edit', $item->id) }}"
                                   class="action-btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('petugas.penerima-bantuan.destroy', $item->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; padding:30px;">
                                Belum ada data penerima bantuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $penerimaBantuans->links() }}
        </div>

    </div>

</div>

@extends('layouts.app')