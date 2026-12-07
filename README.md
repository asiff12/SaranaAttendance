# Absensi Karyawan Outsorcing (OS)
Aplikasi web sederhana untuk mencatat kehadiran karyawan outsourcing berdasarkan lokasi penempatan (site). Dibuat dengan Laravel, MySQL, dan Bootstrap 5.

## Fitur 
1. Data karyawan: ID karyawan, nama lengkap, dan site penempatan.
2. Absen masuk dan pulang: karyawan dipilih dari daftar (dikelompokkan per site). Tanggal dan jam dicatat otomatis oleh server.
3. Validasi absensi:
    Absen masuk lebih dari sekali pada hari yang sama ditolak.
    Absen pulang lebih dari sekali pada hari yang sama ditolak.
    Absen pulang sebelum absen masuk ditolak.
4. Riwayat dan rekap: menampilkan nama, site, tanggal, jam masuk, dan jam pulang, dengan filter tanggal dan site serta pagination.
5. Tampilan responsif: dapat digunakan dari komputer maupun ponsel.

## Teknologi 
1. PHP 8.4.21 dan Laravel 13
2. MySQL
3. Bootstrap 5.3 (via CDN, tanpa build frontend)

## Instalasi
syarat : terpasang PHP, Composer, MySQL.
1. git clone <URL-REPOSITORY>
2. cd <NAMA-FOLDER>
3. composer install
4. cp .env.example .env
5. php artisan key:generate

untuk database :
CREATE DATABASE absensi_os CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

sesuaikan bagian berikut di .env :
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_os (bebas)
DB_USERNAME=root
DB_PASSWORD=

jalankan migration dan seeder
php artisan migrate --seed
php artisan serve

Buka http://127.0.0.1:8000

## Data contoh(Seeder)

| ID | Nama | Site |
|---|---|---|
| OS-001 | Budi Santoso | Site Jakarta |
| OS-002 | Siti Rahayu | Site Jakarta |
| OS-003 | Agus Prasetyo | Site Jakarta |
| OS-004 | Dewi Lestari | Site Surabaya |
| OS-005 | Rudi Hartono | Site Surabaya |
| OS-006 | Nina Wulandari | Site Surabaya |

## Struktur data

|Tabel | Kolom utama |
|---|---|
| sites |	id, name (unik) |
| employees |	id, employee_code (unik), full_name, site_id (FK ke sites) |
| attendances | id, employee_id (FK ke employees), date, check_in_at, check_out_at (nullable) |

## Keputusan desain
1. Satu baris per karyawan per hari. Baris attendances dibuat saat absen masuk, lalu check_out_at diisi saat absen pulang.
2. Validasi dijaga di database. Unique constraint (employee_id, date) mencegah absen masuk ganda, termasuk jika dua request datang bersamaan. Absen pulang memakai update bersyarat (WHERE check_out_at IS NULL) agar tidak tertimpa.
3. Waktu selalu dari server. Tanggal dan jam dicatat lewat now() di server, bukan dari input pengguna, sehingga tidak bisa dimanipulasi dari form.
4. Zona waktu Asia/Jakarta. Perlu diatur dengan benar karena kolom date dihitung dari waktu server. Dengan UTC, absen sebelum pukul 07.00 WIB akan tercatat pada tanggal sebelumnya.
5. Bootstrap via CDN. Tidak perlu npm install atau build, sehingga proyek mudah dijalankan penilai. Membutuhkan koneksi internet saat membuka halaman.

## Alur pengunaan 
1. Buka halaman Absen, pilih karyawan, lalu klik Absen Masuk atau Absen Pulang.
2. Pesan keberhasilan atau penolakan tampil di bagian atas halaman.
3. Buka halaman Riwayat untuk melihat rekap dan memfilter berdasarkan tanggal dan site.

## Batasan 
1. Tidak ada login: siapa pun yang membuka aplikasi dapat memilih karyawan mana pun. Sesuai lingkup tugas, autentikasi tidak dibuat. Untuk penggunaan nyata, perlu login per karyawan atau verifikasi lain (misalnya PIN atau lokasi).
2. Satu hari hanya satu sesi masuk dan pulang per karyawan (tidak mendukung shift ganda dalam sehari).
3. Belum ada fitur tambah atau ubah data karyawan lewat antarmuka; data diisi lewat seeder.

## Pengembangan lanjutan
1. Login dan pembatasan akses per karyawan
2. Ekspor riwayat ke CSV atau Excel
3. Status kehadiran (tepat waktu, terlambat) dan hitung durasi kerja
4. CRUD karyawan dan site
5. Feature test untuk validasi absensi
