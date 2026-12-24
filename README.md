# Situs Web KB-TK Al Fath Semarang

Situs web profil sekolah KB-TK Islam Al Fath Semarang dengan panel admin untuk mengelola berita dan galeri.

## Fitur

- Beranda dengan tiga berita terbaru
- Halaman KB, TK, galeri, dan kontak
- Daftar dan detail berita
- Panel admin untuk berita dan galeri

## Teknologi

- PHP
- MySQL
- Tailwind CSS melalui CDN
- AOS (Animate On Scroll)

## Cara Menjalankan

Prasyarat: PHP dan MySQL, misalnya melalui XAMPP.

1. Letakkan repositori di dalam folder `htdocs`.
2. Impor `admin/database.sql` melalui phpMyAdmin. Berkas ini membuat basis data `kbtk_alfath`. Koneksi diatur pada `admin/config.php`.
3. Jalankan Apache dan MySQL.
4. Buka `http://localhost/kbtkalfathsemarang/` melalui peramban.

## Catatan

- Ganti akun admin bawaan pada `admin/database.sql` sebelum situs dipublikasikan.
- Versi statis tersedia di [kbtkalfathsemarangv2](https://github.com/rifkihariyanto25/kbtkalfathsemarangv2).
