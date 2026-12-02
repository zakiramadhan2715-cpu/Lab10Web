# Jawaban Praktikum 10 - PHP OOP dan Framework Modular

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

## Checklist Screenshot Laporan
- [x] `mobil.php` (class Mobil + hasil)
- [x] `class/Form.php` dan `form_input.php` (penggunaan Form) + hasil `terima.php`
- [x] `test_koneksi.php` (koneksi database)
- [x] Struktur direktori project di VS Code
- [x] `template/` (header, sidebar, footer) dan `index.php` (router)
- [x] Halaman `artikel/index`, `artikel/tambah` (termasuk error validasi), `artikel/ubah`
- [x] Hasil uji CRUD artikel dan kategori (tambah, ubah, hapus)
- [x] Halaman 404 (`/lab10_php_oop/admin/rahasia`)
- [ ] Repository GitHub `Lab10Web` + URL dikirim ke eCampus
