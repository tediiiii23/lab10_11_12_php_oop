# Pemetaan seluruh tugas Praktikum 12

| Tugas dari modul | Implementasi |
|---|---|
| 1. GET dari tabel Praktikum 10 | `api/artikel.php` GET artikel |
| 2. Fetch + loading/empty/error | `assets/js/artikel-api.js` dan `module/artikel/api-demo.php` |
| 3. POST tanpa reload | Form dalam halaman demo + Fetch POST |
| 4. POST hanya login | session check menghasilkan 401 JSON |
| 5. Pengayaan PUT/PATCH/DELETE | Implementasi ketiganya pada endpoint yang sama |
| 6. Dokumentasi request/response | Langkah DevTools di `README_PRAKTIKUM_12.md`; screenshot perlu diambil setelah pengujian asli |
| 7. Pertahankan CRUD dan autentikasi | Integrasi dalam router dan sidebar tanpa mengganti modul sebelumnya |

# 9 skenario pengujian
Lakukan sesuai tabel bagian 9 modul: GET 200; GET kosong; POST 400; POST tanpa login 401; POST valid 201; method lain 405; server rusak 500; Fetch gagal jaringan; HTML sebagai teks. Skenario-skenario ini **belum dinyatakan lulus**, karena belum dijalankan pada XAMPP pengguna.

# Cara pasang patch
Backup project lama lebih dahulu. Salin isi folder `PATCH_P12/` ke `C:\xampp\htdocs\lab10_php_oop\`, dengan overwrite hanya untuk file yang tercantum pada `DAFTAR_FILE_PATCH.txt`. Jangan mengimpor database baru.
