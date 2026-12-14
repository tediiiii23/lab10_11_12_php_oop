# Jawaban 14 Pertanyaan Pemahaman — Praktikum 10

## 1. Perbedaan class dan object
Class adalah rancangan berisi property dan method, sedangkan object adalah hasil pembuatan dari class. Contohnya class Mobil dan $mobilA = new Mobil().

## 2. Constructor
__construct() dipanggil otomatis saat object dibuat dengan new; biasanya mengisi nilai awal property.

## 3. Visibility
public bisa diakses dari luar class; private hanya dari class yang mendeklarasikannya; protected dapat diakses dari class itu dan class turunan.

## 4. $this
$this menunjuk object yang sedang menjalankan method, misalnya $this->warna.

## 5. Class library
File class pada umumnya hanya berisi definisi; tanpa membuat object atau memanggil method pencetak output, tidak ada halaman yang dihasilkan.

## 6. Alur class Form
Muat Form.php dengan require_once, buat object Form, panggil addField untuk setiap field, lalu displayForm untuk menghasilkan HTML form.

## 7. Tanggung jawab class Database
Mengatur koneksi dan operasi SQL seperti membaca, menambah, mengubah, dan menghapus data; query berinput memakai prepared statement.

## 8. Config terpisah
Pengaturan host, user, dan database bisa diperbarui tanpa mengubah kode class serta bisa digunakan kembali di beberapa modul.

## 9. Module dan template
Module menampung isi dan logika fitur, sedangkan template menyediakan header, navigasi, dan footer yang dipakai bersama.

## 10. Front controller
index.php menerima request aplikasi, membaca route, memuat class/template, dan menampilkan modul yang dituju.

## 11. .htaccess
Apache mod_rewrite memindahkan permintaan URL yang bukan file/folder nyata ke index.php sehingga alamat lebih rapi.

## 12. Whitelist route
Untuk membatasi file yang boleh dimuat melalui URL dan menolak rute tak dikenal dengan 404 sehingga tidak memuat file sembarang.

## 13. SQL injection
Input yang digabung ke string SQL bisa menyisipkan perintah berbahaya; prepared statement memisahkan nilai parameter dari struktur SQL.

## 14. Alur request
Browser → Apache/.htaccess → index.php → whitelist router → template header/sidebar → module → class Form/Database → footer → HTML ke browser.
