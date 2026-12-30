========================================================
                  AH MASTER WASH CAFE
          SISTEM PENJUALAN CAFE BERBASIS WEB
========================================================

MINI PROJECT
PEMROGRAMAN BERORIENTASI OBJEK (PBO)

Kelompok 4
Kelas 3B

Program Studi Teknik Informatika
Fakultas Sains dan Teknologi
Universitas Muhammadiyah Sukabumi

========================================================
1. DESKRIPSI APLIKASI
========================================================

AH Master Wash Cafe merupakan aplikasi penjualan cafe
berbasis web yang dikembangkan menggunakan PHP Native,
Pemrograman Berorientasi Objek (PBO), PDO, dan MySQL.

Aplikasi digunakan untuk mengelola data menu, mengatur
ketersediaan menu, mencatat penjualan, menghitung total
harga, serta menampilkan rincian transaksi.

Aplikasi dijalankan melalui localhost menggunakan XAMPP.


========================================================
2. TEKNOLOGI YANG DIGUNAKAN
========================================================

- PHP Native 8
- MySQL atau MariaDB
- PHP Data Objects (PDO)
- HTML
- CSS
- JavaScript
- XAMPP
- Visual Studio Code
- phpMyAdmin


========================================================
3. FITUR APLIKASI
========================================================

1. Menampilkan daftar menu.
2. Menambahkan menu.
3. Mengubah data menu.
4. Menghapus menu.
5. Mengatur ketersediaan menu.
6. Memasukkan nomor meja.
7. Memilih menu dan jumlah pesanan.
8. Menghitung subtotal secara otomatis.
9. Menghitung total penjualan.
10. Mencatat metode pembayaran tunai atau QRIS.
11. Menyimpan transaksi penjualan.
12. Menampilkan daftar pesanan.
13. Menampilkan detail transaksi.
14. Pengujian CRUD.
15. Demonstrasi konsep PBO.


========================================================
4. STRUKTUR FOLDER
========================================================

ah_master_wash_cafe/

    assets/
        style.css

    classes/
        ItemCafe.php
        Menu.php
        MenuRepository.php
        TransaksiPesanan.php

    config/
        Database.php
        Csrf.php

    schema.sql
    index.php
    form.php
    simpan.php
    hapus.php
    pesanan.php
    detail_pesanan.php
    input_pesanan.php
    proses_pesanan.php
    demo_crud.php
    demo_konsep.php
    uji_pbo.php
    README.txt


========================================================
5. PERSYARATAN SISTEM
========================================================

- XAMPP dengan PHP 8 64-bit
- Apache
- MySQL atau MariaDB
- Ekstensi pdo_mysql aktif
- Browser Google Chrome atau Microsoft Edge
- JavaScript dan cookie aktif


========================================================
6. CARA INSTALASI
========================================================

1. Instal XAMPP pada komputer.

2. Salin folder proyek ke direktori berikut.

   C:\\xampp\\htdocs\\ah_cafe\\ah_master_wash_cafe

3. Buka XAMPP Control Panel.

4. Jalankan Apache dan MySQL.

5. Buka phpMyAdmin melalui alamat berikut.

   http://localhost/phpmyadmin/

6. Pilih menu Import.

7. Pilih file schema.sql.

8. Klik tombol Import atau Go.

9. Pastikan database db_ah_cafe berhasil dibuat.

10. Pastikan tersedia tiga tabel berikut.

    - menu
    - pesanan
    - detail_pesanan

11. Pastikan ketiga tabel menggunakan InnoDB.

12. Pastikan tabel detail_pesanan memiliki dua
    foreign key berikut.

    - pesanan_id mengarah ke pesanan.id
    - menu_id mengarah ke menu.id

Jika database sudah tersedia dan telah digunakan,
tidak perlu melakukan impor ulang data awal.


========================================================
7. KONFIGURASI DATABASE
========================================================

Lokasi konfigurasi database:

