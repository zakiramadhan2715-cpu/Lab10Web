# Jawaban Praktikum 10, 11, dan 12

# Bagian A - Praktikum 10: PHP OOP dan Framework Modular

## Latihan 3 - Nomor 6: Mengapa input tidak boleh langsung digabung ke string SQL?
Input pengguna bisa berisi sintaks SQL yang ikut dieksekusi (SQL injection).
```php
$sql = "DELETE FROM users WHERE id = $id";   // $id = "1 OR 1=1"
// menjadi: DELETE FROM users WHERE id = 1 OR 1=1  -> semua data terhapus
```
Prepared statement mengirim struktur query dan nilai secara terpisah (`bind_param`), sehingga nilai selalu
diperlakukan sebagai data, bukan perintah SQL.

## Pertanyaan Pemahaman
1. **Class vs object.** Class adalah cetak biru; object adalah instance hasil `new`. `Mobil` adalah class,
   `$mobilA = new Mobil()` adalah object. Dari satu class bisa dibuat banyak object dengan data berbeda.
2. **Constructor.** `__construct()` mengisi nilai awal property. Dijalankan otomatis saat object dibuat dengan `new`.
3. **Visibility.** `public` bisa diakses dari mana saja; `private` hanya dari class yang mendeklarasikannya;
   `protected` dari class itu dan class turunannya.
4. **`$this`.** Referensi ke object yang sedang menjalankan method, dipakai untuk mengakses property/method miliknya (`$this->warna`).
5. **Class library tidak menghasilkan halaman.** File class hanya berisi deklarasi (definisi), tidak ada `echo`
   di luar method. Output baru muncul saat object dibuat dan method dipanggil oleh halaman yang memuatnya.
6. **Alur Form.** `require_once` Form.php -> `new Form(action, label_submit)` -> `addField()` untuk tiap field ->
   `displayForm()` mencetak HTML form.
7. **Tanggung jawab Database.** Mengelola koneksi dan operasi data (baca, tambah, ubah, hapus) serta menyembunyikan detail
   mysqli dari halaman aplikasi.
8. **Konfigurasi dipisah.** Agar kredensial mudah diganti tanpa mengubah class, class bisa dipakai di lingkungan berbeda,
   dan `config.php` bisa dikecualikan dari repository publik.
9. **Module vs template.** Module berisi fitur/halaman (konten per fitur, mis. artikel); template berisi layout bersama
   (header, sidebar, footer) yang membungkus konten semua module.
10. **Front controller.** `index.php` menjadi satu pintu masuk: memuat class, membaca URL, memilih route, memasang template,
    dan menampilkan 404 bila route tidak ada.
11. **.htaccess.** Jika request bukan file (`!-f`) dan bukan direktori (`!-d`), `RewriteRule` meneruskannya ke
    `index.php/$1`, sehingga URL cukup `/artikel/tambah` dan path terbaca lewat `PATH_INFO`.
12. **Whitelist route.** Agar hanya file yang terdaftar yang bisa dimuat. Tanpa whitelist, path dari URL bisa dimanipulasi
    (mis. `../`) untuk memanggil file yang tidak direncanakan.
13. **SQL injection dan prepared statement.** Risikonya: penyerang mengubah makna query (membaca, mengubah, atau menghapus
    data). Prepared statement memisahkan query dan data sehingga input tidak bisa menjadi bagian perintah SQL.
14. **Alur request.** Browser meminta `/artikel/tambah` -> Apache + `.htaccess` menulis ulang ke `index.php/artikel/tambah` ->
    `index.php` memuat class, membaca `PATH_INFO`, mencocokkan whitelist -> `header.php` (+ sidebar) -> `module/artikel/tambah.php`
    (memakai Form dan Database) -> `footer.php` -> HTML dikirim ke browser.

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| phpMyAdmin menampilkan `#1046 No database selected` saat menjalankan banyak query | `CREATE DATABASE` lalu `USE latihan_oop` dijalankan terpisah; query berikutnya berhasil. Bisa dihindari dengan memilih database di panel kiri. |
| Pesan "data user dihapus" muncul tetapi baris masih tampil | `deleteUser()` memeriksa `affected_rows > 0`, dan `getAllUsers()` dipanggil setelah proses POST. |
| Email duplikat menyebabkan exception | Ditangkap sebagai `mysqli_sql_exception` dan ditampilkan sebagai pesan gagal. |
| Redirect gagal karena template sudah mengirim output | `ob_start()` di awal `index.php`; `redirect()` membersihkan buffer sebelum `header()`. |
| `.htaccess` tidak berfungsi | Aktifkan `mod_rewrite`, set `AllowOverride All`, sesuaikan `RewriteBase`, restart Apache. |

