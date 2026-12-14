# Langkah Pengujian dan Screenshot — Praktikum 11

Panduan ini dipakai saat menjalankan Lab10Web di XAMPP, lalu screenshot disimpan untuk laporan Word dan README GitHub. Saya menulisnya sesuai urutan pengerjaan supaya pemeriksaan tidak perlu bolak-balik.

## Sebelum mulai

- Pastikan file proyek sudah dicadangkan dan database `latihan_oop` tetap aman.
- Gunakan Apache port **8080** dan MySQL port **3306** sesuai pengaturan sebelumnya.
- Siapkan folder `C:\xampp\htdocs\lab10_php_oop\screenshots\p11`.
- Screenshot bisa dibuat dengan **Win + Shift + S**, lalu tempel ke Paint (**Ctrl + V**) dan simpan sebagai PNG sesuai nama pada tabel.
- Saat memotret, sertakan URL atau bagian aplikasi yang membuktikan hasilnya; jangan sertakan kata sandi asli.

## Urutan pengujian

### 00. Persiapan XAMPP dan backup
**Yang dilakukan:** Jalankan XAMPP Control Panel. Pastikan Apache dan MySQL berstatus Running. Sebelum mengganti file proyek, buat salinan folder lab10_php_oop dan ekspor database latihan_oop lewat phpMyAdmin.
**Yang dicek:** XAMPP menampilkan Apache dan MySQL aktif.
**Nama screenshot:** `screenshots/p11/00_xampp_aktif.png`
**Catatan:** Jangan menghapus proyek Praktikum 10 atau menimpa database tanpa cadangan.

### 01. Struktur proyek di VS Code
**Yang dilakukan:** Buka folder C:\xampp\htdocs\lab10_php_oop di VS Code. Perluas folder class, module/auth, module/dashboard, module/profil, module/admin, template, database, dan tests.
**Yang dicek:** Auth.php serta modul baru terlihat dan CRUD Praktikum 10 tetap ada.
**Nama screenshot:** `screenshots/p11/01_struktur_proyek.png`
**Catatan:** Sertakan panel Explorer saja agar nama file terbaca.

### 02. Migrasi tabel users
**Yang dilakukan:** Untuk database lama: phpMyAdmin → latihan_oop → SQL → jalankan isi database/migrasi_praktikum_11.sql sekali. Jika membuat database kosong dari nol, impor latihan_oop.sql saja; jangan jalankan kedua cara sekaligus. Buka tab Structure tabel users.
**Yang dicek:** Kolom password_hash dan role tersedia; tabel lama tidak hilang.
**Nama screenshot:** `screenshots/p11/02_struktur_users.png`
**Catatan:** Jangan menjalankan ALTER TABLE yang sama dua kali. Pastikan email unik.

### 03. Form registrasi
**Yang dilakukan:** Buka http://localhost:8080/lab10_php_oop/auth/register melalui Chrome.
**Yang dicek:** Kolom nama, email, password, dan konfirmasi password tampil.
**Nama screenshot:** `screenshots/p11/03_form_registrasi.png`
**Catatan:** Jangan mengisi password asli dalam screenshot.

### 04. Validasi nama dan email
**Yang dilakukan:** Masukkan nama kosong atau alamat email tidak valid. Untuk menguji pemeriksaan server, bila browser menghalangi pengiriman input, uji lewat metode yang aman pada lingkungan lokal.
**Yang dicek:** Form menolak data tidak valid; aplikasi tidak membuat akun.
**Nama screenshot:** `screenshots/p11/04_validasi_registrasi.png`
**Catatan:** Peringatan HTML di browser saja belum membuktikan validasi server.

### 05. Password terlalu pendek
**Yang dilakukan:** Isi nama dan email uji, lalu gunakan password kurang dari 8 karakter. Kirim form.
**Yang dicek:** Registrasi ditolak karena password belum memenuhi panjang minimum.
**Nama screenshot:** `screenshots/p11/05_password_pendek.png`
**Catatan:** Gunakan password uji; sembunyikan isian sebelum screenshot.

### 06. Registrasi akun biasa
**Yang dilakukan:** Daftarkan akun uji baru, misalnya Nama: Mahasiswa Uji dan Email: mahasiswa.uji11@example.com. Gunakan password uji yang kuat dan cocok dengan konfirmasi.
**Yang dicek:** Muncul pesan registrasi berhasil; akun baru dibuat sebagai role user.
**Nama screenshot:** `screenshots/p11/06_registrasi_berhasil.png`
**Catatan:** Pastikan alamat email tersebut belum terdaftar.

