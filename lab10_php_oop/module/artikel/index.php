<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
$db = new Database();
$daftar = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<p><a href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a></p>
<table class="data">
    <tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr>
    <?php if (!$daftar): ?>
        <tr><td colspan="7">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $a): ?>
        <tr>
            <td><?= e($a["id"]) ?></td>
            <td><?= e($a["judul"]) ?></td>
            <td><?= e($a["kategori"] ?? "-") ?></td>
            <td><?= e($a["status"]) ?></td>
            <td><?= $a["tag"] !== "" ? e(str_replace(",", ", ", $a["tag"])) : "-" ?></td>
            <td><?= e($a["created_at"]) ?></td>
            <td>
                <a href="<?= e(url("artikel/ubah")) ?>?id=<?= (int)$a["id"] ?>">Ubah</a>
                <form method="POST" action="<?= e(url("artikel/hapus")) ?>" style="display:inline"
                      onsubmit="return confirm('Hapus artikel ini?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
