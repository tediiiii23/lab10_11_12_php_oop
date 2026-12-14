# Panduan Pengujian Praktikum 11 — SIM-Praktikum

Jalankan setelah impor SQL pada XAMPP. Catat hasil **nyata** dan screenshot. Jangan memasukkan password asli ke screenshot atau repository.

| No | Skenario | Hasil yang diharapkan | Nama screenshot |
|---|---|---|---|
| 1 | Buka `/auth/register` | Form tampil | `01_registrasi.png` |
| 2 | Kirim kosong / email salah | Validasi menolak | `02_validasi_email.png` |
| 3 | Password kurang 8 | Ditolak | `03_password_pendek.png` |
| 4 | Registrasi email yang sama | Pesan email terdaftar | `04_email_duplikat.png` |
| 5 | Registrasi valid, lihat phpMyAdmin | `password_hash` berisi hash, role user | `05_hash_database.png` |
| 6 | Login password salah | Pesan umum login gagal | `06_login_gagal.png` |
| 7 | Login benar | Dashboard tampil | `07_dashboard.png` |
| 8 | Logout lalu buka dashboard | Redirect login | `08_dashboard_tanpa_login.png` |
| 9 | Login kembali lalu refresh dashboard | Session masih aktif | `09_refresh_dashboard.png` |
| 10 | Logout | Login kembali diperlukan | `10_logout.png` |
| 11 | Buka `/halaman/tidak-terdaftar` | 404 | `11_route_404.png` |
| 12 | Akun user membuka `/admin/kelola` | 403; ubah role admin lewat SQL lalu login ulang dan akses sukses | `12_role_403.png`, `13_role_admin.png` |

Tambahan sesuai bagian pengumpulan: `00_struktur_folder.png`, `14_profil.png`, dan screenshot hasil CRUD lama setelah login. Simpan ke `screenshots/p11/`.

## Pemeriksaan server

1. Di browser `http://localhost:8080/lab10_php_oop/auth/register`.
2. Registrasikan email uji yang belum ada, password minimal 8 karakter.
3. Setelah berhasil, cek di phpMyAdmin tabel `latihan_oop.users` (jangan tampilkan password asli).
4. Buka `/auth/login`, coba login salah, lalu benar.
5. Saat login benar, `/dashboard/index` dan `/profil/index` menampilkan identitas dari session.
6. Logout di `/auth/logout`, tekan Back; refresh/dashboard request harus kembali memerlukan login.
7. Uji `POST` tambah/ubah/hapus di modul Artikel/Kategori/Barang setelah login untuk memastikan Praktikum 10 tetap bekerja.
8. Uji akun biasa di `/admin/kelola`; server menampilkan HTTP 403.
9. Jalankan `UPDATE users SET role='admin' WHERE email='EMAIL_UJI_ANDA';` di phpMyAdmin untuk akun uji, logout dan login lagi; coba route admin.

## Kendala dan solusi yang bisa dicatat jika benar-benar terjadi

- **Headers already sent:** letakkan `session_start()` sebelum output; dalam proyek ini `ob_start()` mempertahankan kompatibilitas redirect dari modul CRUD lama.
- **404 untuk URL auth:** periksa `.htaccess`, `RewriteBase /lab10_php_oop/`, `mod_rewrite` dan port Apache.
- **Login akun lama gagal:** data Praktikum 10 lama tidak punya hash; daftarkan akun uji baru atau lakukan proses reset hash yang aman, jangan menulis password mentah di database.

Isi hasil/skor pengujian hanya setelah dijalankan di komputer sendiri.
