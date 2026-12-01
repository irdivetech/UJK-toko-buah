KATALOG BUAH - PHP NATIVE + BOOTSTRAP 5
======================================

FITUR
- Halaman katalog buah untuk pengunjung.
- Tampilan responsive menggunakan Bootstrap 5.
- Login admin menggunakan username dan password statis.
- Session untuk membatasi akses halaman admin.
- Admin dapat menambahkan buah beserta gambar.
- Data produk disimpan dalam satu tabel: produk.
- Layout dibuat menggunakan class Bootstrap seperti container, row, col,
  navbar, card, form-control, dan table-responsive.

LOGIN ADMIN
Username : admin
Password : admin123

CARA MENJALANKAN DI XAMPP
1. Ekstrak folder katalog-buah ke dalam folder C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu impor file database.sql.
   File tersebut otomatis membuat database katalog_buah dan tabel produk.
5. Pastikan pengaturan host, nama database, username, dan password di config.php
   sesuai dengan MySQL lokal. Default XAMPP biasanya root tanpa password.
6. Buka http://localhost/katalog-buah/
7. Untuk masuk admin, pilih Login Admin.

CATATAN BOOTSTRAP
Bootstrap 5.3.3 dimuat melalui CDN. Komputer harus terhubung ke internet
ketika membuka website agar file CSS dan JavaScript Bootstrap dapat dimuat.
CSS custom tambahan berada di assets/css/style.css.

STRUKTUR FILE
- index.php              : katalog buah untuk pengunjung.
- login.php              : form dan proses login admin.
- admin.php              : halaman admin dan proses tambah buah.
- logout.php             : mengakhiri session admin.
- config.php             : koneksi database, session, dan fungsi bantuan.
- database.sql           : database dan tabel produk.
- assets/css/style.css   : CSS custom untuk mempercantik tampilan Bootstrap.
- assets/uploads/        : tempat menyimpan gambar yang diunggah admin.

ALUR SEDERHANA
1. Pengunjung membuka index.php.
2. index.php mengambil daftar buah dari tabel produk.
3. Admin membuka login.php dan memasukkan username serta password.
4. Jika benar, PHP menyimpan status login ke session.
5. admin.php memeriksa session sebelum menampilkan dashboard.
6. Saat form tambah buah dikirim, admin.php memeriksa data dan gambar.
7. PHP menyimpan file gambar ke assets/uploads/ dan data buah ke tabel produk.
8. index.php membaca data terbaru sehingga buah baru tampil di katalog.
9. logout.php menghapus session.

CATATAN UNTUK UJK
Login statis ini dibuat untuk latihan/UJK sesuai kebutuhan. Untuk website produksi,
sebaiknya gunakan tabel pengguna, password_hash(), CSRF protection, dan pengaturan
keamanan upload yang lebih lengkap. Website ini belum memiliki fitur edit/hapus produk
karena kebutuhan awal hanya menambahkan produk.
