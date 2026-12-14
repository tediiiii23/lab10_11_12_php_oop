# Lab10Web — Praktikum 12 (REST API, JSON, Fetch/AJAX)

Proyek lanjutan dari Praktikum 10 dan 11. Fitur CRUD lama, registrasi/login, session, dashboard, dan role admin **tetap dipertahankan**. Praktikum 12 menambahkan endpoint JSON dan halaman daftar artikel interaktif.

**Nama:** Tedi Mulyadi · **NIM:** 312510163 · **Kelas:** I251B

## Menjalankan pada XAMPP
1. Backup folder `C:\xampp\htdocs\lab10_php_oop` sebelum menimpa apa pun.
2. Jalankan Apache dan MySQL/MariaDB. Database lama `latihan_oop` harus berisi tabel `artikel`, `kategori`, dan `users` dari Praktikum 10–11.
3. Jika memakai patch, salin hanya file patch ke proyek lama. Tidak perlu membuat database baru atau menjalankan ALTER TABLE lagi.
4. Buka `http://localhost:8080/lab10_php_oop/artikel/api-demo` (sesuaikan port Apache jika menggunakan 80).
5. Login terlebih dahulu melalui `/lab10_php_oop/auth/login` agar form tambah, ubah, dan hapus tersedia.

## Endpoint
| Method | URL | Fungsi | Perlu login + CSRF |
|---|---|---|---|
| GET | `/lab10_php_oop/api/artikel.php` | Daftar artikel | Tidak |
| GET | `/lab10_php_oop/api/artikel.php?id=1` | Detail artikel | Tidak |
| GET | `/lab10_php_oop/api/artikel.php?resource=kategori` | Pilihan kategori | Tidak |
| POST | `/lab10_php_oop/api/artikel.php` | Tambah artikel | Ya |
| PUT/PATCH | `/lab10_php_oop/api/artikel.php?id=1` | Ubah artikel | Ya |
| DELETE | `/lab10_php_oop/api/artikel.php?id=1` | Hapus artikel | Ya |

Body JSON untuk POST/PUT:
```json
{"judul":"Belajar REST API","isi":"Percobaan Fetch dari JavaScript","kategori_id":1,"status":"draft","tag":"praktikum"}
```

**Contoh respons berhasil GET (data ilustrasi, bukan hasil pengujian server):**
```json
{"success":true,"data":[{"id":1,"judul":"Belajar REST API","isi":"Percobaan Fetch","kategori_id":1,"kategori":"Praktikum PHP","status":"draft","tag":"praktikum"}]}
```

**Contoh respons gagal saat POST tanpa login:** HTTP 401, `{"success":false,"message":"Silakan login terlebih dahulu"}`.

Status yang digunakan: 200 (GET/ubah/hapus), 201 (POST berhasil), 400 (input salah), 401 (belum login), 403 (CSRF ditolak), 404 (ID tidak ditemukan), 405 (method tidak didukung), dan 500 (error server).

## Keamanan
- Query database memakai `Database::all()`, `Database::one()` dan `Database::run()` dengan prepared statement untuk data dinamis, tanpa mengakses properti koneksi private.
- Endpoint tulis memeriksa sesi dan `X-CSRF-Token`; form Fetch menyertakan token dari halaman yang dibuka pada sesi yang sama.
- Teks dari API ditampilkan dengan `textContent`, bukan `innerHTML`, sehingga markup dari data tidak dieksekusi.
- API tidak mengirim password atau hash. Exception internal hanya dicatat pada log server.
- Untuk server publik tetap wajib HTTPS dan peninjauan otorisasi sesuai kebutuhan aplikasi nyata.

## Cara pengujian (kerjakan di komputer XAMPP)
1. GET endpoint: status **200**, body JSON berisi daftar; tabel kosong harus menampilkan `data: []`.
2. POST tanpa login (sesi baru): **401** JSON, bukan redirect.
3. Setelah login, coba submit form judul kosong atau panjang berlebihan: **400** saat request dikirim ke API secara langsung (form browser juga mempunyai validasi dasar).
4. Setelah login, submit artikel valid: **201**. Buktikan artikel muncul di daftar dan tabel phpMyAdmin.
5. Uji method **OPTIONS** ke endpoint: **405**.
6. Matikan MySQL sementara untuk melihat JSON **500** (hanya saat aman melakukannya).
7. Uji gangguan jaringan di DevTools agar pesan error tampil.
8. Simpan artikel dengan teks seperti `<b>contoh</b>`; tampil sebagai teks, bukan HTML tebal.
9. Periksa PUT/PATCH dan DELETE setelah login, berikut token CSRF.
10. Jalankan ulang skrip pengujian Praktikum 11 untuk memastikan tidak ada regresi.

**Penting:** Semua poin di atas adalah prosedur atau hasil yang diharapkan. Belum diklaim sebagai hasil eksekusi pada XAMPP pengguna.

Bukti yang perlu diambil: DevTools Network GET/POST (status dan payload), respons endpoint GET, hasil 401 tanpa login, 400 input salah, 201 data tersimpan, tabel phpMyAdmin, dan tampilan sebelum/sesudah Fetch.

Jawaban 10 soal ada di [`JAWABAN_PEMAHAMAN_P12.md`](JAWABAN_PEMAHAMAN_P12.md).
