<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Penerima Bantuan</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; padding: 32px 16px; color: #1f2937; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        h2 { margin-top: 0; }
        label { display: block; margin: 14px 0 6px; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; background: #fff; }
        .actions { display: flex; gap: 8px; margin-top: 20px; }
        .btn { padding: 10px 20px; border: 0; border-radius: 6px; font: inherit; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #e5e7eb; color: #1f2937; }
        .alert { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Tambah Penerima Bantuan</h2>

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('petugas.penerima-bantuan.store') }}" method="POST">
        @csrf

        <label for="penduduk_id">Penduduk</label>
        <select name="penduduk_id" id="penduduk_id" required>
            <option value="">-- Pilih Penduduk --</option>
            @foreach ($penduduks as $penduduk)
                <option value="{{ $penduduk->id }}" @selected(old('penduduk_id') == $penduduk->id)>
                    {{ $penduduk->nama }}{{ $penduduk->nik ? ' - ' . $penduduk->nik : '' }}
                </option>
            @endforeach
        </select>

        <label for="jenis_bantuan_id">Jenis Bantuan</label>
        <select name="jenis_bantuan_id" id="jenis_bantuan_id" required>
            <option value="">-- Pilih Jenis Bantuan --</option>
            @foreach ($jenisBantuans as $jenis)
                <option value="{{ $jenis->id }}" @selected(old('jenis_bantuan_id') == $jenis->id)>
                    {{ $jenis->nama_bantuan }}
                </option>
            @endforeach
        </select>

        <label for="tanggal_terima">Tanggal Terima</label>
        <input type="date" name="tanggal_terima" id="tanggal_terima" value="{{ old('tanggal_terima') }}">

        <label for="status">Status</label>
        <select name="status" id="status" required>
            @foreach (['Menunggu', 'Diterima', 'Ditolak'] as $status)
                <option value="{{ $status }}" @selected(old('status', 'Menunggu') === $status)>{{ $status }}</option>
            @endforeach
        </select>

        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan" rows="3">{{ old('keterangan') }}</textarea>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('petugas.penerima-bantuan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>