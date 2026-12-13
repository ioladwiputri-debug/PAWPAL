# PAWPAL

Platform adopsi hewan berbasis Laravel yang menghubungkan shelter dengan calon adopter. Calon adopter dapat menjelajahi hewan, mengajukan adopsi, dan memantau status permohonan. Shelter dapat mengelola data hewan, permohonan, catatan kesehatan, dan jadwal pertemuan.

## Fitur

- Katalog hewan dengan pencarian dan filter kategori (Anjing, Kucing, Kelinci)
- Halaman detail hewan: deskripsi, kesehatan, galeri
- Formulir pengajuan adopsi dengan validasi dan tracking status
- Autentikasi dengan role: admin, shelter, adopter
- Dashboard admin: daftar akun, kategori, permohonan, laporan
- Dashboard shelter: hewan saya, permohonan, kesehatan, jadwal, laporan
- Dashboard adopter: daftar permohonan dan progres adopsi

## Teknologi

- Laravel 13 / PHP 8.3
- MySQL
- PHP, HTML, dan CSS
- Vite

## Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000` atau gunakan virtual host Laragon `http://pawpal.test`.

## Akun demo

| Role    | Email               | Password |
|---------|---------------------|----------|
| Admin   | admin@pawpal.id     | password |
| Shelter | shelter@pawpal.id   | password |
| Adopter | rina@example.com    | password |
