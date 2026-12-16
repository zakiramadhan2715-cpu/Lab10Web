# Lab10Web - PHP OOP, Framework Modular, Autentikasi, dan REST API

Praktikum Pemrograman Web: **Praktikum 10** (PHP OOP dan framework modular), dilanjutkan **Praktikum 11**
(autentikasi dan manajemen sesi) dan **Praktikum 12** (REST API, JSON, Fetch/AJAX) pada project yang sama.

## Deskripsi
Aplikasi PHP berstruktur modular: class library (`Form`, `Database`, `Auth`), front controller + router
berbasis whitelist, template bersama, modul CRUD **artikel** dan **kategori**, serta fitur autentikasi:
registrasi, login, logout, dashboard, profil, pembatasan akses route, dan role admin. Praktikum 12 menambahkan
REST API artikel (`api/artikel.php`, JSON murni) dan halaman demo yang memakai Fetch tanpa reload halaman.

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
├── api/                      # [P12] endpoint JSON
│   └── artikel.php           # GET, POST, PUT, PATCH, DELETE
├── assets/js/                # [P12]
│   └── artikel-api.js        # klien Fetch (loading, empty, error state, POST/PUT/DELETE)
├── tests/api_test.sh         # [P12] pengujian otomatis endpoint (curl)
├── class/
│   ├── Database.php          # koneksi + CRUD (+ findUserByEmail, registerUser, *Api untuk P12)
│   ├── Form.php              # pembuat form
│   └── Auth.php              # [P11] check, user, requireLogin, requireRole
├── module/
│   ├── artikel/              # index, tambah, ubah, hapus, api-demo [P12]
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
| `/artikel/api-demo` | [P12] halaman demo Fetch/AJAX | publik (tulis data butuh login) |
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

Jawaban pertanyaan pemahaman (Praktikum 10, 11, dan 12) ada di `JAWABAN.md`.

---

# Praktikum 12 - Integrasi API dan Web Dinamis

Project Praktikum 10-11 yang sama dikembangkan; tidak ada class, module, template, route, atau fitur
autentikasi yang dihapus. Yang ditambahkan: `api/artikel.php`, `assets/js/artikel-api.js`,
`module/artikel/api-demo.php` (route `artikel/api-demo` di whitelist `index.php`), method publik `*Api()`
di `class/Database.php` (properti `$conn` tetap `protected`), dan tautan "Demo API (Fetch)" di sidebar.

## Cara Menjalankan
1. Jalankan Apache dan MySQL, siapkan database seperti bagian Konfigurasi Database di atas.
2. Daftar akun lewat `/auth/register` (diperlukan untuk menguji POST/PUT/PATCH/DELETE).
3. Buka endpoint: `http://localhost/lab10_php_oop/api/artikel.php`
4. Buka halaman demo: `http://localhost/lab10_php_oop/artikel/api-demo`
5. Pengujian otomatis (opsional): `bash tests/api_test.sh http://localhost/lab10_php_oop EMAIL PASSWORD`
6. Jika folder project bukan `lab10_php_oop`, URL API di halaman demo mengikuti `BASE_URL` secara otomatis;
   yang perlu diubah hanya `RewriteBase` di `.htaccess`.

## Endpoint API
Base URL: `/lab10_php_oop/api/artikel.php`. Semua respons berupa JSON (`Content-Type: application/json; charset=utf-8`).
Format umum: `{"success": true|false, "message": "...", ...}`.

| Method | URL | Akses | Body request | Respons sukses |
|---|---|---|---|---|
| GET | `api/artikel.php` | publik | - | `200` `{"success":true,"data":[{id,judul,isi,status,created_at}, ...]}` (tabel kosong: `"data":[]`) |
| GET | `api/artikel.php?id=5` | publik | - | `200` `{"success":true,"data":{...}}` |
| POST | `api/artikel.php` | login + CSRF | `{"judul":"...","isi":"..."}` | `201` `{"success":true,"message":"...","id":N,"data":{...}}` + header `Location` |
| PUT | `api/artikel.php?id=5` | login + CSRF | `{"judul":"...","isi":"..."}` (keduanya wajib) | `200` `{"success":true,"message":"...","data":{...}}` |
| PATCH | `api/artikel.php?id=5` | login + CSRF | `{"judul":"..."}` dan/atau `{"isi":"..."}` | `200` seperti PUT |
| DELETE | `api/artikel.php?id=5` | login + CSRF | - | `200` `{"success":true,"message":"...","id":5}` |

