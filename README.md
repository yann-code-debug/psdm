# Website PSDM (PHP native, tanpa database)

## Menjalankan
- XAMPP/Laragon: salin folder `psdm-web` ke `htdocs` (Laragon: `www`), buka http://localhost/psdm-web
- Atau lewat terminal di dalam folder: `php -S localhost:8000`, lalu buka http://localhost:8000
- Butuh PHP 7.4 atau lebih baru.

## Mengubah isi
- Semua kata-kata: `config/konten.php`
- Foto galeri: taruh di `assets/galeri/<kategori>/` (otomatis tampil)
- Warna: bagian paling atas `assets/css/style.css`
- Logo: `assets/img/logo.svg` (logo asli disimpan di `assets/img/logo-asli.jpg`)

## Struktur
    index.php            halaman utama
    config/konten.php    semua teks
    includes/            header, footer, fungsi
    assets/              css, js, gambar, galeri
    PROMPT_AI_AGENT.md   prompt untuk memasukkan foto
