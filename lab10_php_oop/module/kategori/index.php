<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
$db = new Database();
$daftar = $db->getAllKategori();
?>
<h2>Daftar Kategori</h2>
<p><a href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a></p>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Jumlah Artikel</th><th>Aksi</th></tr>
    <?php if (!$daftar): ?>
        <tr><td colspan="4">Belum ada kategori.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $k): ?>
        <tr>
            <td><?= e($k["id"]) ?></td>
            <td><?= e($k["nama"]) ?></td>
            <td><?= (int)$k["jumlah_artikel"] ?></td>
            <td>
                <a href="<?= e(url("kategori/ubah")) ?>?id=<?= (int)$k["id"] ?>">Ubah</a>
                <form method="POST" action="<?= e(url("kategori/hapus")) ?>" style="display:inline"
                      onsubmit="return confirm('Hapus kategori ini? Artikel terkait menjadi tanpa kategori.')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
