Cafe Senja

1. Ringkasan

Cafe Senja merupakan aplikasi pengelolaan kedai kopi yang dibuat untuk membantu kegiatan operasional Kedai Kopi Senja.

Sistem ini memiliki tiga jenis pengguna, yaitu Kasir, Manajer, dan Pelanggan. Kasir menggunakan website untuk membuat dan mengelola pesanan. Manajer menggunakan website untuk mengelola menu, bahan baku, resep, stok, serta laporan. Pelanggan nantinya menggunakan aplikasi Android (APK) untuk mendaftar, memesan menu, dan memantau pesanan mereka.

Aplikasi ini dibuat untuk membantu pencatatan pesanan, pengelolaan stok bahan berdasarkan resep, serta perhitungan biaya dan laporan penjualan.

2. Teknologi

Teknologi yang digunakan dalam pengembangan proyek:

Teknologi| Kegunaan
PHP 8.2| Bahasa pemrograman backend
Laravel 12| Framework backend dan pengelolaan aplikasi
MySQL| Database
HTML| Struktur halaman website
CSS| Tampilan website
JavaScript| Interaksi pada halaman website
Node.js dan NPM| Pengelolaan kebutuhan frontend dan proses build
Vite| Pengelolaan aset frontend

Website menggunakan Laravel karena menyediakan struktur aplikasi, routing, autentikasi, middleware, dan pengelolaan database melalui migration.

Teknologi APK: Belum diterapkan. Bagian ini perlu diperbarui setelah aplikasi Android selesai dibuat.

3. Cara Menjalankan Server

Panduan ini ditulis untuk lingkungan Windows menggunakan PHP, Composer, Node.js, NPM, dan MySQL.

A. Persiapan

Pastikan perangkat sudah memiliki:

- PHP 8.2 atau versi yang sesuai.
- Composer.
- Node.js dan NPM.
- MySQL.
- Browser.

B. Menyiapkan proyek

Buka terminal pada folder proyek, kemudian jalankan:

composer install
npm install

C. Konfigurasi environment

Salin file ".env.example" menjadi ".env" jika file ".env" belum tersedia.

Atur konfigurasi database pada file ".env":

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafe_senja
DB_USERNAME=root
DB_PASSWORD=

Sesuaikan username dan password database dengan konfigurasi MySQL pada perangkat yang digunakan.

Buat database dengan nama "cafe_senja" melalui phpMyAdmin atau MySQL.

D. Membuat application key

php artisan key:generate

E. Menjalankan migration

php artisan migrate

F. Konfigurasi layanan Supplier

Tambahkan konfigurasi berikut pada file ".env":

LAYANAN_URL=https://ukksmkn1katapang.next-it.co.id/kafe
LAYANAN_API_KEY=ISI_API_KEY_ANDA

API key diisi menggunakan key yang diberikan oleh penyelenggara. Jangan membagikan API key ke publik.

G. Menjalankan frontend

npm run build

Untuk menjalankan frontend dalam mode pengembangan:

npm run dev

H. Menjalankan server Laravel

php artisan serve

Buka alamat berikut melalui browser:

http://127.0.0.1:8000

Catatan: proses impor CSV dan seeder data demo perlu ditambahkan setelah implementasinya selesai. Jangan menjalankan perintah seeder yang belum tersedia.

4. Cara Memasang APK

Status: Belum tersedia.

Aplikasi Android untuk Pelanggan belum selesai dibuat.

Setelah APK tersedia, bagian ini perlu dilengkapi dengan:

1. Lokasi file APK di folder "/apk".
2. Cara memasang APK pada perangkat Android.
3. Cara mengatur alamat server API.
4. Cara memastikan HP dapat terhubung ke server.

Catatan: alamat "localhost" pada HP mengarah ke HP itu sendiri, bukan ke komputer yang menjalankan server. Gunakan alamat IP komputer pada jaringan yang sama atau alamat server yang dapat diakses perangkat HP.

5. Akun Uji

