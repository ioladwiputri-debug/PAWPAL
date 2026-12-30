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

## Desain

![Sampul PAWPAL](sampul.png)

PAWPAL adalah website adopsi hewan. Desainnya bertema misi pulang: pengguna memilih hewan, mengajukan adopsi, lalu memantau perjalanannya sampai ke rumah baru.

- **UI/UX:** Reva Almeila Putri
- **Figma:** https://www.figma.com/design/s7pYxU7dVLWX3mMSY32kRK/PAWPAL
- **Prototype web:** unduh [prototype.html](prototype.html), lalu buka di browser. Datanya hanya contoh dan kembali ke awal saat halaman dimuat ulang.
- **Bantuan AI:** sebagian layar di Figma dibuat dengan bantuan AI.
- **Untuk developer:** baca [serah-terima.md](serah-terima.md) dan pakai [tokens.css](tokens.css).

### User flow

![User flow pengadopsi dan shelter](user-flow.png)

### Halaman

| Halaman | Laptop | HP |
| --- | --- | --- |
| Beranda | <img src="beranda.png" width="420" alt="Beranda di laptop"> | <img src="hp-beranda.png" width="140" alt="Beranda di HP"> |
| Katalog | <img src="katalog.png" width="420" alt="Katalog di laptop"> | <img src="hp-katalog.png" width="140" alt="Katalog di HP"> |
| Detail hewan | <img src="detail.png" width="420" alt="Detail hewan di laptop"> | <img src="hp-detail.png" width="140" alt="Detail hewan di HP"> |
| Masuk | <img src="masuk.png" width="420" alt="Masuk di laptop"> | <img src="hp-masuk.png" width="140" alt="Masuk di HP"> |
| Formulir adopsi | <img src="formulir.png" width="420" alt="Formulir adopsi di laptop"> | <img src="hp-formulir.png" width="140" alt="Formulir adopsi di HP"> |
| Progres adopsi | <img src="progres.png" width="420" alt="Progres adopsi di laptop"> | <img src="hp-progres.png" width="140" alt="Progres adopsi di HP"> |
| Atur jadwal | <img src="jadwal.png" width="420" alt="Atur jadwal di laptop"> | <img src="hp-jadwal.png" width="140" alt="Atur jadwal di HP"> |
| Dashboard shelter | <img src="dashboard.png" width="420" alt="Dashboard shelter di laptop"> | <img src="hp-dashboard.png" width="140" alt="Dashboard shelter di HP"> |

### Persona

Masih draf dan belum dicocokkan dengan pengguna sungguhan.

![Persona pengadopsi dan pengelola shelter](persona.png)

### Uji pengguna

Belum dilakukan. Hasilnya akan ditulis di sini setelah diuji ke 3 sampai 5 orang.