### 07. Email duplikat
**Yang dilakukan:** Ulangi registrasi memakai email uji yang baru saja didaftarkan, dengan data lainnya valid.
**Yang dicek:** Sistem menolak email yang sudah digunakan.
**Nama screenshot:** `screenshots/p11/07_email_duplikat.png`
**Catatan:** Jangan membuat data ganda untuk sekadar mengambil screenshot.

### 08. Hash password di phpMyAdmin
**Yang dilakukan:** Di phpMyAdmin buka latihan_oop → users → Browse. Cari akun uji. Lihat kolom password_hash dan role.
**Yang dicek:** Kolom password_hash berupa string hash, bukan teks password; role bernilai user.
**Nama screenshot:** `screenshots/p11/08_hash_password.png`
**Catatan:** Sensor data pribadi selain akun uji; hash boleh dipotong pada gambar.

### 09. Login gagal
**Yang dilakukan:** Buka /auth/login. Masukkan email akun uji yang benar tetapi password yang salah.
**Yang dicek:** Login ditolak dengan pesan umum; dashboard belum dapat dibuka.
**Nama screenshot:** `screenshots/p11/09_login_gagal.png`
**Catatan:** Jangan tampilkan kata sandi pada screenshot.

### 10. Login berhasil dan dashboard
**Yang dilakukan:** Masukkan email dan password akun uji yang benar. Setelah login, buka /dashboard/index.
**Yang dicek:** Dashboard menampilkan nama, email, dan role dari session.
**Nama screenshot:** `screenshots/p11/10_dashboard_login.png`
**Catatan:** Gunakan akun uji, bukan akun pribadi.

### 11. Profil pengguna
**Yang dilakukan:** Saat masih login, buka http://localhost:8080/lab10_php_oop/profil/index.
**Yang dicek:** Profil memperlihatkan nama, email, dan role sesuai sesi.
**Nama screenshot:** `screenshots/p11/11_profil.png`
**Catatan:** Pastikan identitas yang ditampilkan cocok dengan akun uji.

### 12. Session bertahan saat refresh
**Yang dilakukan:** Di dashboard yang sudah login, tekan F5 atau Ctrl+R.
**Yang dicek:** Dashboard tetap dapat diakses tanpa memasukkan password kembali.
**Nama screenshot:** `screenshots/p11/12_refresh_session.png`
**Catatan:** Ambil screenshot setelah halaman selesai dimuat.

### 13. Logout dan proteksi dashboard
**Yang dilakukan:** Tekan Logout. Lalu ketik langsung /dashboard/index pada address bar, atau gunakan browser privat tanpa login.
**Yang dicek:** Pengguna diarahkan ke login. Jika Back menampilkan cache halaman lama, refresh tetap harus menolak akses.
**Nama screenshot:** `screenshots/p11/13_dashboard_tanpa_login.png`
**Catatan:** Bukti terbaik memperlihatkan URL dashboard yang mengalihkan ke login.

### 14. 404 untuk route tak dikenal
**Yang dilakukan:** Buka http://localhost:8080/lab10_php_oop/alamat/tidak-ada.
**Yang dicek:** Router menampilkan pesan 404.
**Nama screenshot:** `screenshots/p11/14_route_404.png`
**Catatan:** Jangan menguji dengan file fisik yang memang ada.

### 15. Hak akses akun user (403)
**Yang dilakukan:** Login dengan akun ber-role user, lalu buka http://localhost:8080/lab10_php_oop/admin/kelola.
**Yang dicek:** Server menolak akses dan menampilkan 403.
**Nama screenshot:** `screenshots/p11/15_role_user_403.png`
**Catatan:** Menyembunyikan menu bukan pengganti pemeriksaan server.

### 16. Uji role admin
**Yang dilakukan:** Daftarkan satu akun uji kedua. Di phpMyAdmin jalankan UPDATE users SET role = 'admin' WHERE email = 'admin.uji11@example.com'; sesuaikan dengan email yang benar-benar didaftarkan. Logout dan login lagi menggunakan akun admin uji lalu buka /admin/kelola.
**Yang dicek:** Halaman admin terbuka hanya untuk akun ber-role admin.
**Nama screenshot:** `screenshots/p11/16_role_admin.png`
**Catatan:** Jangan menyediakan opsi admin di form registrasi publik.

