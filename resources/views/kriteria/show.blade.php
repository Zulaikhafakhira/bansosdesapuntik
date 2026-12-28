
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kriteria - Bansos Desa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f4f7f6;
            font-family: Arial, sans-serif;
        }

        .detail-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .page-title {
            color: #087f5b;
            font-weight: 700;
        }

        .detail-label {
            color: #777;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: #333;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="page-title mb-1">Detail Kriteria</h4>
            <p class="text-muted mb-0">Informasi data kriteria bantuan sosial</p>
        </div>

        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card detail-card">
        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="detail-label">Nama Kriteria</div>
                    <div class="detail-value">
                        {{ $kriterium->nama_kriteria }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Status Kriteria</div>

                    @if($kriterium->status == 'Aktif')
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">
                            {{ $kriterium->status }}
                        </span>
                    @endif
                </div>

                <div class="col-12">
                    <hr>
                    <div class="detail-label">Deskripsi Kriteria</div>
                    <div class="detail-value">
                        {{ $kriterium->deskripsi ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tanggal Dibuat</div>
                    <div class="detail-value">
                        {{ $kriterium->created_at->format('d-m-Y H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Terakhir Diperbarui</div>
                    <div class="detail-value">
                        {{ $kriterium->updated_at->format('d-m-Y H:i') }}
                    </div>
                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">
                <a href="{{ route('kriteria.edit', $kriterium->id) }}"
                   class="btn btn-success">
                    <i class="fas fa-edit"></i> Edit Kriteria
                </a>

                <a href="{{ route('kriteria.index') }}"
                   class="btn btn-light border">
                    Tutup
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
