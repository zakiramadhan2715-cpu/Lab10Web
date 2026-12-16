# Bukti Pengujian API (log request/response nyata)

Dicatat otomatis dari Chromium (Playwright) saat menjalankan halaman `artikel/api-demo`; setara dengan tab Network > Fetch/XHR.
Lingkungan: PHP 8.3, MariaDB 10.11. Tanggal: 2026-12-15.

| No | Method | URL | Header X-CSRF-Token | Request body | Status | Content-Type | Response (dipotong) |
|---|---|---|---|---|---|---|---|
| 1 | GET | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"data":[]}` |
| 2 | POST | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `{"judul":"Percobaan tanpa login","isi":"Harus ditolak"}` | 401 | application/json; charset=utf-8 | `{"success":false,"message":"Silakan login terlebih dahulu"}` |
| 3 | GET | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"data":[]}` |
| 4 | POST | `/lab10_php_oop/api/artikel.php` | (ada) | `{"judul":"Belajar REST API","isi":"Endpoint, JSON, dan Fetch tanpa reload halaman."}` | 201 | application/json; charset=utf-8 | `{"success":true,"message":"Artikel berhasil ditambahkan","id":2,"data":{"id":2,"judul":"Belajar REST API","isi":"Endpoin` |
| 5 | GET | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"data":[{"id":2,"judul":"Belajar REST API","isi":"Endpoint, JSON, dan Fetch tanpa reload halaman.","stat` |
| 6 | POST | `/lab10_php_oop/api/artikel.php` | (ada) | `{"judul":"<img src=x onerror=alert(1)> & <b>tebal</b>","isi":"<script>alert(\"xss\")</scri` | 201 | application/json; charset=utf-8 | `{"success":true,"message":"Artikel berhasil ditambahkan","id":3,"data":{"id":3,"judul":"<img src=x onerror=alert(1)> & <` |
| 7 | GET | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"data":[{"id":3,"judul":"<img src=x onerror=alert(1)> & <b>tebal<\/b>","isi":"<script>alert(\"xss\")<\/s` |
| 8 | PUT | `/lab10_php_oop/api/artikel.php?id=2` | (ada) | `{"judul":"Belajar REST API (diperbarui)","isi":"Endpoint, JSON, dan Fetch tanpa reload hal` | 200 | application/json; charset=utf-8 | `{"success":true,"message":"Artikel berhasil diperbarui","data":{"id":2,"judul":"Belajar REST API (diperbarui)","isi":"En` |
| 9 | GET | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"data":[{"id":3,"judul":"<img src=x onerror=alert(1)> & <b>tebal<\/b>","isi":"<script>alert(\"xss\")<\/s` |
| 10 | DELETE | `/lab10_php_oop/api/artikel.php?id=3` | (ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"message":"Artikel berhasil dihapus","id":3}` |
| 11 | GET | `/lab10_php_oop/api/artikel.php` | (tidak ada) | `` | 200 | application/json; charset=utf-8 | `{"success":true,"data":[{"id":2,"judul":"Belajar REST API (diperbarui)","isi":"Endpoint, JSON, dan Fetch tanpa reload ha` |

Catatan: baris dengan status 401 adalah percobaan POST tanpa login; baris 201/200 dilakukan setelah login.
