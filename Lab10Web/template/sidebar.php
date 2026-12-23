<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand" href="<?= e(url('artikel/index')) ?>">Aplikasi Artikel</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
    <span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="menu">
<div class="navbar-nav me-auto">
<?php if (Auth::check()): ?>
        <a class="nav-link <?= isActive('dashboard/') ?>" href="<?= e(url('dashboard/index')) ?>">Dashboard</a>
    <a class="nav-link <?= isActive('profil/') ?>" href="<?= e(url('profil/index')) ?>">Profil</a>
    <a class="nav-link <?= isActive('artikel/') ?>" href="<?= e(url('artikel/index')) ?>">Data Artikel</a>
    <a class="nav-link <?= isActive('kategori/') ?>" href="<?= e(url('kategori/index')) ?>">Data Kategori</a>
    <?php if (Auth::isAdmin()): ?>
        <a class="nav-link <?= isActive('admin/') ?>" href="<?= e(url('admin/kelola')) ?>">Kelola (Admin)</a>
        <a class="nav-link <?= isActive('user/') ?>" href="<?= e(url('user/index')) ?>">Data Pengguna</a>
    <?php endif; ?>
    <a class="nav-link" href="<?= e(url('auth/logout')) ?>">Logout</a>
<?php else: ?>
    <a class="nav-link <?= isActive('artikel/') ?>" href="<?= e(url('artikel/index')) ?>">Data Artikel</a>
    <a class="nav-link <?= isActive('auth/login') ?>" href="<?= e(url('auth/login')) ?>">Login</a>
    <a class="nav-link <?= isActive('auth/register') ?>" href="<?= e(url('auth/register')) ?>">Registrasi</a>
<?php endif; ?>
</div>
<?php if (Auth::check()): ?>
    <span class="navbar-text"><?= e(Auth::user()['nama']) ?> (<?= e(Auth::user()['role']) ?>)</span>
<?php endif; ?>
</div>
</div>
</nav>
