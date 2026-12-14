| Identitas | Keterangan |
|---|---|
| Nama | Tedi Mulyadi |
| NIM | 312510163 |
| Kelas | I251B |
| Mata kuliah | Pemrograman Web |
| Dosen | Agung Nugroho, S.Kom., M.Kom. |

# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

## Tentang proyek

Praktikum 11 melanjutkan aplikasi PHP OOP dan modular dari Praktikum 10. Saya menambahkan registrasi, login, logout, dashboard, profil, dan pembatasan hak akses tanpa membuat proyek baru. CRUD artikel, kategori, pengguna, dan barang tetap digunakan sebagai bagian dari pengujian.

## Teknologi

PHP 8.2, Apache XAMPP pada port 8080, MariaDB 10.4 pada port 3306, MySQLi, HTML/CSS, dan session PHP.

## Menjalankan proyek di XAMPP

1. Letakkan proyek pada `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Gunakan database `latihan_oop` yang sudah dibuat pada Praktikum 10; buat backup terlebih dahulu.
4. Pada tabel `users` yang **belum memiliki** kolom autentikasi, jalankan migrasi berikut **sekali saja**. Jangan jalankan ulang jika kolomnya sudah ada.

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

5. Periksa konfigurasi database pada `config.php`, kemudian buka `http://127.0.0.1:8080/lab10_php_oop/auth/register`.
6. Daftarkan akun biasa, lalu login melalui `/auth/login`. Role awal selalu `user`, bukan `admin`.

## Route penting

| URL (setelah `/lab10_php_oop/`) | Kegunaan | Akses |
|---|---|---|
| `auth/register` | Registrasi akun | Publik |
| `auth/login` | Login | Publik |
| `auth/logout` | Keluar dari akun | Login |
| `dashboard/index` | Dashboard | Login |
| `profil/index` | Profil pengguna | Login |
| `admin/kelola` | Halaman khusus admin | Admin |
| `artikel/index` | Daftar artikel | Publik |
| `artikel/tambah`, `artikel/ubah`, `artikel/hapus` | CRUD artikel | Login |
| `kategori/*`, `barang/*`, `user/*` | Modul CRUD lama | Sesuai pengamanan router |

## Struktur bagian utama

```text
lab10_php_oop/
├── class/               # Database.php, Form.php, Auth.php
├── module/
│   ├── auth/            # register.php, login.php, logout.php
│   ├── dashboard/       # index.php
│   ├── profil/          # index.php
│   ├── admin/           # kelola.php
│   ├── artikel/ kategori/ barang/ user/
├── template/            # header.php, sidebar.php, footer.php
├── tests/               # pengujian CLI dan HTTP
├── config.php
├── index.php            # router whitelist dan pemeriksaan akses
└── .htaccess
```

## Cara pengujian

Di CMD, jalankan:

```cmd
cd /d C:\xampp\htdocs\lab10_php_oop
tests\JALANKAN_PENGUJIAN_WINDOWS.cmd
tests\JALANKAN_HTTP_WINDOWS.cmd
```

Jika menjalankan test OOP secara terpisah:

```cmd
"C:\xampp\php\php.exe" -d zend.assertions=1 -d assert.exception=1 "tests\test_oop.php"
```

## Hasil yang saya dapatkan

- Sintaks **42 file PHP** diperiksa tanpa kesalahan.
- Pengujian HTTP **20/20** lulus, mencakup halaman publik, redirect login, 403, 404, dan logout. Sebagian tes HTTP memakai sesi uji, bukan menggantikan uji login database asli.
- Pemeriksaan keamanan **12/12** lulus.
- Test OOP dan Auth selesai tanpa error. Setelah perbaikan script CMD, seluruh pengujian CLI dapat dijalankan dalam satu perintah.
- Registrasi/login dengan akun uji berjalan. Password di database tampil dalam bentuk hash bcrypt (`$2y$...`).
- User biasa ditolak dengan 403 ketika membuka `/admin/kelola`; setelah role akun diubah menjadi admin dan login ulang, route tersebut dapat dibuka.
- Tambah/ubah/hapus artikel dan barang berhasil; tambah/ubah kategori berhasil. Bukti hapus kategori belum tersedia.

## Dokumentasi hasil uji

File screenshot berada di folder `screenshots/` pada paket dokumentasi. Gambar berasal dari pengujian lokal yang dilakukan saat praktikum.

### Apache 8080 dan MariaDB 3306 telah aktif

![Apache 8080 dan MariaDB 3306 telah aktif.](screenshots/01_xampp_mysql_aktif.png)

*Apache 8080 dan MariaDB 3306 telah aktif.*

### Empat tabel Praktikum 10 tetap tersedia

![Empat tabel Praktikum 10 tetap tersedia.](screenshots/02_database_latihan_oop.png)

*Empat tabel Praktikum 10 tetap tersedia.*

### Tabel users sebelumnya hanya memuat id, nama, dan email

![Tabel users sebelumnya hanya memuat id, nama, dan email.](screenshots/03_struktur_users_sebelum.png)

*Tabel users sebelumnya hanya memuat id, nama, dan email.*

### Perintah ALTER TABLE selesai tanpa kesalahan

![Perintah ALTER TABLE selesai tanpa kesalahan.](screenshots/04_sql_migrasi_berhasil.png)

*Perintah ALTER TABLE selesai tanpa kesalahan.*

### Kolom password_hash dan role telah ditambahkan

![Kolom password_hash dan role telah ditambahkan.](screenshots/05_struktur_users_setelah.png)

