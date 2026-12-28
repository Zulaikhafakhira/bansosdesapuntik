<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Penerima Bantuan</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 16px; }
        label { display: block; margin-top: 12px; }
        input, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 8px 20px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Tambah Penerima Bantuan</h2>

    @if ($errors->any())
        <ul class="error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ url('petugas/penerima-bantuan') }}" method="POST">
        @csrf
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>NIK</label>
        <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required>

        <label>Alamat</label>
        <textarea name="alamat" required>{{ old('alamat') }}</textarea>

        <label>Jenis Bantuan</label>
        <input type="text" name="jenis_bantuan" value="{{ old('jenis_bantuan') }}" required>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>