config/Database.php

Contoh konfigurasi lokal XAMPP:

Host        : localhost
Database    : db_ah_cafe
Username    : root
Password    : kosong
Port        : 3306
Charset     : utf8mb4

Sesuaikan konfigurasi dengan komputer masing-masing.
Jangan menyertakan kredensial asli saat pengumpulan.


========================================================
8. CARA MENJALANKAN APLIKASI
========================================================

Pastikan Apache dan MySQL sudah aktif.

Buka browser, kemudian akses:

http://localhost/ah_cafe/ah_master_wash_cafe/

Halaman utama:

http://localhost/ah_cafe/ah_master_wash_cafe/index.php

Halaman daftar pesanan:

http://localhost/ah_cafe/ah_master_wash_cafe/pesanan.php

Halaman input penjualan:

http://localhost/ah_cafe/ah_master_wash_cafe/input_pesanan.php

Sesuaikan alamat apabila lokasi folder atau port Apache
berbeda.


========================================================
9. CARA MENGGUNAKAN APLIKASI
========================================================

A. Menambahkan Menu

1. Buka halaman daftar menu.
2. Klik tombol Tambah Menu.
3. Masukkan nama menu.
4. Pilih kategori.
5. Masukkan harga.
6. Tentukan status ketersediaan.
7. Klik Simpan.


B. Mengubah Menu

1. Pilih menu yang akan diubah.
2. Klik tombol Edit.
3. Ubah data yang diperlukan.
4. Klik Simpan.


C. Menghapus Menu

1. Pilih menu yang akan dihapus.
2. Klik tombol Hapus.
3. Konfirmasikan penghapusan.
4. Data menu akan dihapus.


D. Mengatur Ketersediaan Menu

1. Buka daftar menu.
2. Klik tombol toggle ketersediaan.
3. Status menu akan berubah.


E. Mencatat Penjualan

1. Buka halaman Pesanan.
2. Klik Input Penjualan.
3. Masukkan nomor meja.
4. Pilih metode pembayaran.
5. Tentukan jumlah menu.
6. Periksa subtotal dan total harga.
7. Klik Simpan Penjualan.
8. Sistem menampilkan detail transaksi.

Metode pembayaran tunai dan QRIS dicatat sebagai
informasi transaksi tanpa integrasi pembayaran online.


========================================================
10. IMPLEMENTASI KONSEP PBO
========================================================

1. Class
   Mendefinisikan kelas sesuai tanggung jawabnya.

2. Object
   Membuat objek dari kelas yang tersedia.

3. Property
   Menyimpan atribut atau data objek.

4. Method
   Menjalankan fungsi dan perilaku objek.

5. Constructor
   Memberikan nilai awal ketika objek dibuat.

6. Destructor
   Mencatat berakhirnya siklus hidup objek.

7. Encapsulation
   Membatasi akses langsung terhadap atribut.

8. Getter dan Setter
   Membaca dan mengubah nilai melalui method.

9. Access Modifier
   Menggunakan public, private, dan protected.

10. Inheritance
    Kelas Menu mewarisi kelas ItemCafe.

11. Overriding
    Mengimplementasikan method getDeskripsi().

12. Polymorphism
    Menggunakan tipe induk untuk menerima objek turunan
    dengan implementasi method yang berbeda.

13. Overloading Dinamis
    Menggunakan __call() dengan validasi argumen.

14. Final Class
    Membatasi pewarisan kelas.

15. Analogi Friend
    Menggunakan akses publik terbatas antarobjek.

16. Abstraction
    Menggunakan abstract class ItemCafe.

17. Association
    Menghubungkan objek menu dengan objek penjualan.

18. PDO
    Menghubungkan aplikasi dengan database.

19. CRUD
    Menambahkan, membaca, mengubah, dan menghapus data.

20. Exception Handling
    Menggunakan try-catch untuk menangani kesalahan.

