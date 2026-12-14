# Jawaban Pertanyaan Pemahaman Praktikum 11

**Nama:** Tedi Mulyadi | **NIM:** 312510163 | **Kelas:** I251B

1. **Autentikasi dan otorisasi.** Autentikasi memeriksa siapa penggunanya melalui login. Otorisasi menentukan halaman atau tindakan apa yang boleh dilakukan setelah identitasnya diketahui.
2. **Mengapa password tidak disimpan sebagai teks biasa?** Jika database bocor, password asli bisa langsung dibaca. Hash satu arah mengurangi risiko tersebut karena aplikasi tidak menyimpan password aslinya.
3. **`password_hash()` dan `password_verify()`.** `password_hash()` membuat hash saat registrasi; `password_verify()` mengecek kecocokan password saat login dengan hash yang tersimpan.
4. **Fungsi `session_start()`.** Memulai atau melanjutkan session, sehingga `$_SESSION` bisa digunakan. Fungsi dijalankan sebelum output agar header/cookie session dapat dikirim tanpa error “headers already sent”.
5. **Alasan `session_regenerate_id(true)`.** Mengganti ID session setelah login untuk mengurangi risiko session fixation; parameter `true` menghapus data session lama yang terkait ID sebelumnya.
6. **Data yang layak disimpan.** ID pengguna, nama, email, dan role yang dibutuhkan aplikasi. Jangan simpan password asli atau hash password ke session.
7. **Pemeriksaan dashboard di server.** Tampilan menu bisa dimanipulasi atau URL bisa diketik langsung. Karena itu server wajib memeriksa status login pada setiap route terlindungi.
8. **Menyembunyikan menu vs pembatasan route.** Menyembunyikan menu hanya mengubah tampilan. Pemeriksaan route memastikan server benar-benar menolak akses yang tidak berhak.
9. **Mengapa admin tidak dipilih saat registrasi publik?** Supaya pengunjung tidak bisa memberi dirinya hak admin. Role default registrasi adalah `user`; penunjukan admin dilakukan melalui pengelola yang berwenang.
10. **Alur login hingga dashboard.** Form mengirim email/password dengan POST, server mencari email pada tabel users, `password_verify()` mengecek hash, ID session diregenerasi, data user disimpan di `$_SESSION`, kemudian halaman dashboard terbuka melalui pemeriksaan login.
