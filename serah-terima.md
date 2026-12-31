# Serah terima desain ke developer

Acuan utamanya [file Figma](https://www.figma.com/design/s7pYxU7dVLWX3mMSY32kRK/PAWPAL), halaman Desktop. Kalau [prototype.html](prototype.html) berbeda, ikuti Figma karena file itu versi awal.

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
| Masuk | Setelah masuk, adopter, shelter, dan admin dibawa ke dashboard masing-masing. Kalau email atau password salah, tampilkan pesan kesalahan. |
| Daftar | Akun baru menjadi adopter. Password minimal 6 karakter dan harus diulang. |
| Formulir | Hanya untuk adopter yang sudah masuk. Telepon 9 sampai 14 angka, alasan minimal 30 karakter. |
| Progres | Lima tahap: Diajukan, Diverifikasi, Disetujui, Meet & Greet, Selesai. Tampilkan giliran siapa sekarang. |
| Dashboard adopter | Menampilkan misi aktif, jumlah permohonan per status, daftar permohonan, dan rekomendasi hewan. |
| Profil | Nama dan email bisa diubah, peran tidak bisa. Setelah disimpan muncul "Profil berhasil disimpan." |
| Pengaturan | Isi password saat ini, password baru, dan konfirmasinya. Setelah disimpan muncul "Password berhasil diubah." |
| Dashboard shelter | Hanya untuk akun shelter. |
| Hewan saya | Shelter bisa menambah, mengubah, dan menghapus hewan. Sebelum dihapus, tampilkan konfirmasi. |
| Kesehatan | Shelter bisa menambah catatan kesehatan untuk hewannya. |
| Jadwal | Shelter yang mengatur jadwal pertemuan. |
| Halaman admin | Hanya untuk akun admin. Permohonan hanya bisa dilihat. Sebelum akun atau kategori dihapus, tampilkan konfirmasi. |

## File yang terkait di repo ini

| Halaman desain | File tampilan |
| --- | --- |
| Beranda | `resources/views/home.php` |
| Katalog | `resources/views/pets/index.php` |
| Detail hewan | `resources/views/pets/show.php` |
| Masuk dan daftar | `resources/views/auth/login.php`, `resources/views/auth/register.php` |
| Formulir adopsi | `resources/views/adoptions/create.php` |
| Progres adopsi | `resources/views/adoptions/show.php` |
| Dashboard adopter | `resources/views/dashboard.php` |
| Dashboard shelter | `resources/views/shelter/dashboard.php` |
| Hewan saya | `resources/views/shelter/pets/index.php`, `resources/views/shelter/pets/form.php` |
| Permohonan | `resources/views/shelter/requests/index.php` |
| Kesehatan | `resources/views/shelter/health/index.php` |
| Jadwal shelter | `resources/views/shelter/schedule/index.php` |
| Laporan | `resources/views/shelter/reports/index.php` |
| Dashboard admin | `resources/views/admin/dashboard.php` |
| Daftar akun admin | `resources/views/admin/accounts/index.php`, `resources/views/admin/accounts/form.php` |
| Kategori admin | `resources/views/categories/index.php`, `resources/views/categories/form.php` |
| Permohonan admin | `resources/views/admin/requests.php` |
| Laporan admin | `resources/views/admin/reports.php` |
| Profil | `resources/views/profile.php` (branch `frontend`) |
| Pengaturan | `resources/views/settings.php` (branch `frontend`) |

## Batas prototype

- Pilihan di dropdown Tambah hewan, Ubah hewan, dan Tambah catatan kesehatan belum bisa dibuka.
- Setelah permohonan Dimas diputuskan, tombol Setujui dan Tolak untuk Rina di layar itu belum tersambung.
- Data yang diketik tidak tersimpan.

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

Data hewan, nama orang, dan tanggal hanya contoh. Prototype belum punya server atau database.
