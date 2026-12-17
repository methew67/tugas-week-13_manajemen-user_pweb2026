# Login Multi User Level dengan PHP dan MySQLi

Implementasi sistem login multi user level menggunakan PHP dan MySQLi dengan pengamanan prepared statements, proteksi sesi per level, dan hashing password.

## Struktur File
- `database.sql` — Skema database `multi_user` dan tabel `user` (`id`, `nama`, `username`, `password`, `level`) beserta akun contoh.
- `koneksi.php` — Konfigurasi koneksi ke MySQLi.
- `index.php` — Halaman form login.
- `cek_login.php` — Proses autentikasi dan pengalihan halaman sesuai level user.
- `auth_check.php` — Helper validasi sesi dan level akses.
- `halaman_admin.php` — Dashboard untuk level `admin`.
- `halaman_pegawai.php` — Dashboard untuk level `pegawai`.
- `halaman_pengurus.php` — Dashboard untuk level `pengurus`.
- `logout.php` — Menghapus sesi dan mengembalikan ke halaman login.
- `style.css` — Styling antarmuka login dan dashboard.

## Cara Menjalankan (XAMPP / Laragon)
1. Letakkan folder project ini di `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan **Apache** dan **MySQL**.
3. Buka **phpMyAdmin**, lalu import file `database.sql`.
4. Sesuaikan kredensial database di `koneksi.php` jika berbeda dari default (`root` tanpa password).
5. Buka browser dan akses `http://localhost/tugas-week-13-login%20multi%20akun%20sql/`.

## Akun Demo
| Level | Username | Password |
| :--- | :--- | :--- |
| `admin` | `admin` | `admin123` |
| `pegawai` | `pegawai` | `pegawai123` |
| `pengurus` | `pengurus` | `pengurus123` |
