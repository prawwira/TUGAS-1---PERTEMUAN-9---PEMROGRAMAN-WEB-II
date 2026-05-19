@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="mb-0">Daftar Kategori Buku</h2>
        <p class="text-muted">Kumpulan kategori buku yang tersedia.</p>
    </div>
</div>

<div class="row g-4">
    @foreach ($kategori_list as $kategori)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $kategori['nama'] }}</h5>
                    <p class="card-text">{{ $kategori['deskripsi'] }}</p>
                    <p class="mb-3">
                        <span class="badge bg-primary">{{ $kategori['jumlah_buku'] }} Buku</span>
                    </p>
                    <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-outline-primary btn-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection