# Lab10Web - PHP OOP dan Framework Modular

## Deskripsi
Aplikasi PHP OOP dengan struktur modular: class library (`Form`, `Database`), front controller + router
berbasis whitelist, template bersama, dan modul CRUD **artikel** serta **kategori**.
Latihan 1-3 dan pengayaan tersedia sebagai halaman terpisah di root project.

## Kebutuhan Perangkat
- PHP 8.1+ (ekstensi `mysqli`, `mysqlnd`) dan Apache dengan `mod_rewrite` (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke docroot (`C:\xampp\htdocs\`).
2. Jalankan Apache dan MySQL.
3. Pastikan `AllowOverride All` aktif untuk docroot (`httpd.conf`) agar `.htaccess` terbaca, lalu restart Apache.

## Konfigurasi Database
1. Buka phpMyAdmin > tab **SQL**, tempel isi `database.sql`, lalu jalankan.
   (Atau import file tersebut.)
2. Sesuaikan `config.php` bila kredensial berbeda:
   ```php
   $config = ["host" => "localhost", "username" => "root", "password" => "", "db_name" => "latihan_oop"];
   ```
3. Jika folder project bukan `lab10_php_oop`, ubah `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess            # URL rewrite + proteksi config.php
├── config.php           # konfigurasi database
├── database.sql         # skema: users, kategori, artikel
├── index.php            # front controller + router (whitelist)
├── class/               # Form.php, Database.php
├── module/
│   ├── artikel/         # index, tambah, ubah, hapus (+ _form.php helper)
│   └── kategori/        # index, tambah, ubah, hapus (+ _form.php helper)
├── template/            # header.php, sidebar.php, footer.php
├── mobil.php            # class Mobil (bagian 2.2)
├── mahasiswa.php        # Latihan 1
├── form_input.php, terima.php   # Latihan 2
├── test_koneksi.php, users.php  # Latihan 3
└── produk.php           # Pengayaan A
```

## Daftar Route
| URL | Keterangan |
|---|---|
| `/lab10_php_oop/` | default, sama dengan `artikel/index` |
| `/lab10_php_oop/artikel/index` | daftar artikel |
| `/lab10_php_oop/artikel/tambah` | form tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=N` | form ubah artikel |
| `/lab10_php_oop/artikel/hapus` | hapus (POST + token CSRF) |
| `/lab10_php_oop/kategori/index` | daftar kategori |
| `/lab10_php_oop/kategori/tambah` | form tambah kategori |
| `/lab10_php_oop/kategori/ubah?id=N` | form ubah kategori |
| `/lab10_php_oop/kategori/hapus` | hapus (POST + token CSRF) |
| URL lain | halaman 404 |

## Langkah Pengujian
1. `test_koneksi.php` menampilkan "Koneksi database berhasil."
2. Buka `/lab10_php_oop/kategori/index`, tambah, ubah, hapus kategori; tambah nama sama harus ditolak.
3. Buka `/lab10_php_oop/artikel/tambah`: kirim kosong (error per field, input tidak hilang), lalu isi lengkap (tersimpan).
4. Ubah artikel, pastikan data lama terisi di form (termasuk kategori, status, tag) dan tersimpan.
5. Uji karakter khusus: judul `O'Reilly "PHP" <b>test</b>` harus tersimpan dan tampil apa adanya (tidak menjadi tebal).
6. Hapus artikel dan hapus kategori (artikel terkait menjadi "-").
7. `/lab10_php_oop/admin/rahasia`, `/lab10_php_oop/artikel/xyz`, dan `/lab10_php_oop/artikel/ubah?id=9999` harus menampilkan 404.
8. `/lab10_php_oop/module/artikel/index.php` dan `/lab10_php_oop/config.php` harus menghasilkan 403.

## Kendala dan Solusi
Lihat `JAWABAN.md` bagian "Kendala dan Solusi".

## Screenshot Hasil Pengujian
Gambar ada di folder `screenshots/` (dikelompokkan per bagian praktikum).

### 1. Class dan Object (Mobil, Mahasiswa, Produk)
![Class dan Object](screenshots/01-class-object.jpg)

### 2. Class Form
![Class Form](screenshots/02-class-form.jpg)

### 3. Class Database dan Koneksi
![Class Database](screenshots/03-class-database.jpg)

### 4. Latihan 3 - Operasi Database (users)
![Users](screenshots/04-latihan3-users.jpg)

### 5. Struktur Direktori dan Template
![Struktur dan Template](screenshots/05-struktur-template.jpg)

### 6. Router dan .htaccess
![Router](screenshots/06-router-htaccess.jpg)

### 7. Hasil Uji CRUD Kategori
![CRUD Kategori](screenshots/07-crud-kategori.jpg)

### 8. Hasil Uji CRUD Artikel
![CRUD Artikel](screenshots/08-crud-artikel.jpg)

### 9. Halaman 404 dan Proteksi 403
![404 dan 403](screenshots/09-404-dan-403.jpg)