Akun staf disiapkan melalui seeder. Isi tabel berikut dengan akun dan password yang benar sebelum pengumpulan.

Peran| Username / Email| Password
Kasir| [Isi akun Kasir]| [Isi password]
Manajer| [Isi akun Manajer]| [Isi password]
Pelanggan| Belum tersedia| Belum tersedia

Catatan:

- Password yang dicantumkan merupakan password sementara khusus pengujian.
- Jangan mencantumkan password pribadi.
- Akun Pelanggan diisi setelah fitur APK selesai dibuat dan akun pengujian tersedia.

6. Letak Berkas

Berikut lokasi beberapa bagian penting dalam proyek Laravel:

Bagian| Lokasi
Routes| "routes/web.php"
Controller| "app/Http/Controllers/"
Model| "app/Models/"
Middleware| "app/Http/Middleware/"
Service Supplier| "app/Services/SupplierService.php"
Konfigurasi layanan| "config/services.php"
Migration database| "database/migrations/"
Seeder| "database/seeders/"
Tampilan website| "resources/views/"
CSS dan aset frontend| "resources/" dan "public/"
Konfigurasi environment| ".env"

Perintah untuk menjalankan migration:

php artisan migrate

Perintah untuk menjalankan seeder demo perlu dicantumkan setelah nama class seeder demo ditetapkan dan tersedia.

File impor CSV juga perlu dicantumkan setelah fitur impor selesai dibuat.

7. Keputusan Anda

Beberapa keputusan implementasi yang digunakan dalam proyek:

1. Satuan dasar bahan
   Bahan menggunakan satuan dasar gram (g), mililiter (ml), dan buah (pcs).

2. Nomor meja
   Nomor meja yang digunakan adalah 1 sampai 10.

3. Metode pembayaran
   Metode pembayaran yang dicatat adalah Tunai dan QRIS. Sistem hanya mencatat metode pembayaran, bukan memproses transaksi uang secara langsung.

4. Status pesanan
   Status pesanan menggunakan urutan Baru, Diproses, dan Selesai. Status tidak boleh dilewati.

5. Pembatalan pesanan
   Pesanan hanya dapat dibatalkan oleh Kasir ketika masih berstatus Baru. Stok bahan dikembalikan ketika pesanan dibatalkan.

6. Perhitungan biaya
   Service charge sebesar 5% dari subtotal. Pajak sebesar 10% dari subtotal ditambah service charge.

7. Perubahan harga menu
   Harga jual menu disimpan pada detail transaksi agar perubahan harga berikutnya tidak mengubah transaksi lama.

8. Bahan menipis
   Bahan dianggap menipis apabila jumlah stok sama dengan atau lebih kecil dari batas minimum.

9. Harga bahan dari Supplier
   Harga bahan diperbarui melalui layanan Supplier. Jika layanan tidak dapat diakses, sistem menggunakan harga terakhir yang tersimpan beserta tanggal pembaruannya.

10. Pencocokan data awal
    Strategi normalisasi satuan dan pencocokan nama bahan untuk impor CSV perlu dijelaskan setelah fitur impor selesai dibuat.

8. Lembar Self-Check

Tabel berikut mengikuti 14 butir penerimaan pada dokumen kebutuhan klien.

Isi kolom klaim berdasarkan hasil pengujian terakhir. Klaim Ya hanya digunakan jika seluruh bagian pada butir tersebut sudah berjalan.

