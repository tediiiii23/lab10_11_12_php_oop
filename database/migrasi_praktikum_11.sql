-- JALANKAN SEKALI pada database latihan_oop Praktikum 10 yang sudah ada.
-- Aman untuk tabel users yang sudah terisi: password_hash dibuat nullable.
-- Pengguna lama yang belum memiliki hash harus diberi hash sah melalui prosedur reset,
-- tidak bisa login sampai itu dilakukan. Data pengguna lama tidak dihapus.
USE latihan_oop;
ALTER TABLE users
 ADD COLUMN password_hash VARCHAR(255) NULL,
 ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- Pastikan email UNIQUE, karena registrasi mengandalkannya.
-- Pada base Praktikum 10, kolom email sudah UNIQUE.
-- Jika tabel pengguna kosong, kolom hash dapat dijadikan NOT NULL:
-- ALTER TABLE users MODIFY COLUMN password_hash VARCHAR(255) NOT NULL;
-- Untuk pengujian admin, registrasikan akun biasa terlebih dahulu lalu jalankan:
-- UPDATE users SET role='admin' WHERE email='email_admin_uji@example.com';