Demonstrasi tambahan terdapat pada demo_konsep.php.
Kelas MenuPromoDemo dan BarisPenjualanDemo hanya
digunakan untuk keperluan demonstrasi.


========================================================
11. KEAMANAN APLIKASI
========================================================

Aplikasi menerapkan:

- PDO Prepared Statement.
- Validasi server-side.
- Token CSRF.
- Metode POST untuk perubahan data.
- Konfirmasi penghapusan.
- htmlspecialchars() untuk keluaran HTML.
- Exception handling.
- Foreign key.
- Database transaction.
- Commit dan rollback.

Aplikasi ditujukan untuk praktikum lokal tanpa login.
Jangan mempublikasikannya sebagai aplikasi kasir
yang terbuka untuk umum.


========================================================
12. PENGUJIAN CRUD - TUGAS 2
========================================================

Buka halaman berikut.

http://localhost/ah_cafe/ah_master_wash_cafe/demo_crud.php

Klik tombol Jalankan Pengujian.

Skenario pengujian:

1. Koneksi PDO.
2. Tambah menu.
3. Tampilkan seluruh menu.
4. Cari menu berdasarkan ID.
5. Ubah menu.
6. Penolakan kode menu duplikat.
7. Penolakan referensi tidak tersedia.
8. Hapus menu.
9. Rollback transaksi.
10. Penolakan nama menu kosong.
11. Penolakan harga negatif.

Hasil yang diharapkan:

11 dari 11 pengujian lulus.

Pengujian menggunakan data sementara dan rollback.
Nomor AUTO_INCREMENT dapat bertambah meskipun
data pengujian telah dibatalkan.

Pengujian nama kosong dan harga negatif menggunakan
JavaScript untuk memeriksa validasi simpan.php.


========================================================
13. DEMONSTRASI KONSEP PBO - TUGAS 3
========================================================

Buka halaman berikut.

http://localhost/ah_cafe/ah_master_wash_cafe/demo_konsep.php

Skenario demonstrasi:

1. Class dan Object.
2. Constructor.
3. Encapsulation.
4. Getter dan Setter.
5. Inheritance.
6. Abstraction.
7. Overriding.
8. Polymorphism.
9. Overloading Dinamis.
10. Final Class.
11. Analogi Friend.
12. Association.
13. Exception Handling.
14. Destructor.

Hasil yang diharapkan:

14 dari 14 demonstrasi lulus.

Halaman ini menampilkan matriks penerapan konsep PBO
yang terdiri dari nama konsep, lokasi kelas atau method,
tujuan penggunaan, dan hasil demonstrasi.

Gunakan Ctrl + P untuk mencetak matriks atau menyimpan
hasil demonstrasi dalam bentuk PDF.


========================================================
14. PENANGANAN KESALAHAN
========================================================

Apabila koneksi database gagal:

- Pastikan MySQL aktif.
- Periksa nama database.
- Periksa konfigurasi Database.php.
- Periksa port MySQL.

Apabila halaman tidak ditemukan:

- Pastikan Apache aktif.
- Periksa lokasi folder proyek.
- Periksa alamat localhost.

Apabila token CSRF tidak valid:

- Muat ulang halaman.
- Pastikan cookie browser aktif.
- Buka kembali formulir melalui aplikasi.

Apabila pengujian foreign key gagal:

- Periksa struktur tabel detail_pesanan.
- Periksa kolom menu_id dan pesanan_id.
- Pastikan relasi foreign key tersedia.
- Pastikan tabel menggunakan InnoDB.

Apabila pengujian validasi tidak selesai:

- Aktifkan JavaScript.
- Pastikan simpan.php sudah menggunakan validasi
  server-side dari Tahap 3.


========================================================
               AH MASTER WASH CAFE
                   KELOMPOK 4
     PEMROGRAMAN BERORIENTASI OBJEK
          UNIVERSITAS MUHAMMADIYAH SUKABUMI
========================================================