## Checklist Screenshot Laporan (Praktikum 10)
- [x] `mobil.php` (class Mobil + hasil)
- [x] `class/Form.php` dan `form_input.php` (penggunaan Form) + hasil `terima.php`
- [x] `test_koneksi.php` (koneksi database)
- [x] Struktur direktori project di VS Code
- [x] `template/` (header, sidebar, footer) dan `index.php` (router)
- [x] Halaman `artikel/index`, `artikel/tambah` (termasuk error validasi), `artikel/ubah`
- [x] Hasil uji CRUD artikel dan kategori (tambah, ubah, hapus)
- [x] Halaman 404 (`/lab10_php_oop/admin/rahasia`)
- [ ] Repository GitHub `Lab10Web` + URL dikirim ke eCampus


---

# Bagian B - Praktikum 11: Autentikasi dan Manajemen Sesi

## Pertanyaan Pemahaman
1. **Autentikasi vs otorisasi.** Autentikasi memastikan *siapa* pengguna (email + password). Otorisasi menentukan *apa yang boleh*
   dilakukan pengguna itu (mis. hanya admin boleh mengelola kategori).
2. **Mengapa password tidak disimpan sebagai teks biasa.** Jika database bocor atau dibaca orang yang tidak berhak,
   semua password langsung terbaca, dan banyak orang memakai password yang sama di layanan lain. Yang disimpan cukup hash satu arah.
3. **`password_hash()` vs `password_verify()`.** `password_hash()` membuat hash (dengan salt acak) saat registrasi.
   `password_verify($password, $hash)` memeriksa apakah password yang diketik cocok dengan hash tersimpan saat login. Hash tidak bisa dibalik.
4. **Fungsi `session_start()`.** Memulai atau melanjutkan session (membaca cookie ID session dan memuat `$_SESSION`).
   Harus dipanggil sebelum output apa pun karena ia mengirim header (cookie); jika sudah ada output muncul error "headers already sent".
5. **`session_regenerate_id(true)` setelah login.** Mengganti ID session lama dengan yang baru dan menghapus yang lama, untuk mencegah
   *session fixation* (penyerang memaksa korban memakai ID session yang sudah diketahui penyerang).
6. **Data layak disimpan di session.** Data identitas non-rahasia secukupnya: `id`, `nama`, `email`, `role`.
   Jangan simpan password atau `password_hash`.
7. **Mengapa dashboard diperiksa di sisi server.** Semua yang berjalan di browser dapat dimanipulasi atau dilewati;
   server adalah satu-satunya tempat yang bisa dipercaya untuk memutuskan akses. Karena itu `Auth::requireLogin()` dipanggil di router.
8. **Menyembunyikan menu vs membatasi route.** Menyembunyikan menu hanya mengubah tampilan; pengguna tetap dapat mengetik URL langsung.
   Pembatasan route (`protectedRoutes`, `requireRole`) benar-benar menolak request di server.
9. **Mengapa role tidak boleh dipilih bebas saat registrasi.** Siapa pun bisa mendaftar sebagai admin dan mendapat hak penuh
   (eskalasi hak akses). Role diset tetap `user` di `registerUser()`; admin diatur lewat database.
10. **Alur login hingga dashboard.** Browser mengirim email + password (POST + CSRF) -> router memuat `auth/login` ->
    `findUserByEmail()` mengambil akun dengan prepared statement -> `password_verify()` memeriksa hash ->
    `session_regenerate_id(true)` dan `$_SESSION["user"]` diisi -> redirect ke `dashboard/index` -> router memeriksa
    `Auth::requireLogin()` -> `module/dashboard/index.php` menampilkan data dari session (dengan `htmlspecialchars`).

