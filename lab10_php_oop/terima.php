<?php
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$nama   = trim($_POST["nama"] ?? "");
$email  = trim($_POST["email"] ?? "");
$pass   = $_POST["pass"] ?? "";
$tgl    = $_POST["tgl_lahir"] ?? "";
$jk     = $_POST["jenis_kelamin"] ?? "";
$agama  = $_POST["agama"] ?? "";
$hobi   = $_POST["hobi"] ?? [];
$alamat = trim($_POST["alamat"] ?? "");

// Validasi sisi server (atribut required di HTML bisa dilewati)
$errors = [];
if ($nama === "") $errors[] = "Nama wajib diisi.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
if ($pass === "") $errors[] = "Password wajib diisi.";
if ($tgl === "") $errors[] = "Tanggal lahir wajib diisi.";
if ($jk === "") $errors[] = "Jenis kelamin wajib dipilih.";
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>

<?php if ($errors): ?>
    <ul style="color:red">
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><td>Nama</td><td><?= e($nama) ?></td></tr>
        <tr><td>Email</td><td><?= e($email) ?></td></tr>
        <tr><td>Password</td><td><?= str_repeat("*", strlen($pass)) ?> (tidak ditampilkan)</td></tr>
        <tr><td>Tanggal Lahir</td><td><?= e($tgl) ?></td></tr>
        <tr><td>Jenis Kelamin</td><td><?= e($jk === "L" ? "Laki-laki" : ($jk === "P" ? "Perempuan" : $jk)) ?></td></tr>
        <tr><td>Agama</td><td><?= e($agama) ?></td></tr>
        <tr><td>Hobi</td><td><?= $hobi ? e(implode(", ", (array)$hobi)) : "-" ?></td></tr>
        <tr><td>Alamat</td><td><?= nl2br(e($alamat)) ?></td></tr>
    </table>
<?php endif; ?>

<p><a href="form_input.php">&laquo; Kembali ke form</a></p>
</body>
</html>