# Website SMK Bangun Nusa Bangsa

Website profil sekolah responsif berbasis PHP 8+, MySQL, HTML, CSS, dan JavaScript tanpa framework tambahan. Disiapkan untuk Apache dan MySQL dari XAMPP di Windows.

## Fitur

- Halaman publik dengan profil, program TKJ, Akuntansi, TKR, berita, serta formulir informasi PPDB.
- Dashboard admin responsif dengan ringkasan berita dan pesan masuk.
- Admin dapat menambah, mengubah, menghapus, dan menerbitkan berita; serta memeriksa dan memperbarui status pesan PPDB.
- Kata sandi admin disimpan sebagai hash, query database menggunakan PDO prepared statements, dan formulir dilindungi token CSRF.
- Logo sekolah dan tiga jurusan tersedia sebagai SVG vektor lokal.

## Menjalankan melalui XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\smkbnb`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka phpMyAdmin di `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih `database/smkbnb.sql`, lalu klik **Import** atau **Go**. Berkas SQL membuat database `smkbnb_website` beserta tabel yang diperlukan. Database bernama `smkbnb` yang mungkin sudah ada tidak diubah.
5. Periksa kredensial database di `config/database.php`. Konfigurasi bawaan cocok dengan instalasi XAMPP umum (`root`, tanpa kata sandi).
6. Buka `http://localhost/smkbnb/` untuk melihat website.
7. Buat akun administrator pertama di `http://localhost/smkbnb/admin/create-admin.php`. Gunakan kata sandi minimal 12 karakter. Halaman ini otomatis terkunci setelah admin pertama berhasil dibuat.
8. Masuk dari `http://localhost/smkbnb/admin/login.php`.

## Mengelola konten

- Berita dapat dikelola dari menu **Berita sekolah** pada panel admin.
- Pesan dari formulir **Jadwalkan konsultasi** masuk ke menu **Pesan PPDB**. Gunakan email/telepon yang tertera untuk menindaklanjuti calon siswa.
- Ubah alamat, nomor telepon, surel, profil, dan materi visual placeholder sesuai data resmi sekolah sebelum website dipublikasikan.

## Logo

File `assets/img/logo-sekolah.svg`, `logo-tkr.svg`, `logo-akuntansi.svg`, dan `logo-tkj.svg` merupakan ilustrasi vektor yang disiapkan berdasarkan referensi yang diberikan. Ganti SVG tersebut dengan berkas logo resmi beresolusi tinggi jika ingin memakai aset persis dari sekolah; nama file saat ini sudah dipakai di halaman website.

## Catatan produksi

Konfigurasi saat ini untuk pengembangan lokal. Sebelum dipublikasikan, gunakan HTTPS, kredensial database khusus dengan hak akses minimum, atur backup database, dan sesuaikan alamat/kontak serta informasi resmi sekolah.
