<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Penerima Bantuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 720px">
    <h3 class="mb-3">Tambah Penerima Bantuan</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ url('petugas/penerima-bantuan') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="penduduk_id" class="form-label">Nama Penduduk</label>
                    <select name="penduduk_id" id="penduduk_id" class="form-select" required>
                        <option value="">-- Pilih Penduduk --</option>
                        @foreach ($penduduk as $p)
                            <option value="{{ $p->id }}" @selected(old('penduduk_id') == $p->id)>
                                {{ $p->nik }} - {{ $p->nama ?? $p->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jenis_bantuan_id" class="form-label">Jenis Bantuan</label>
                    <select name="jenis_bantuan_id" id="jenis_bantuan_id" class="form-select" required>
                        <option value="">-- Pilih Jenis Bantuan --</option>
                        @foreach ($jenisBantuan as $j)
                            <option value="{{ $j->id }}" @selected(old('jenis_bantuan_id') == $j->id)>
                                {{ $j->nama_bantuan ?? $j->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal_terima" class="form-label">Tanggal Terima</label>
                    <input type="date" name="tanggal_terima" id="tanggal_terima" class="form-control"
                           value="{{ old('tanggal_terima', date('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        @foreach (['Diterima', 'Belum Diterima'] as $status)
                            <option value="{{ $status }}" @selected(old('status') == $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="form-control">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('petugas/penerima-bantuan') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>