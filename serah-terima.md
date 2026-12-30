# Serah terima desain ke developer

Kalau ada yang berbeda antara gambar dan prototype, ikuti [prototype.html](prototype.html).

## Ukuran layar

| Lebar | Perubahan |
| --- | --- |
| Di atas 1000 px | Tata letak penuh, kartu hewan 3 kolom |
| 900 px ke bawah | Kartu 2 kolom, detail dan formulir jadi satu kolom |
| 820 px ke bawah | Ilustrasi beranda pindah ke atas teks, menu dashboard jadi baris yang bisa digeser |
| 560 px ke bawah | Kartu 1 kolom |

## Aturan tiap halaman

| Halaman | Yang harus terjadi |
| --- | --- |
| Katalog | Bisa dicari berdasarkan nama dan disaring berdasarkan jenis. Kalau kosong, tampilkan "Belum ketemu" dan tombol untuk menampilkan semua hewan. |
| Detail hewan | Tombol adopsi hanya muncul kalau statusnya Tersedia. |
| Masuk | Ada dua peran, Pengadopsi dan Shelter. Kata sandi minimal 8 karakter. |
| Formulir | Hanya untuk pengadopsi yang sudah masuk. Telepon 9 sampai 14 angka, alasan minimal 30 karakter. |
| Progres | Lima tahap: Diajukan, Diverifikasi, Disetujui, Meet & Greet, Selesai. Tampilkan giliran siapa sekarang. |
| Atur jadwal | Terbuka setelah permohonan disetujui. Shelter tutup setiap Senin. Jam yang penuh tidak bisa dipilih. |
| Dashboard pengadopsi | Menampilkan misi aktif, jumlah permohonan per status, daftar permohonan, dan rekomendasi hewan. |
| Dashboard shelter | Hanya untuk akun shelter. |

## File yang terkait di repo ini

| Halaman desain | File tampilan |
| --- | --- |
| Beranda | `resources/views/home.php` |
| Katalog | `resources/views/pets/index.php` |
| Detail hewan | `resources/views/pets/show.php` |
| Masuk dan daftar | `resources/views/auth/login.php`, `resources/views/auth/register.php` |
| Formulir adopsi | `resources/views/adoptions/create.php` |
| Progres adopsi | `resources/views/adoptions/show.php` |
| Dashboard pengadopsi | `resources/views/dashboard.php` |
| Dashboard shelter | `resources/views/shelter/dashboard.php` |
| Hewan saya | `resources/views/shelter/pets/index.php`, `resources/views/shelter/pets/form.php` |
| Permohonan | `resources/views/shelter/requests/index.php` |
| Kesehatan | `resources/views/shelter/health/index.php` |
| Jadwal shelter | `resources/views/shelter/schedule/index.php` |
| Laporan | `resources/views/shelter/reports/index.php` |
| Atur jadwal oleh pengadopsi | Belum ada, perlu halaman baru |

**Perlu disepakati tim:** di desain, pengadopsi yang memilih jadwal pertemuan. Di kode sekarang, jadwal disimpan dari sisi shelter (`ShelterScheduleController`).

## Belum didesain

Halaman admin, kategori, profil, dan pengaturan sudah ada di repo, tapi belum punya desain.

## Keadaan komponen

Tombol, kolom isian, dan pilihan punya tampilan biasa, disentuh kursor, ditekan, fokus keyboard, dan nonaktif.

![Keadaan komponen](keadaan-komponen.png)

## Warna, huruf, dan ukuran

Nilainya ada di [tokens.css](tokens.css).

![Aturan desain](aturan-desain.png)

## Aksesibilitas

- Semua tombol dan kolom bisa dipakai dengan keyboard dan punya tanda fokus.
- Pesan kesalahan ditulis dengan teks, tidak hanya warna.
- Animasi berhenti kalau pengguna memilih gerakan minimal di perangkatnya.

## Yang masih contoh

Data hewan, nama orang, lokasi Bandung, dan jam buka shelter hanya contoh. Prototype belum punya server atau database.