### 17. CRUD lama tetap berjalan
**Yang dilakukan:** Login, lalu buka daftar Artikel, Kategori, Barang, dan Pengguna. Coba satu operasi tambah/ubah/hapus memakai data uji yang aman. Pastikan perubahan data tidak bisa dilakukan dari session yang belum login.
**Yang dicek:** Modul lama tetap berjalan; akses perubahan membutuhkan session.
**Nama screenshot:** `screenshots/p11/17_crud_terlindungi.png`
**Catatan:** Jangan hapus data tugas Praktikum 10; gunakan data uji yang mudah dibedakan.

### 18. Pengujian kode melalui CMD
**Yang dilakukan:** Buka CMD. Jalankan cd /d C:\xampp\htdocs\lab10_php_oop kemudian tests\JALANKAN_PENGUJIAN_WINDOWS.cmd. Jika Python tersedia, jalankan tests\JALANKAN_HTTP_WINDOWS.cmd untuk tes HTTP di server uji.
**Yang dicek:** Catat jumlah tes yang benar-benar lulus pada laptop dan error jika ada.
**Nama screenshot:** `screenshots/p11/18_pengujian_cmd.png`
**Catatan:** Hasil otomatis di lingkungan paket bukan pengganti uji database XAMPP.

## Memeriksa screenshot yang sudah disimpan

Jalankan perintah ini di CMD, masing-masing satu baris:

```cmd
cd /d C:\xampp\htdocs\lab10_php_oop
if not exist "screenshots\p11" mkdir "screenshots\p11"
dir screenshots\p11\*.png /b
```

Jika file belum ada, jangan cantumkan sebagai screenshot hasil pengujian pada laporan. Simpan penjelasan hasilnya dahulu, lalu masukkan gambar asli setelah tes dilakukan.

## Penulisan hasil pada laporan

Gunakan bahasa singkat sesuai yang benar-benar terjadi. Contoh: “Saya membuka halaman registrasi melalui browser. Empat kolom isian tampil dengan baik. Hasilnya saya simpan sebagai Gambar 3.” Jangan menulis “berhasil” jika ada error atau belum diuji.

## Ringkasan nama gambar

| No. | Screenshot | Status |
|---|---|---|
| 00 | `00_xampp_aktif.png` — Persiapan XAMPP dan backup | Belum diisi; tandai setelah diuji |
| 01 | `01_struktur_proyek.png` — Struktur proyek di VS Code | Belum diisi; tandai setelah diuji |
| 02 | `02_struktur_users.png` — Migrasi tabel users | Belum diisi; tandai setelah diuji |
| 03 | `03_form_registrasi.png` — Form registrasi | Belum diisi; tandai setelah diuji |
| 04 | `04_validasi_registrasi.png` — Validasi nama dan email | Belum diisi; tandai setelah diuji |
| 05 | `05_password_pendek.png` — Password terlalu pendek | Belum diisi; tandai setelah diuji |
| 06 | `06_registrasi_berhasil.png` — Registrasi akun biasa | Belum diisi; tandai setelah diuji |
| 07 | `07_email_duplikat.png` — Email duplikat | Belum diisi; tandai setelah diuji |
| 08 | `08_hash_password.png` — Hash password di phpMyAdmin | Belum diisi; tandai setelah diuji |
| 09 | `09_login_gagal.png` — Login gagal | Belum diisi; tandai setelah diuji |
| 10 | `10_dashboard_login.png` — Login berhasil dan dashboard | Belum diisi; tandai setelah diuji |
| 11 | `11_profil.png` — Profil pengguna | Belum diisi; tandai setelah diuji |
| 12 | `12_refresh_session.png` — Session bertahan saat refresh | Belum diisi; tandai setelah diuji |
| 13 | `13_dashboard_tanpa_login.png` — Logout dan proteksi dashboard | Belum diisi; tandai setelah diuji |
| 14 | `14_route_404.png` — 404 untuk route tak dikenal | Belum diisi; tandai setelah diuji |
| 15 | `15_role_user_403.png` — Hak akses akun user (403) | Belum diisi; tandai setelah diuji |
| 16 | `16_role_admin.png` — Uji role admin | Belum diisi; tandai setelah diuji |
| 17 | `17_crud_terlindungi.png` — CRUD lama tetap berjalan | Belum diisi; tandai setelah diuji |
| 18 | `18_pengujian_cmd.png` — Pengujian kode melalui CMD | Belum diisi; tandai setelah diuji |
