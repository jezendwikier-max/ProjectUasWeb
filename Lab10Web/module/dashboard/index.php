<?php
$user = Auth::user();
$totalArtikel = count($db->getAllArtikel());
?>
<section>
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= e($user['nama']) ?></strong>.</p>
    <p>Email: <?= e($user['email']) ?></p>
    <p>Role: <span class="badge"><?= e($user['role']) ?></span></p>
    <p>Total artikel: <strong><?= $totalArtikel ?></strong></p>
    <p>
        <a class="btn" href="<?= e(url('artikel/index')) ?>">Kelola Artikel</a>
        <a class="btn" href="<?= e(url('profil/index')) ?>">Profil Saya</a>
        <?php if (Auth::isAdmin()): ?>
            <a class="btn" href="<?= e(url('admin/kelola')) ?>">Kelola (Admin)</a>
        <?php endif; ?>
    </p>
</section>
