# Hasil Pengujian Kode — Praktikum 11

**Tanggal:** 7 Desember 2026. **Proyek:** `lab10_php_oop` (lanjutan Praktikum 10).

## Pengujian yang benar-benar dijalankan

- Sintaks PHP: 42 dari 42 file lulus (`php -l`).
- `tests/test_oop.php`: LULUS — Pengujian object independen dan Produk selesai. Gunakan php -d zend.assertions=1 -d assert.exception=1 tests/test_oop.php
- `tests/test_auth.php`: LULUS — Pemeriksaan Auth::check() dan Auth::user() selesai.
- `tests/test_keamanan.php`: LULUS — SEMUA PEMERIKSAAN MANDIRI LULUS.

### HTTP smoke test — 20/20 lulus

Pengujian memakai **PHP built-in development server** dengan `tests/router_http.php` sebagai *test harness*. Cookie dan session benar-benar dipakai dalam permintaan HTTP. Role user/admin dalam pengujian ini **disimulasikan** dengan sesi uji, bukan hasil login terhadap MySQL. Proteksi direktori pada test harness menirukan kebijakan `.htaccess` Apache; karena itu **perlu tetap diuji di XAMPP**.

```
LULUS | HTTP 200 | Halaman registrasi
LULUS | HTTP 200 | Halaman login
LULUS | HTTP 200 | Password pendek ditolak
LULUS | HTTP 200 | Email tidak valid ditolak
LULUS | HTTP 200 | Password konfirmasi tidak sama
LULUS | HTTP 302 | Dashboard anonim redirect login
LULUS | HTTP 302 | Profil anonim redirect login
LULUS | HTTP 302 | Tambah artikel anonim redirect login
LULUS | HTTP 302 | Hapus barang anonim redirect login
LULUS | HTTP 404 | Route tidak dikenal 404
LULUS | HTTP 403 | File module tidak dapat diakses langsung
LULUS | HTTP 403 | File konfigurasi tidak dapat diakses langsung
LULUS | HTTP 200 | Session uji user disiapkan
LULUS | HTTP 200 | Dashboard session user terbuka
LULUS | HTTP 200 | Profil session user terbuka
LULUS | HTTP 403 | User ditolak route admin 403
LULUS | HTTP 200 | Session uji admin disiapkan
LULUS | HTTP 200 | Admin membuka halaman admin
LULUS | HTTP 302 | Logout mengalihkan ke login
LULUS | HTTP 302 | Dashboard setelah logout redirect
TOTAL 20/20
```

## Yang belum dapat dibuktikan oleh pengujian ini

- Menyimpan registrasi pengguna baru di MariaDB, melihat isi `password_hash` dan indeks email UNIQUE.
- Memverifikasi login benar/salah terhadap tabel MySQL nyata dan menguji hash yang tersimpan di database.
- Menguji integrasi CRUD lama terhadap MariaDB XAMPP setelah migrasi skema.
- Menguji perilaku `.htaccess` dalam Apache/XAMPP yang digunakan pengguna.
- Mengambil screenshot hasil XAMPP nyata; lampiran sebelumnya berasal dari Praktikum 10.

## Perintah menjalankan pengujian di Windows (CMD)

Masuk ke `C:\xampp\htdocs\lab10_php_oop`, kemudian **jalankan satu perintah per baris**:

```cmd
cd /d C:\xampp\htdocs\lab10_php_oop
tests\JALANKAN_PENGUJIAN_WINDOWS.cmd
tests\JALANKAN_HTTP_WINDOWS.cmd
```

Untuk uji HTTP, Windows harus memiliki **Python** yang dapat dipanggil melalui `python`; skrip memakai PHP di `C:\xampp\php\php.exe`. Test harness hanya digunakan oleh server pengujian dan **jangan dipublikasikan**. Jalankan Apache dan MySQL XAMPP untuk uji sistem yang asli mengikuti `PANDUAN_PENGUJIAN_P11.md`.