### Status error
| Status | Kapan | Contoh `message` |
|---|---|---|
| 400 | Judul/isi kosong atau bukan teks, judul > 150 karakter, body bukan JSON, `id` bukan integer >= 1 | `Judul dan isi wajib diisi` |
| 401 | Belum login (JSON, bukan redirect HTML) | `Silakan login terlebih dahulu` |
| 403 | Sudah login tetapi header `X-CSRF-Token` hilang/salah | `Token CSRF tidak valid...` |
| 404 | `id` tidak ada (GET by id, PUT, PATCH, DELETE) | `Artikel tidak ditemukan` |
| 405 | Method selain GET/POST/PUT/PATCH/DELETE (header `Allow` dikirim) | `Method tidak diizinkan` |
| 500 | Kesalahan server / database tidak tersedia | `Terjadi kesalahan pada server` (detail hanya di `error_log`) |

### Contoh request dan response
```http
POST /lab10_php_oop/api/artikel.php
Content-Type: application/json
X-CSRF-Token: <token dari halaman demo>
Cookie: PHPSESSID=...

{"judul":"Belajar REST API","isi":"Endpoint, JSON, dan Fetch."}
```
```http
HTTP/1.1 201 Created
Content-Type: application/json; charset=utf-8
Location: /lab10_php_oop/api/artikel.php?id=2

{"success":true,"message":"Artikel berhasil ditambahkan","id":2,"data":{"id":2,"judul":"Belajar REST API","isi":"Endpoint, JSON, dan Fetch.","status":"draft","created_at":"2026-12-15 21:21:31"}}
```
```http
POST /lab10_php_oop/api/artikel.php   (tanpa login)
HTTP/1.1 401 Unauthorized
{"success":false,"message":"Silakan login terlebih dahulu"}
```
Catatan: artikel yang dibuat lewat API memakai nilai bawaan skema (`status` = `draft`, tanpa kategori/tag).

## Autentikasi dan Keamanan API
- **Autentikasi**: memakai cookie session yang sama dengan Praktikum 11 (`$_SESSION["user"]`). Endpoint tulis tanpa
  login mengembalikan `401` JSON. Session dibuka `read_and_close` dengan pengaturan cookie yang sama dengan `index.php`.
- **Otorisasi**: sama dengan modul artikel Praktikum 11, yaitu semua pengguna yang login boleh mengubah artikel
  (tabel `artikel` belum punya kolom pemilik). Jika kelak ada kolom `user_id`, tambahkan pemeriksaan pemilik/admin.
- **CSRF**: karena memakai cookie session, setiap POST/PUT/PATCH/DELETE wajib mengirim header `X-CSRF-Token`
  (token yang sama dengan form P11, dibandingkan dengan `hash_equals`). Token ditanam di atribut `data-csrf` halaman
  demo hanya untuk pengguna yang login; tidak ada secret lain di JavaScript.
- **Validasi server**: trim, wajib isi, tipe string, batas panjang, `id` divalidasi `FILTER_VALIDATE_INT`; body JSON
  harus objek valid dan dibatasi ukurannya.
- **Prepared statement** untuk semua query; nama kolom UPDATE dari daftar tetap di class, bukan dari input.
- **Error handling**: `try/catch (Throwable)`, detail ke `error_log`, client hanya menerima pesan umum.
- **XSS**: JavaScript menampilkan data dengan `createElement` + `textContent` (bukan `innerHTML`).
- **Data sensitif**: respons tidak memuat `password_hash` atau data pengguna.
- Untuk server publik gunakan HTTPS dan cookie `Secure`.

## Skenario Pengujian API
Diuji di XAMPP (Apache 2.4.65, PHP 8.5.12, MySQL/MariaDB) memakai browser dan DevTools (tab Network dan Console).
Skenario tambahan juga dicakup skrip `tests/api_test.sh` (25 pemeriksaan: validasi, 404, 405, CSRF, PUT/PATCH/DELETE).