## Kendala dan Solusi (Praktikum 11)
| Kendala | Solusi |
|---|---|
| Insert dari `users.php` (Latihan 3) gagal setelah kolom `password_hash` dibuat `NOT NULL` | `insertUser()` diperbarui agar mengisi `password_hash` (hash acak) dan `role` `user`; Latihan 3 tetap berjalan. |
| Redirect di `Auth::requireLogin()` memakai URL tetap `/Lab10Web/` pada contoh modul, padahal folder project `lab10_php_oop` | Memakai helper `redirect()` dan `BASE_URL` yang sudah ada di `index.php`, sehingga bebas dari nama folder. |
| Contoh `index.php` di modul tidak memuat route kategori, hapus, dan helper project | `index.php` Praktikum 10 dipertahankan; hanya `Auth`, route auth/dashboard, `protectedRoutes`, dan `adminRoutes` yang ditambahkan. |
| Tabel `users` lama tidak punya kolom baru dan bisa sudah berisi data | `database.sql` untuk instalasi baru dan `migrasi_praktikum11.sql` (langkah bertahap: kolom nullable, isi hash, ubah NOT NULL). |
| Logout lewat link GET rawan dipicu situs lain | Logout memakai POST + token CSRF (helper `csrf_valid()` yang sudah ada); pesan "Anda telah logout" dibawa lewat parameter URL `?logout=1` karena session lama sudah dihapus. |

# Bagian C - Praktikum 12: Integrasi API dan Web Dinamis

## Pertanyaan Pemahaman
1. **API vs REST API.** API adalah antarmuka agar satu perangkat lunak bisa dipakai perangkat lunak lain (bentuknya bebas:
   library, SOAP, RPC, dll.). REST API adalah gaya perancangan API di atas HTTP yang berbasis *resource* (URL
   merepresentasikan sumber daya, misalnya `/api/artikel`) dan memakai method HTTP serta status code standar.
2. **Fungsi endpoint.** Alamat (URL + method) tempat sebuah resource dapat diminta atau diubah. Contoh: `GET api/artikel.php`
   mengambil daftar artikel, `POST api/artikel.php` membuat artikel.
3. **GET, POST, PUT/PATCH, DELETE.** GET membaca data (tidak mengubah apa pun). POST membuat data baru. PUT mengganti
   resource secara keseluruhan (judul dan isi dikirim lengkap). PATCH mengubah sebagian field saja. DELETE menghapus resource.
4. **Mengapa JSON.** Ringan, berbentuk teks sehingga mudah dibaca manusia, tidak bergantung bahasa, dan langsung
   dipetakan ke objek/array JavaScript (`response.json()`) serta PHP (`json_encode`/`json_decode`).
5. **JSON vs form-urlencoded.** Form-urlencoded berbentuk `judul=A&isi=B`, datar, dibaca PHP otomatis ke `$_POST`.
   JSON mendukung struktur bersarang, tipe (angka, boolean, null), dan dibaca dari `php://input`
   dengan `json_decode`; header `Content-Type`-nya `application/json`.
6. **Mengapa `response.ok` diperiksa.** `fetch()` hanya menolak (reject) saat jaringan gagal. Status 400, 401, 404, atau 500
   tetap dianggap berhasil oleh Fetch, sehingga tanpa pemeriksaan `response.ok` kode akan memproses respons error seolah sukses.
7. **`JSON.stringify()` dan `response.json()`.** `JSON.stringify(obj)` mengubah objek JavaScript menjadi string JSON untuk body
   request. `response.json()` membaca body respons dan mengubah teks JSON menjadi objek JavaScript (mengembalikan Promise).
8. **Mengapa POST divalidasi di server.** Validasi di JavaScript bisa dilewati (DevTools, curl, Postman). Server adalah satu-satunya
   lapisan yang bisa dipercaya untuk menolak data kosong, tipe salah, atau terlalu panjang sebelum disimpan.
9. **Mengapa session cookie perlu CSRF.** Browser mengirim cookie secara otomatis ke domain tujuan, termasuk dari
   situs lain. Tanpa token yang tidak bisa ditebak, situs jahat dapat memicu POST/DELETE atas nama pengguna yang sedang login.
   Proyek ini mewajibkan header `X-CSRF-Token` yang dibandingkan dengan token di session.
10. **401, 403, 404, 500.** 401: belum login/autentikasi gagal. 403: sudah dikenali tetapi tidak berhak (di API ini juga dipakai
    untuk token CSRF salah). 404: resource atau endpoint tidak ada. 500: kesalahan di sisi server (mis. database mati).

## Kendala dan Solusi (Praktikum 12)
Lihat tabel "Kendala dan Solusi (Praktikum 12)" di `README.md`.
