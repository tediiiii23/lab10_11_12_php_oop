# Praktikum 12 — Jawaban Pertanyaan Pemahaman

**Nama:** Tedi Mulyadi  
**NIM:** 312510163  
**Kelas:** I251B  
**Mata kuliah:** Pemrograman Web

## 1. Apa perbedaan API dan REST API?
API adalah cara agar dua sistem bisa saling berkomunikasi. REST API merupakan salah satu bentuk API yang dirancang berdasarkan resource dan umumnya menggunakan HTTP, misalnya saat mengakses daftar artikel melalui endpoint tertentu.

## 2. Apa fungsi endpoint?
Endpoint adalah alamat yang dituju aplikasi saat meminta atau mengirim data. Misalnya, `/lab10_php_oop/api/artikel.php` digunakan untuk berkomunikasi dengan data artikel.

## 3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.
GET digunakan untuk membaca data. POST untuk menambahkan data baru. PUT biasanya mengganti seluruh data sebuah resource, sedangkan PATCH hanya memperbarui bagian tertentu. DELETE digunakan untuk menghapus data.

## 4. Mengapa API sering menggunakan JSON?
JSON cukup ringan, formatnya jelas, dan bisa diproses oleh banyak bahasa pemrograman. Karena itu, data dari PHP mudah diterima dan ditampilkan kembali oleh JavaScript.

## 5. Apa perbedaan request body JSON dengan form-urlencoded?
JSON mengirim data menggunakan struktur objek atau array, misalnya `{"judul":"Belajar API"}`, dengan header `application/json`. Sementara itu, form-urlencoded memakai pasangan `key=value` yang dipisahkan dengan `&`, misalnya `judul=Belajar+API&status=draft`.

## 6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?
Fetch tidak otomatis gagal hanya karena server mengirim status 400 atau 500. Dengan memeriksa `response.ok`, aplikasi bisa membedakan respons berhasil dari respons gagal lalu menampilkan pesan yang tepat.

## 7. Apa fungsi JSON.stringify() dan response.json()?
`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim ke server. `response.json()` membaca body respons JSON dan menguraikannya menjadi nilai JavaScript. Proses `response.json()` bersifat asynchronous.

## 8. Mengapa POST harus divalidasi di server?
Data dari browser dapat dimodifikasi, termasuk dengan alat pengujian API. Karena itu, server harus memastikan isian benar, batas panjang sesuai, kategori tersedia, dan pengguna mempunyai izin sebelum data disimpan.

## 9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?
Browser dapat mengirim cookie sesi secara otomatis. Tanpa perlindungan, website lain dapat mencoba memicu permintaan perubahan data atas nama pengguna yang masih login. Token CSRF membantu memastikan permintaan benar-benar berasal dari halaman aplikasi yang sah.

## 10. Apa perbedaan status 401, 403, 404, dan 500?
**401 Unauthorized** berarti pengguna belum terautentikasi. **403 Forbidden** berarti akses ditolak meskipun permintaan dikenali, misalnya token CSRF tidak sesuai. **404 Not Found** menunjukkan resource tidak ditemukan. **500 Internal Server Error** menunjukkan terjadi masalah di sisi server.

---

Jawaban di atas merupakan penjelasan ulang materi Praktikum 12 dengan bahasa sendiri. Hasil pengujian aplikasi harus dibuktikan dari lingkungan XAMPP ketika dijalankan.