| No | Skenario | Hasil yang diamati | Bukti |
|---|---|---|---|
| 1 | GET endpoint artikel | 200, JSON `{"success":true,"data":[...]}` | `screenshots/20-api-get-json.png`, `23-network-get-post-get.png` |
| 2 | Halaman demo mengambil data (Fetch) | Daftar artikel tampil tanpa reload; belum login tampil peringatan | `screenshots/21-demo-belum-login.png`, `22-demo-sudah-login.png` |
| 3 | POST tanpa judul/isi | 400, `Judul dan isi wajib diisi` | `screenshots/32-post-400-console.png` |
| 4 | POST tanpa login | 401, JSON (bukan redirect HTML) | `screenshots/28-post-401-halaman-network.png`, `29`, `30`, `31` |
| 5 | POST valid setelah login | 201 Created, header `Location`, data muncul di daftar | `screenshots/24-post-201-headers.png`, `25-...payload.png`, `26-...response.png`, `27-...halaman.png` |
| 6 | Data tersimpan di database | Artikel id 5 tampil di tabel `artikel` | `screenshots/33-phpmyadmin-artikel.png` |
| 7 | Method tidak didukung | 405 + header `Allow` | `tests/api_test.sh` |
| 8 | Database tidak tersedia | 500 + pesan umum | `tests/api_test.sh` / dapat diuji dengan menghentikan MySQL |
| 9 | Data berisi karakter HTML | Ditampilkan sebagai teks (`textContent`) | `tests/api_test.sh`; dapat diuji dengan judul `<b>tes</b>` |
| 10 | PUT / PATCH / DELETE (pengayaan) | 200; id tidak ada 404; id tidak valid 400 | `tests/api_test.sh` dan tombol Ubah/Hapus di halaman demo |
| 11 | CRUD dan auth P10-11 tetap jalan | Modul artikel, kategori, login, dashboard tidak diubah | uji manual |

Catatan: pesan merah `POST ... 401/400` di Console adalah log bawaan browser untuk respons 4xx, bukan error kode.

### Screenshot Praktikum 12
**GET endpoint dan halaman demo**

![JSON endpoint](screenshots/20-api-get-json.png)
![Demo belum login](screenshots/21-demo-belum-login.png)
![Demo sudah login](screenshots/22-demo-sudah-login.png)
![Network GET, POST, GET](screenshots/23-network-get-post-get.png)

**POST valid (201)**

![Headers 201](screenshots/24-post-201-headers.png)
![Payload](screenshots/25-post-201-payload.png)
![Response](screenshots/26-post-201-response.png)
![Halaman setelah POST](screenshots/27-post-201-halaman.png)

**POST tanpa login (401)**

![Halaman dan Network 401](screenshots/28-post-401-halaman-network.png)
![Headers 401](screenshots/29-post-401-headers.png)
![Payload 401](screenshots/30-post-401-payload.png)
![Response 401](screenshots/31-post-401-response.png)

**POST input kosong (400)**

![Console 400](screenshots/32-post-400-console.png)

**Data tersimpan di database**

![phpMyAdmin](screenshots/33-phpmyadmin-artikel.png)

## Kendala dan Solusi (Praktikum 12)
| Kendala | Solusi |
|---|---|
| Contoh modul memakai `$db->conn->query()`, padahal `$conn` pada `Database` bersifat `protected` | Menambah method publik `getArtikelApi()`, `getArtikelApiById()`, `insertArtikelApi()`, `updateArtikelApi()`; enkapsulasi dipertahankan. |
| Contoh modul memakai prefix tetap `/Lab10Web/...` | Folder project `lab10_php_oop`; URL API dan JS dibuat dari `url()`/`BASE_URL` dan diteruskan ke JS lewat atribut `data-*`. |
| Tabel `artikel` punya kolom `status`, `tag`, `kategori_id`, `isi NOT NULL` (lebih lengkap dari contoh `judul, isi`) | API hanya mengisi `judul` dan `isi`; kolom lain memakai default skema. |
| Router `index.php` hanya memetakan route dari whitelist, dan endpoint API harus mengirim JSON murni tanpa template | `api/artikel.php` berupa file mandiri yang ada di disk, sehingga aturan `!-f` di `.htaccess` melewatkannya; halaman demo didaftarkan di whitelist. |
| Endpoint tidak boleh mengalihkan ke halaman login (`Auth::requireLogin()` memakai redirect HTML) | Endpoint memakai pemeriksaan session sendiri yang mengembalikan `401` JSON. |
| Token CSRF Praktikum 11 dibaca dari `$_POST`, tidak cocok untuk body JSON | API membaca token dari header `X-CSRF-Token`, dibandingkan dengan `$_SESSION["csrf"]` yang sama. |
| `loadArtikel()` terpanggil dua kali saat script `defer` | Cek `document.readyState` sebelum memasang listener `DOMContentLoaded`. |
