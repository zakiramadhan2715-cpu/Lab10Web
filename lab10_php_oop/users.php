<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "";

        if ($aksi === "tambah") {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Gagal: nama wajib diisi dan email harus valid.";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email)
                        ? "Berhasil: data user disimpan."
                        : "Gagal: data user tidak tersimpan.";
                } catch (mysqli_sql_exception $ex) {
                    // Contoh: email duplikat (kolom email UNIQUE)
                    error_log($ex->getMessage());
                    $pesan = "Gagal: email sudah terdaftar atau data tidak valid.";
                }
            }
        } elseif ($aksi === "hapus") {
            $id = (int)($_POST["id"] ?? 0);
            $pesan = $db->deleteUser($id)
                ? "Berhasil: data user dihapus."
                : "Gagal: data user tidak ditemukan.";
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}

$form = new Form("", "Tambah User");
$form->addField("nama", "Nama", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Class Database</title></head>
<body>
<h2>Data Users</h2>

<?php if ($pesan !== ""): ?>
    <p><strong><?= e($pesan) ?></strong></p>
<?php endif; ?>

<h3>Daftar User</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if (!$users): ?>
        <tr><td colspan="4">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= e($u["id"]) ?></td>
            <td><?= e($u["nama"]) ?></td>
            <td><?= e($u["email"]) ?></td>
            <td>
                <form method="POST" onsubmit="return confirm('Hapus user ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= e($u["id"]) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Tambah User</h3>
<?php
// Form menghasilkan field; kita sisipkan input tersembunyi "aksi" lewat buffer
ob_start();
$form->displayForm();
$html = ob_get_clean();
echo str_replace('method="POST">', 'method="POST"><input type="hidden" name="aksi" value="tambah">', $html);
?>
</body>
</html>