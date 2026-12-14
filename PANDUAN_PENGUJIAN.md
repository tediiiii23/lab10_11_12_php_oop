# Panduan Pengujian Praktikum 10 — Urut dari awal hingga akhir

Semua langkah berikut dipakai untuk pengujian di laptop. **Gambar PHP CLI yang sudah terlampir adalah dokumentasi hasil eksekusi kode**, bukan bukti bahwa Apache/MySQL di laptop sudah diuji. Screenshot selain yang tersedia perlu Mhe ambil dari browser/VS Code setelah diuji.

## Persiapan satu kali
1. Ekstrak folder `lab10_php_oop` ke `C:\xampp\htdocs\lab10_php_oop` (pastikan tidak menjadi folder ganda).
2. Buka folder tersebut lewat **File → Open Folder** di VS Code.
3. Jalankan Apache dan MySQL pada XAMPP. Bila Apache tetap di port **8080** dan MySQL di **3306**, gunakan alamat di bawah. Tidak perlu mengganggu database `latihan1` Praktikum 9.
4. Buka `http://localhost:8080/phpmyadmin/`, klik **Import** dari tingkat server, pilih `database/latihan_oop.sql`, lalu **Import/Go**. SQL sudah memuat perintah membuat database `latihan_oop` dan tabel.
5. Jika DB memakai host/port lain, sesuaikan `config.php`. Jangan unggah sandi database pribadi ke GitHub.
6. Periksa di phpMyAdmin bahwa tabel `users`, `kategori`, `artikel`, dan `data_barang` tersedia.

## Urutan pengujian dan screenshot

| No. | Alamat / tindakan | Hasil yang diperiksa | Nama screenshot |
|---|---|---|---|
| 01 | `http://localhost:8080/lab10_php_oop/Buka folder pada VS Code` | Folder class, module, template terlihat | `01_struktur_project.png` |
| 02 | `http://localhost:8080/lab10_php_oop/mobil.php` | Mobil BMW Biru berubah Merah; Toyota Hijau tetap | `02_mobil.png` |
| 03 | `http://localhost:8080/lab10_php_oop/latihan1_mahasiswa.php` | Tiga mahasiswa ditampilkan; perubahan satu object tidak mengubah yang lain | `03_mahasiswa.png` |
| 04 | `http://localhost:8080/lab10_php_oop/form_input.php` | Text, password, tanggal, select, radio, checkbox, textarea tampil | `04_form_input.png` |
| 05 | `http://localhost:8080/lab10_php_oop/Isi form, pilih 2 hobi lalu Simpan` | Data POST tampil ter-escape; password tidak dicetak | `05_hasil_post.png` |
| 06 | `http://localhost:8080/lab10_php_oop/tes_koneksi.php` | Koneksi database berhasil dan jumlah user tampil | `06_koneksi_db.png` |
| 07 | `http://localhost:8080/lab10_php_oop/user/index` | Daftar user terlihat | `07_users_read.png` |
| 08 | user/tambah → simpan Rina Uji, rina.uji@example.com | Data tersimpan dan muncul pada daftar | `08_users_create.png` |
| 09 | user/index → hapus hanya Rina Uji | Data uji hilang, data lain tetap | `09_users_delete.png` |
| 10 | `http://localhost:8080/lab10_php_oop/artikel/index` | Daftar artikel tampil | `10_artikel_read.png` |
| 11 | artikel/tambah → isi judul, kategori, status, tag, isi → simpan | Artikel masuk ke daftar | `11_artikel_create.png` |
| 12 | artikel/ubah?id=ID_ARTIKEL → ubah judul → simpan | Judul artikel berubah | `12_artikel_update.png` |
| 13 | artikel/index → hapus artikel uji | Artikel uji terhapus | `13_artikel_delete.png` |
| 14 | `http://localhost:8080/lab10_php_oop/kategori/index` | Daftar kategori tampil | `14_kategori_index.png` |
| 15 | kategori/tambah → buat kategori Uji Kelas → simpan; buka ubah | Penambahan dan form ubah berjalan | `15_kategori_form.png` |
| 16 | `http://localhost:8080/lab10_php_oop/barang/index` | Tiga data barang contoh terlihat | `16_barang_read.png` |
| 17 | barang/tambah → Mouse Wireless, Komputer, 50000, 75000, stok 10 | Jumlah barang bertambah | `17_barang_create.png` |
| 18 | barang/ubah?id=ID_MOUSE → ubah harga jual 85000 | Harga jual berubah hanya pada Mouse Wireless | `18_barang_update.png` |
| 19 | barang/index → hapus Mouse Wireless uji | Jumlah barang kembali seperti semula | `19_barang_delete.png` |
| 20 | `http://localhost:8080/lab10_php_oop/admin/rahasia` | Menampilkan halaman 404 | `20_404.png` |
| 21 | form_input.php → kosongkan nama atau isi email salah | Browser/server menolak input tidak valid | `21_validasi.png` |
| 22 | `http://localhost:8080/lab10_php_oop/latihan_produk.php` | Harga Rp75.000 menjadi Rp85.000, stok 10 menjadi 15 | `22_pengayaan_produk.png` |
| 23 | `http://localhost:8080/lab10_php_oop/artikel/index lewat URL bersih` | Halaman terbuka tanpa menulis index.php | `23_htaccess.png` |

**Catatan penting:** Pada route ubah, ganti `ID_ARTIKEL`/`ID_MOUSE` dengan ID nyata dari daftar. Tombol hapus mengirim POST, jadi gunakan tombol pada aplikasi. Pengujian validasi HTML tidak otomatis membuktikan validasi server. Setelah selesai, hapus data uji saja.

## Cara mengambil screenshot
Tekan **Win + Shift + S**, pilih area browser yang memuat alamat URL, hasil, dan pesan status. Simpan PNG sesuai nama pada tabel ke `screenshots/`. Untuk `01_struktur_project.png`, foto Explorer VS Code. Untuk `23_htaccess.png`, tampilkan file `.htaccess` di VS Code dan URL bersih yang berhasil dibuka.

## Ketika ada kendala
- **404 pada URL bersih**: coba `http://localhost:8080/lab10_php_oop/index.php/artikel/index`, lalu periksa `mod_rewrite`, `AllowOverride All`, dan `RewriteBase /lab10_php_oop/`.
- **Koneksi gagal**: cek MySQL hijau di XAMPP, database `latihan_oop`, dan `config.php`.
- **Tabel tidak ditemukan**: pastikan SQL diimpor seluruhnya ke `latihan_oop`.
- **Data ditolak/duplikat**: gunakan email/kategori uji yang belum terdaftar dan isi field wajib.

## Status bukti
Gambar `02_mobil.png`, `03_mahasiswa.png`, dan `22_pengayaan_produk.png` disiapkan dari **output program PHP yang dieksekusi di lingkungan pemeriksaan**. Screenshot lain tidak dibuat-buat: ambil setelah uji lokal selesai. Gambar-gambar ini tidak membuktikan server XAMPP laptop sudah dijalankan.
