<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
// Praktikum 12: halaman pemanggil API (Fetch/AJAX). Halaman publik; tombol tulis tetap
// ditolak server (401) jika pengguna belum login.
$loggedIn = Auth::check();
?>
<style>
    #daftar-artikel article { border: 1px solid #ccd3dd; border-radius: 4px; padding: 4px 12px; margin-bottom: 10px; }
    #daftar-artikel article h3 { margin: 8px 0 4px; }
    .api-aksi { margin: 6px 0 8px; }
    .api-aksi button { margin-right: 6px; }
    #form-artikel label { display: block; margin-top: 8px; font-weight: bold; }
    #form-artikel input[type=text], #form-artikel textarea { width: 100%; max-width: 480px; box-sizing: border-box; padding: 6px; }
    #form-artikel textarea { min-height: 90px; }
    .api-pesan.ok  { color: #145214; }
    .api-pesan.err { color: #7a1010; }
</style>

<h2>Daftar Artikel dari API</h2>
<?php if (!$loggedIn): ?>
    <p class="flash err">Anda belum login. Membaca data diperbolehkan, tetapi menyimpan, mengubah, dan menghapus akan
        ditolak server dengan status 401. <a href="<?= e(url("auth/login")) ?>">Login</a></p>
<?php endif; ?>

<div id="artikel-app"
     data-api="<?= e(url("api/artikel.php")) ?>"
     data-csrf="<?= $loggedIn ? e(csrf_token()) : "" ?>"
     data-logged-in="<?= $loggedIn ? "1" : "0" ?>">

    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>

    <h2>Tambah Artikel (tanpa reload)</h2>
    <form id="form-artikel">
        <label for="judul">Judul</label>
        <input type="text" id="judul" maxlength="150" required>
        <label for="isi">Isi</label>
        <textarea id="isi" required></textarea>
        <p>
            <button type="submit" id="tombol-simpan">Simpan Artikel</button>
            <button type="button" id="tombol-batal" hidden>Batal</button>
        </p>
    </form>
    <p id="pesan-api" class="api-pesan" aria-live="polite"></p>
</div>
<script src="<?= e(url("assets/js/artikel-api.js")) ?>" defer></script>
