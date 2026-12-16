<nav>
<?php if (Auth::check()): $u = Auth::user(); ?>
    <p>Halo, <strong><?= e($u["nama"]) ?></strong><br><small><?= e($u["role"]) ?></small></p>
    <a href="<?= e(url("dashboard/index")) ?>">Dashboard</a>
    <a href="<?= e(url("dashboard/profil")) ?>">Profil</a>
    <h4>Artikel</h4>
    <a href="<?= e(url("artikel/index")) ?>">Daftar Artikel</a>
    <a href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a>
    <a href="<?= e(url("artikel/api-demo")) ?>">Demo API (Fetch)</a>
    <?php if ($u["role"] === "admin"): ?>
    <h4>Kategori (admin)</h4>
    <a href="<?= e(url("kategori/index")) ?>">Daftar Kategori</a>
    <a href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a>
    <?php endif; ?>
    <form method="POST" action="<?= e(url("auth/logout")) ?>" style="margin-top:14px">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <button type="submit">Logout</button>
    </form>
<?php else: ?>
    <h4>Artikel</h4>
    <a href="<?= e(url("artikel/index")) ?>">Daftar Artikel</a>
    <a href="<?= e(url("artikel/api-demo")) ?>">Demo API (Fetch)</a>
    <h4>Akun</h4>
    <a href="<?= e(url("auth/login")) ?>">Login</a>
    <a href="<?= e(url("auth/register")) ?>">Registrasi</a>
<?php endif; ?>
</nav>
