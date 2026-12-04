# SIM Surat Izin Kegiatan dan Observasi Mahasiswa

Sistem informasi berbasis web untuk mengelola pengajuan surat izin kegiatan dan surat izin observasi mahasiswa secara online. Tugas akhir mata kuliah Pemrograman Web 2, UIN Mahmud Yunus Batusangkar, Fakultas Ekonomi dan Bisnis Islam.

## Anggota Kelompok 4

- (RAIHAN KHADAFI / 2330407022)
- (MUHAMMAD RIDWAN / 2430407027)
- (KHOSNUL KHOTIMAH / 2430407022)

## Fitur

**Mahasiswa**
- Daftar akun, login, dan logout
- Mengajukan surat izin kegiatan atau observasi beserta lampiran
- Memantau status pengajuan dan melihat catatan revisi atau penolakan
- Memperbaiki dan mengajukan ulang pengajuan yang perlu revisi
- Mengunduh surat yang disetujui dalam bentuk PDF

**Admin Prodi**
- Dashboard ringkasan pengajuan
- Rekap pengajuan dengan pencarian dan filter (status, jenis)
- Verifikasi berkas atau mengembalikan pengajuan untuk revisi dengan catatan

**Pimpinan**
- Menyetujui atau menolak pengajuan yang sudah diverifikasi admin
- Nomor surat dibuat otomatis saat disetujui

## Alur Status

`Diajukan` -> `Diverifikasi` (atau `Perlu Revisi` lalu diajukan ulang) -> `Disetujui` atau `Ditolak`

## Teknologi

Laravel, Laravel Breeze (autentikasi), Blade, Bootstrap 5, MySQL, barryvdh/laravel-dompdf.

## Cara Menjalankan

Kebutuhan: PHP 8.2 atau lebih baru, Composer, Node.js, MySQL (misalnya lewat Laragon).

1. Salin proyek ke komputer, lalu buka terminal di folder proyek.
2. Pasang dependensi:

```
composer install
npm install
npm run build
```

3. Salin file pengaturan dan buat kunci aplikasi:

```
copy .env.example .env
php artisan key:generate
```

4. Buat database kosong bernama `surat_izin` (lewat phpMyAdmin), lalu atur bagian database di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=surat_izin
DB_USERNAME=root
DB_PASSWORD=
```

5. Buat tabel dan akun contoh:

```
php artisan migrate --seed
```

6. Jalankan aplikasi, lalu buka `http://127.0.0.1:8000`:

```
php artisan serve
```

## Akun Contoh

Password semua akun: `password`

| Peran | Email |
|---|---|
| Mahasiswa | mahasiswa@contoh.test |
| Admin Prodi | admin@contoh.test |
| Pimpinan | pimpinan@contoh.test |

Mahasiswa baru dapat mendaftar sendiri lewat halaman Register. Akun admin dan pimpinan hanya dibuat lewat seeder.