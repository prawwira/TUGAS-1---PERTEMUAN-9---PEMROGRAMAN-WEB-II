<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detail Anggota</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Kode Anggota</label>
                <p class="mb-0">{{ $anggota['kode'] }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <p class="mb-0">{{ $anggota['nama'] }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <p class="mb-0">{{ $anggota['email'] }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Telepon</label>
                <p class="mb-0">{{ $anggota['telepon'] }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Alamat</label>
                <p class="mb-0">{{ $anggota['alamat'] }}</p>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status</label><br>
                <span class="badge {{ $anggota['status'] == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                    {{ $anggota['status'] }}
                </span>
            </div>

            <a href="{{ url('/anggota') }}" class="btn btn-secondary">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
</body>
</html>