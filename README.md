# Joyverse (Sistem Informasi Pendataan Sewa PlayStation)

Aplikasi web pendataan dan operasional penyewaan konsol PlayStation (PS3, PS4, PS5) berbasis CodeIgniter 3.1.13 dengan kontrol akses RBAC (Role-Based Access Control).

Fitur utama yang tersedia:
- Autentikasi dan pembagian hak akses menu per role (Administrator, Kasir / Operator, Pemilik / Pimpinan).
- Pengelolaan master unit PlayStation, paket & tarif sewa, dan data pelanggan.
- Pencatatan transaksi sewa (check-in, tambah durasi/extend, dan check-out) dengan pembaruan status unit otomatis.
- Dashboard ringkasan performa dan laporan keuangan dengan filter tanggal serta ekspor CSV.
- Halaman beranda publik (`/welcome`) dan pengaturan profil pengguna (`/profile`).

## Kebutuhan Sistem

- PHP 8.x (disarankan PHP 8.3) dengan ekstensi `mysqli`
- MySQL / MariaDB
- Web server (Apache/XAMPP atau PHP built-in server)

## Langkah Instalasi Lokal

1. Clone repository ini:
   ```bash
   git clone https://github.com/jagadw/rentalps.git
   cd rentalps
   ```

2. Import database `database/db_rental_ps.sql` ke MySQL/MariaDB (lewat phpMyAdmin atau CLI):
   ```bash
   mysql -u root -p < database/db_rental_ps.sql
   ```
   File SQL sudah membuat database `db_rental_ps` beserta tabel dan data awal.

3. Sesuaikan konfigurasi koneksi database di `application/config/database.php` (username, password, dan hostname sesuai environment lokal).

4. Jalankan aplikasi menggunakan PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
   Atau letakkan folder project di `htdocs` (jika memakai XAMPP) lalu akses melalui browser.

5. Buka `http://localhost:8000` untuk ke landing page atau `http://localhost:8000/index.php/auth` untuk halaman login.

## Daftar Akun Uji Coba

| Role | Email | Password | Akses Modul |
| :--- | :--- | :--- | :--- |
| Administrator | `admin@gmail.com` | `admin123` | Semua modul (Dashboard, Role, User, Unit PS, Paket, Pelanggan, Transaksi, Laporan, Profil) |
| Kasir / Operator | `kasir@gmail.com` | `password123` | Dashboard, Data Pelanggan, Transaksi Sewa, Profil Saya |
| Pemilik / Pimpinan | `owner@gmail.com` | `password123` | Dashboard, Laporan Keuangan (termasuk Ekspor CSV), Profil Saya |
