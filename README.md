# TemuKampus

**Sistem Informasi Barang Hilang dan Temuan Berbasis Web**

TemuKampus adalah aplikasi berbasis web yang dikembangkan untuk membantu mahasiswa melaporkan, mencari, dan mengklaim barang hilang maupun barang temuan di lingkungan kampus.

## Fitur Utama

### Mahasiswa

- Registrasi dan login akun mahasiswa.
- Melihat dan mencari laporan barang.
- Membuat laporan barang hilang dan ditemukan.
- Melihat dan mengelola laporan pribadi.
- Mengajukan klaim barang temuan.
- Melihat status pengajuan klaim.

### Admin

- Login sebagai administrator.
- Melihat seluruh laporan mahasiswa.
- Memverifikasi dan menolak laporan.
- Melihat dan mengelola pengajuan klaim.
- Menyetujui atau menolak klaim.
- Menandai proses klaim sebagai selesai.

## Teknologi

- PHP 8.2+
- CodeIgniter 4
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- REST API

## Persyaratan Sistem

- PHP 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Ekstensi PHP yang dibutuhkan CodeIgniter 4.

## Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/mochraihan0/temukampus.git
   ```

2. Masuk ke direktori project:

   ```bash
   cd temukampus
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp env .env
   ```

   Pada Windows, file `env` juga dapat disalin secara manual dan diubah namanya menjadi `.env`.

5. Atur konfigurasi database pada `.env` sesuai lingkungan lokal.

6. Buat database MySQL dengan nama:

   ```text
   temukampus_db
   ```

7. Import struktur dan data database yang disediakan bersama dokumentasi project.

8. Jalankan aplikasi:

   ```bash
   php spark serve
   ```

9. Buka aplikasi melalui:

   ```text
   http://localhost:8080
   ```

## Endpoint API Utama

| Method | Endpoint             | Fungsi               |
| ------ | -------------------- | -------------------- |
| POST   | `/api/register`      | Registrasi mahasiswa |
| POST   | `/api/login`         | Login                |
| GET    | `/api/me`            | Profil pengguna      |
| POST   | `/api/logout`        | Logout               |
| GET    | `/api/reports`       | Daftar laporan       |
| POST   | `/api/reports`       | Membuat laporan      |
| GET    | `/api/my-reports`    | Laporan pribadi      |
| POST   | `/api/claims`        | Mengajukan klaim     |
| GET    | `/api/claims`        | Daftar klaim pribadi |
| GET    | `/api/admin/reports` | Daftar laporan admin |
| GET    | `/api/admin/claims`  | Daftar klaim admin   |

Endpoint yang memerlukan autentikasi menggunakan Bearer Token.

## Keamanan

- Password pengguna disimpan menggunakan hashing.
- Autentikasi menggunakan Bearer Token.
- Hak akses dibedakan berdasarkan role mahasiswa dan admin.
- Laporan harus diverifikasi admin sebelum ditampilkan secara publik.
- Pengajuan klaim diproses melalui verifikasi admin.
- File `.env` tidak disertakan dalam repository.

## Pengembang

Project ini dikembangkan sebagai tugas kelompok mata kuliah dengan tema Sistem Informasi Barang Hilang dan Temuan Berbasis Web.

Repository: https://github.com/mochraihan0/temukampus