*Kolom password_hash dan role telah ditambahkan.*

### Form registrasi berhasil dibuka setelah router diperbaiki

![Form registrasi berhasil dibuka setelah router diperbaiki.](screenshots/06_form_registrasi.png)

*Form registrasi berhasil dibuka setelah router diperbaiki.*

### Setelah pendaftaran dan login, dashboard menampilkan pengguna role user

![Setelah pendaftaran dan login, dashboard menampilkan pengguna role user.](screenshots/07_dashboard_user.png)

*Setelah pendaftaran dan login, dashboard menampilkan pengguna role user.*

### Password akun tersimpan sebagai hash bcrypt, bukan teks biasa

![Password akun tersimpan sebagai hash bcrypt, bukan teks biasa.](screenshots/08_password_hash.png)

*Password akun tersimpan sebagai hash bcrypt, bukan teks biasa.*

### Halaman profil memperlihatkan nama, email, dan role

![Halaman profil memperlihatkan nama, email, dan role.](screenshots/09_profil.png)

*Halaman profil memperlihatkan nama, email, dan role.*

### Dashboard tetap muncul setelah refresh dalam sesi login

![Dashboard tetap muncul setelah refresh dalam sesi login.](screenshots/10_session_refresh.png)

*Dashboard tetap muncul setelah refresh dalam sesi login.*

### Setelah logout, aplikasi kembali ke form login

![Setelah logout, aplikasi kembali ke form login.](screenshots/11_logout_login.png)

*Setelah logout, aplikasi kembali ke form login.*

### Akses dashboard setelah logout dialihkan ke halaman login

![Akses dashboard setelah logout dialihkan ke halaman login.](screenshots/12_redirect_anonim.png)

*Akses dashboard setelah logout dialihkan ke halaman login.*

### Akun user mendapat respons 403 saat membuka route admin

![Akun user mendapat respons 403 saat membuka route admin.](screenshots/13_admin_ditolak_403.png)

*Akun user mendapat respons 403 saat membuka route admin.*

### Role akun uji diubah menjadi admin langsung melalui phpMyAdmin

![Role akun uji diubah menjadi admin langsung melalui phpMyAdmin.](screenshots/14_role_admin_database.png)

*Role akun uji diubah menjadi admin langsung melalui phpMyAdmin.*

### Setelah login ulang, dashboard menunjukkan role admin

![Setelah login ulang, dashboard menunjukkan role admin.](screenshots/15_dashboard_admin.png)

*Setelah login ulang, dashboard menunjukkan role admin.*

### Role admin berhasil membuka halaman kelola admin

![Role admin berhasil membuka halaman kelola admin.](screenshots/16_admin_diizinkan.png)

*Role admin berhasil membuka halaman kelola admin.*

### Route yang tidak didaftarkan menampilkan halaman 404

![Route yang tidak didaftarkan menampilkan halaman 404.](screenshots/17_rute_404.png)

*Route yang tidak didaftarkan menampilkan halaman 404.*

### Artikel uji tersimpan pada daftar artikel

![Artikel uji tersimpan pada daftar artikel.](screenshots/18_artikel_ditambah.png)

*Artikel uji tersimpan pada daftar artikel.*

### Kategori Praktikum Web 11 berhasil ditambahkan

![Kategori Praktikum Web 11 berhasil ditambahkan.](screenshots/19_kategori_ditambah.png)

*Kategori Praktikum Web 11 berhasil ditambahkan.*

### Mouse Wireless Logitech M170 berhasil disimpan

![Mouse Wireless Logitech M170 berhasil disimpan.](screenshots/20_barang_ditambah.png)

*Mouse Wireless Logitech M170 berhasil disimpan.*

### Status artikel berhasil diubah menjadi terbit

![Status artikel berhasil diubah menjadi terbit.](screenshots/21_artikel_diubah.png)

*Status artikel berhasil diubah menjadi terbit.*

### Kategori uji diubah menjadi Praktikum PHP

![Kategori uji diubah menjadi Praktikum PHP.](screenshots/22_kategori_diubah.png)

*Kategori uji diubah menjadi Praktikum PHP.*

### Stok barang uji berubah menjadi 20; harga jual tetap 110000

![Stok barang uji berubah menjadi 20; harga jual tetap 110000.](screenshots/23_barang_diubah.png)

*Stok barang uji berubah menjadi 20; harga jual tetap 110000.*

### Dialog konfirmasi muncul sebelum penghapusan barang

![Dialog konfirmasi muncul sebelum penghapusan barang.](screenshots/24_konfirmasi_hapus_barang.png)

*Dialog konfirmasi muncul sebelum penghapusan barang.*

### Barang uji tidak lagi ada di daftar; muncul pesan berhasil dihapus

![Barang uji tidak lagi ada di daftar; muncul pesan berhasil dihapus.](screenshots/25_barang_dihapus.png)

*Barang uji tidak lagi ada di daftar; muncul pesan berhasil dihapus.*

### Artikel uji telah dihapus dan daftar menjadi kosong

![Artikel uji telah dihapus dan daftar menjadi kosong.](screenshots/26_artikel_dihapus.png)

*Artikel uji telah dihapus dan daftar menjadi kosong.*

### Test OOP dijalankan dengan assertion aktif tanpa error

![Test OOP dijalankan dengan assertion aktif tanpa error.](screenshots/27_oop_assertion.png)

*Test OOP dijalankan dengan assertion aktif tanpa error.*