# Lab10Web - PHP OOP, Framework Modular, dan Autentikasi

Praktikum Pemrograman Web: **Praktikum 10** (PHP OOP dan framework modular) dilanjutkan **Praktikum 11**
(autentikasi dan manajemen sesi) pada project yang sama.

## Deskripsi
Aplikasi PHP berstruktur modular: class library (`Form`, `Database`, `Auth`), front controller + router
berbasis whitelist, template bersama, modul CRUD **artikel** dan **kategori**, serta fitur autentikasi:
registrasi, login, logout, dashboard, profil, pembatasan akses route, dan role admin.

## Kebutuhan
- PHP 8.1+ (ekstensi `mysqli` dan `mysqlnd`)
- Apache dengan `mod_rewrite` (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Cara Menjalankan
1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Pastikan `AllowOverride All` aktif agar `.htaccess` terbaca, lalu restart Apache.
4. Siapkan database (lihat bagian berikut).
5. Buka `http://localhost/lab10_php_oop/`.

Jika nama folder project bukan `lab10_php_oop`, ubah `RewriteBase` di `.htaccess`.

## Konfigurasi Database
1. Buka phpMyAdmin, tab **SQL**, tempel isi `database.sql`, lalu jalankan.
   File ini membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`.
2. **Jika database Praktikum 10 sudah ada** (tabel `users` hanya berisi id, nama, email), jalankan
   `migrasi_praktikum11.sql` satu kali pada database `latihan_oop`.
3. Sesuaikan `config.php` jika kredensial berbeda:
   ```php
   $config = ["host" => "localhost", "username" => "root", "password" => "", "db_name" => "latihan_oop"];
   ```

### Perubahan skema tabel `users` (Praktikum 11)
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PK, AUTO_INCREMENT | |
| `nama` | VARCHAR(100), NOT NULL | |
| `email` | VARCHAR(120), NOT NULL, **UNIQUE** | |
| `password_hash` | VARCHAR(255), NOT NULL | **baru**, hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20), NOT NULL, default `user` | **baru**, `user` atau `admin` |

Registrasi publik selalu membuat role `user`; form registrasi tidak punya pilihan role.
Untuk membuat admin, jalankan di phpMyAdmin:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```
Setelah role diubah, login ulang agar session membaca role yang baru.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess                 # URL rewrite ke index.php + proteksi config.php, *.sql, *.md
├── config.php                # konfigurasi database
├── database.sql              # skema: users, kategori, artikel
├── migrasi_praktikum11.sql   # migrasi tabel users lama (+ password_hash, role)
├── index.php                 # front controller + router whitelist + helper
├── class/
│   ├── Database.php          # koneksi + CRUD (+ findUserByEmail, registerUser)
│   ├── Form.php              # pembuat form
│   └── Auth.php              # [P11] check, user, requireLogin, requireRole
├── module/
│   ├── artikel/              # index, tambah, ubah, hapus
│   ├── kategori/             # index, tambah, ubah, hapus (khusus admin)
│   ├── auth/                 # [P11] register, login, logout
│   └── dashboard/            # [P11] index, profil
├── template/                 # header.php, sidebar.php, footer.php
├── screenshots/              # gambar hasil pengujian
├── mobil.php, mahasiswa.php, produk.php        # latihan class dan object
├── form_input.php, terima.php                  # latihan class Form
└── test_koneksi.php, users.php                 # latihan class Database
```

## Daftar Route
| URL | Keterangan | Akses |
|---|---|---|
| `/lab10_php_oop/` | default, sama dengan `artikel/index` | publik |
| `/artikel/index` | daftar artikel | publik |
| `/artikel/tambah` | tambah artikel | login |
| `/artikel/ubah?id=N` | ubah artikel | login |
| `/artikel/hapus` | hapus artikel (POST + token CSRF) | login |
| `/kategori/index` | daftar kategori | **admin** |
| `/kategori/tambah` | tambah kategori | **admin** |
| `/kategori/ubah?id=N` | ubah kategori | **admin** |
| `/kategori/hapus` | hapus kategori (POST + token CSRF) | **admin** |
| `/auth/register` | registrasi | publik |
| `/auth/login` | login | publik |
| `/auth/logout` | logout (POST + token CSRF) | login |
| `/dashboard/index` | dashboard | login |
| `/dashboard/profil` | profil (nama, email, role dari session) | login |
| URL lain | halaman 404 | - |

Tamu yang membuka route login-only dialihkan ke `/auth/login`. User biasa yang membuka route admin
mendapat **403**. Pemeriksaan dilakukan di sisi server (router), bukan hanya dengan menyembunyikan menu.

## Fitur Keamanan
- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Semua query memakai prepared statement.
- `session_regenerate_id(true)` setelah login; session dan cookie dihapus saat logout.
- Pesan gagal login bersifat umum (tidak membocorkan apakah email terdaftar).
- Token CSRF pada form dan pada operasi yang mengubah data (logout, hapus).
- Output ditampilkan dengan `htmlspecialchars()`.
- Router memakai whitelist; `config.php`, `class/`, `module/`, dan `template/` tidak bisa dibuka langsung.

## Akun Uji
Password asli tidak disimpan di repository. Buat akun lewat halaman registrasi.

| Email | Role | Cara membuat |
|---|---|---|
| `nama5@gmail.com` | user | daftar di `/auth/register` |
| `zakiramadhan2715@gmail.com` | admin | daftar di `/auth/register`, lalu jalankan `UPDATE ... role = 'admin'` |

## Skenario Pengujian Praktikum 11
| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil |
| 2 | Registrasi data kosong / email tidak valid | Ditolak validasi server |
| 3 | Password kurang dari 8 karakter | Ditolak |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar" |
| 5 | Registrasi valid | Tersimpan; `password_hash` berawalan `$2y$` |
| 6 | Login password salah | Ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke `/auth/login` |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Muncul "Anda telah logout.", akses dashboard ditolak |
| 11 | Akses route tak terdaftar | 404 |
| 12 | User biasa membuka `/kategori/index` | 403 |

## Screenshot Hasil Pengujian

### Praktikum 11

**Struktur direktori**

![Struktur class](screenshots/10a-struktur-class.png)
![Struktur auth](screenshots/10b-struktur-auth.png)
![Struktur dashboard](screenshots/10c-struktur-dashboard.png)
![Struktur template](screenshots/10d-struktur-template.png)

**Registrasi**

![Registrasi berhasil](screenshots/11-registrasi-berhasil.png)

**Hash password di database**

![Hash password](screenshots/12-hash-password.png)

**Login dan dashboard**

![Dashboard admin](screenshots/14-dashboard-admin.png)
![Dashboard user](screenshots/15-dashboard-user.png)

**Logout**

![Logout](screenshots/18-logout.png)

**Akses dashboard tanpa login**

![Akses tanpa login](screenshots/19-akses-tanpa-login.png)

**Pengujian role**

![Kategori admin](screenshots/16-kategori-admin.png)
![403 user biasa](screenshots/17-403-user.png)

### Praktikum 10

![Class dan Object](screenshots/01-class-object.jpg)
![Class Form](screenshots/02-class-form.jpg)
![Class Database](screenshots/03-class-database.jpg)
![Users](screenshots/04-latihan3-users.jpg)
![Struktur dan Template](screenshots/05-struktur-template.jpg)
![Router](screenshots/06-router-htaccess.jpg)
![CRUD Kategori](screenshots/07-crud-kategori.jpg)
![CRUD Artikel](screenshots/08-crud-artikel.jpg)
![404 dan 403](screenshots/09-404-dan-403.jpg)

## Kendala dan Solusi (Praktikum 11)
| Kendala | Solusi |
|---|---|
| Insert dari `users.php` (Latihan 3) gagal setelah `password_hash` dibuat `NOT NULL` | `insertUser()` diperbarui agar mengisi `password_hash` (hash acak) dan `role` `user`. |
| Redirect memakai URL tetap `/Lab10Web/`, padahal folder project `lab10_php_oop` | Memakai helper `redirect()` dan `BASE_URL` di `index.php` sehingga tidak bergantung nama folder. |
| Pesan "Anda telah logout" tidak muncul karena session lama sudah dihapus | Pesan dibawa lewat parameter URL `?logout=1` dan ditampilkan di halaman login. |
| `UPDATE users SET role = 'admin'` menghasilkan "0 rows affected" | Email contoh belum terdaftar; akun dibuat dulu lewat registrasi, lalu query dijalankan dengan email yang benar. |
| Tabel `users` lama tidak punya kolom baru | `database.sql` untuk instalasi baru dan `migrasi_praktikum11.sql` untuk database lama. |

Jawaban pertanyaan pemahaman ada di `JAWABAN.md`.