No.| Butir penerimaan| Klaim| Langkah uji singkat
1| Kelola bahan, satuan dasar, nama bahan tidak ganda, kelola menu, nonaktifkan menu, dan kelola resep multi-bahan| Perlu verifikasi| Uji tambah, ubah, hapus bahan; kelola menu; dan simpan resep dengan beberapa bahan.
2| Pencatatan stok masuk, batas minimum, dan daftar bahan menipis| Perlu verifikasi| Catat stok masuk, ubah batas minimum, lalu periksa daftar bahan menipis.
3| Pesanan beberapa item mengurangi stok sesuai resep; menu tanpa resep atau nonaktif tidak dapat dipesan| Perlu verifikasi| Buat pesanan dengan beberapa menu dan periksa perubahan stok serta validasi menu.
4| Pesanan ditolak jika stok tidak cukup dan kebutuhan gabungan antaritem dihitung benar| Perlu verifikasi| Pesan beberapa menu yang memakai bahan sama ketika stok tidak mencukupi.
5| Menu otomatis berstatus Habis jika bahan tidak cukup untuk satu porsi| Perlu verifikasi| Kurangi stok bahan hingga tidak cukup untuk satu porsi, lalu periksa status menu.
6| Status pesanan berjenjang; pembatalan hanya saat Baru oleh Kasir dan stok kembali| Perlu verifikasi| Uji perubahan status, pembatalan, dan pengembalian stok.
7| Struk menampilkan subtotal, service 5%, pajak 10%, total, serta harga transaksi lama tidak berubah| Perlu verifikasi| Buat pesanan, periksa perhitungan struk, lalu ubah harga menu dan periksa transaksi lama.
8| HPP dan margin setiap menu dihitung berdasarkan resep| Perlu verifikasi| Periksa hasil perhitungan HPP dan margin pada halaman Manajer.
9| Laporan dan hak akses Kasir serta Manajer sesuai aturan| Perlu verifikasi| Uji akses setiap peran dan coba membuka halaman yang tidak boleh diakses.
10| Impor CSV menormalkan satuan, mencocokkan salah ketik, mengabaikan bahan tidak dikenal, dan menetapkan batas minimum awal 0| Tidak| Fitur impor CSV belum selesai.
11| Integrasi Supplier menggunakan API key dan fallback harga terakhir beserta tanggal| Ya| Uji pembaruan harga dari Supplier dan periksa data harga yang tersimpan.
12| Akun Pelanggan pada APK: daftar, login, ganti password, reset oleh Kasir, dan logout| Tidak| APK dan alur akun Pelanggan belum selesai.
13| Pelanggan memesan melalui APK dengan nomor meja dan aturan pesanan serta stok yang sama| Tidak| Fitur pemesanan melalui APK belum selesai.
14| Pelanggan memantau status dan struk pesanan sendiri serta tidak dapat membuka pesanan orang lain| Tidak| Fitur pemantauan pesanan melalui APK belum selesai.

Fitur Opsional

Belum ada fitur opsional yang diklaim selesai.

9. Belum Selesai / Keterbatasan

Beberapa bagian yang masih perlu diselesaikan atau diverifikasi:

1. Pengembangan aplikasi Android (APK) untuk Pelanggan.
2. REST API untuk kebutuhan aplikasi Android.
3. Registrasi, login, dan pengelolaan akun Pelanggan.
4. Pemesanan dan pemantauan pesanan melalui APK.
5. Fitur impor data awal dari CSV beserta normalisasi satuan.
6. Pencocokan nama bahan yang salah ketik pada data resep CSV.
7. Seeder data demo terpisah dari proses impor CSV, jika belum tersedia.
8. Pengujian ulang seluruh 14 butir penerimaan sebelum pengumpulan.

Bagian ini akan diperbarui mengikuti perkembangan implementasi dan hasil pengujian.

10. Referensi dan Bantuan

Referensi dan alat yang digunakan selama pengembangan:

- Dokumentasi Laravel: https://laravel.com/docs
- Dokumentasi PHP: https://www.php.net/docs.php
- Dokumentasi MySQL: https://dev.mysql.com/doc/
- Dokumentasi Node.js: https://nodejs.org/docs/
- Visual Studio Code atau editor kode lain untuk pengembangan.
- phpMyAdmin untuk pengelolaan database.
- ChatGPT sebagai alat bantu memahami error, menyusun struktur kode, membantu proses debugging, dan memberikan saran implementasi.

Hasil bantuan AI tidak digunakan begitu saja. Kode dan saran disesuaikan kembali dengan kebutuhan proyek Cafe Senja, struktur database, serta aturan bisnis pada dokumen kebutuhan klien.