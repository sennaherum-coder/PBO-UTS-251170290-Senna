# Project CRUD Rental Mobil (PHP OOP)

## Fitur
- Create: menambahkan data mobil.
- Read: menampilkan daftar mobil.
- Update: mengubah data mobil.
- Delete: menghapus data mobil.
- Empat halaman contoh materi OOP PHP.

## Struktur folder
```text
rental_mobil_crud/
├── index.php
├── db.php
├── style.css
├── 01_class_object.php
├── 02_constructor_destructor.php
├── 03_encapsulation_constant.php
├── 04_inheritance.php
└── README.md
```

## Persyaratan
- PHP 8 atau lebih baru (disarankan).
- Ekstensi PDO SQLite aktif (`pdo_sqlite`).
- Browser web.

## Tahapan pengerjaan
1. Buat folder `rental_mobil_crud` di dalam folder server lokal, misalnya `htdocs` jika memakai XAMPP.
2. Buat file `db.php` untuk koneksi SQLite dan membuat tabel `mobil` secara otomatis.
3. Buat `index.php` sebagai halaman utama CRUD: formulir tambah, tabel data, edit, dan hapus.
4. Buat `style.css` untuk tampilan sederhana dan responsif.
5. Buat empat file materi OOP untuk menunjukkan class-object, constructor-destructor, encapsulation-constant, dan inheritance.
6. Jalankan server PHP, buka website, lalu uji tambah, edit, dan hapus data.

## Cara menjalankan dengan XAMPP
1. Ekstrak folder project ke `C:\xampp\htdocs\`.
2. Jalankan Apache dari XAMPP Control Panel.
3. Pastikan PHP memiliki ekstensi `pdo_sqlite` aktif. Jika belum, buka `php.ini`, aktifkan baris `extension=pdo_sqlite` (hapus tanda `;` di depannya jika ada), lalu restart Apache.
4. Buka browser dan kunjungi:
   `http://localhost/rental_mobil_crud/`
5. Data database `rental_mobil.db` akan dibuat otomatis di folder project ketika halaman pertama kali dibuka.

## Cara menjalankan melalui Terminal / CMD
1. Pastikan PHP sudah terpasang dan perintah `php` dapat dijalankan dari terminal.
2. Masuk ke folder project:
   ```bash
   cd rental_mobil_crud
   ```
3. Jalankan server bawaan PHP:
   ```bash
   php -S localhost:8000
   ```
4. Buka browser:
   `http://localhost:8000`
5. Tekan `Ctrl + C` pada terminal untuk menghentikan server.

## Penjelasan file materi
- `01_class_object.php`: class `Mobil` dan object `$mobil1`.
- `02_constructor_destructor.php`: constructor berjalan saat object dibuat dan destructor saat object selesai digunakan.
- `03_encapsulation_constant.php`: property `private`, getter, setter, dan class constant.
- `04_inheritance.php`: class `MobilRental` mewarisi class `Kendaraan` menggunakan `extends`.

## Catatan
Project ini menggunakan SQLite sehingga tidak perlu membuat database secara manual di phpMyAdmin. Pastikan folder project dapat ditulisi oleh PHP agar file database bisa dibuat.
