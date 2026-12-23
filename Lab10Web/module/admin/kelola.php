<?php
// Hanya role admin (dijaga router + Auth::requireRole).
Auth::requireRole('admin');

$users = $db->getAllUsers();
$jumlahAdmin = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
?>
<section>
    <h2>Kelola (Admin)</h2>
    <table class="data">
        <tr><th>Total pengguna</th><td><?= count($users) ?></td></tr>
        <tr><th>Admin</th><td><?= $jumlahAdmin ?></td></tr>
        <tr><th>User biasa</th><td><?= count($users) - $jumlahAdmin ?></td></tr>
    </table>
    <p><a class="btn" href="<?= e(url('user/index')) ?>">Kelola Data Pengguna</a></p>
</section>
