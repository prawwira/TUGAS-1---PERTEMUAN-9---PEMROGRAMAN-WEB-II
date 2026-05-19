<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class KategoriController extends Controller
{
    private function kategoriData(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Programming',
                'deskripsi' => 'Buku pemrograman dan coding',
                'jumlah_buku' => 25
            ],
            [
                'id' => 2,
                'nama' => 'Database',
                'deskripsi' => 'Buku tentang basis data dan SQL',
                'jumlah_buku' => 18
            ],
            [
                'id' => 3,
                'nama' => 'Desain Web',
                'deskripsi' => 'Buku UI/UX, HTML, CSS, dan desain antarmuka',
                'jumlah_buku' => 12
            ],
            [
                'id' => 4,
                'nama' => 'Jaringan',
                'deskripsi' => 'Buku tentang jaringan komputer dan keamanan',
                'jumlah_buku' => 10
            ],
            [
                'id' => 5,
                'nama' => 'Sistem Informasi',
                'deskripsi' => 'Buku analisis sistem dan pengembangan aplikasi',
                'jumlah_buku' => 15
            ],
        ];
    }

    private function bukuByKategori(int $id): array
    {
        return match ($id) {
            1 => [
                ['judul' => 'Belajar Laravel', 'pengarang' => 'Budi Raharjo', 'tahun' => 2023, 'stok' => 7],
                ['judul' => 'PHP Dasar untuk Pemula', 'pengarang' => 'Andi Wijaya', 'tahun' => 2022, 'stok' => 5],
                ['judul' => 'JavaScript Modern', 'pengarang' => 'Rina Putri', 'tahun' => 2024, 'stok' => 3],
            ],
            2 => [
                ['judul' => 'MySQL untuk Pemula', 'pengarang' => 'Siti Aminah', 'tahun' => 2021, 'stok' => 4],
                ['judul' => 'Database Design', 'pengarang' => 'Dedi Pratama', 'tahun' => 2023, 'stok' => 6],
            ],
            3 => [
                ['judul' => 'UI Design Handbook', 'pengarang' => 'Nadia Laras', 'tahun' => 2024, 'stok' => 8],
                ['judul' => 'HTML & CSS Mastery', 'pengarang' => 'Bima Saputra', 'tahun' => 2022, 'stok' => 2],
            ],
            4 => [
                ['judul' => 'Jaringan Komputer Dasar', 'pengarang' => 'Hendra Gunawan', 'tahun' => 2020, 'stok' => 5],
                ['judul' => 'Keamanan Jaringan', 'pengarang' => 'Fajar Nugroho', 'tahun' => 2023, 'stok' => 1],
            ],
            5 => [
                ['judul' => 'Analisis dan Desain Sistem', 'pengarang' => 'Maya Sari', 'tahun' => 2021, 'stok' => 4],
                ['judul' => 'Sistem Informasi Manajemen', 'pengarang' => 'Agus Setiawan', 'tahun' => 2022, 'stok' => 6],
            ],
            default => [],
        };
    }

    private function highlight(string $text, string $keyword): string
    {
        $escaped = e($text);
        return preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark>$1</mark>', $escaped);
    }

    public function index()
    {
        $kategori_list = $this->kategoriData();

        return view('kategori.index', compact('kategori_list'));
    }

    public function show($id)
    {
        $kategori = collect($this->kategoriData())->firstWhere('id', (int) $id);

        if (!$kategori) {
            abort(404, 'Kategori tidak ditemukan');
        }

        $buku_list = $this->bukuByKategori((int) $id);

        return view('kategori.show', compact('kategori', 'buku_list'));
    }

    public function search($keyword)
    {
        $kategori_list = collect($this->kategoriData())
            ->filter(function ($kategori) use ($keyword) {
                return Str::contains(
                    Str::lower($kategori['nama'] . ' ' . $kategori['deskripsi']),
                    Str::lower($keyword)
                );
            })
            ->map(function ($kategori) use ($keyword) {
                $kategori['nama_hl'] = $this->highlight($kategori['nama'], $keyword);
                $kategori['deskripsi_hl'] = $this->highlight($kategori['deskripsi'], $keyword);
                return $kategori;
            })
            ->values()
            ->all();

        return view('kategori.search', compact('kategori_list', 'keyword'));
    }
}