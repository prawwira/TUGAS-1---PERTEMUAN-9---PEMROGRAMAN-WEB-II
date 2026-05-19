@extends('layouts.app')

@section('title', 'Hasil Pencarian Kategori')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">Hasil Pencarian Kategori</h2>
    <p class="text-muted">Keyword: <strong>{{ $keyword }}</strong></p>
</div>

@if (count($kategori_list) > 0)
    <div class="row g-4">
        @foreach ($kategori_list as $kategori)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-warning">
                    <div class="card-body">
                        <h5 class="card-title">{!! $kategori['nama_hl'] !!}</h5>
                        <p class="card-text">{!! $kategori['deskripsi_hl'] !!}</p>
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
@else
    <div class="alert alert-warning">
        Kategori dengan keyword <strong>{{ $keyword }}</strong> tidak ditemukan.
    </div>
@endif
@endsection