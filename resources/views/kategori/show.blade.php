@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $kategori['nama'] }}</li>
    </ol>
</nav>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h2 class="card-title">{{ $kategori['nama'] }}</h2>
        <p class="card-text text-muted">{{ $kategori['deskripsi'] }}</p>
        <span class="badge bg-success">{{ $kategori['jumlah_buku'] }} Buku</span>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-light">
        <strong>Daftar Buku dalam Kategori Ini</strong>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku_list as $index => $buku)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $buku['judul'] }}</td>
                        <td>{{ $buku['pengarang'] }}</td>
                        <td>{{ $buku['tahun'] }}</td>
                        <td>{{ $buku['stok'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada buku dalam kategori ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection