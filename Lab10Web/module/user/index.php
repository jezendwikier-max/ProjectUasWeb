<?php $users = $db->getAllUsers(); $saya = (int) Auth::user()['id']; ?>
<section>
    <h2>Data Pengguna</h2>
    <p><a class="btn" href="<?= e(url('user/tambah')) ?>">Tambah Pengguna</a></p>

    <div class="table-responsive">
<table class="table table-striped table-hover align-middle">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$users): ?>
            <tr><td colspan="5">Belum ada data.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge"><?= e($u['role']) ?></span></td>
                <td>
                    <a href="<?= e(url('user/ubah', ['id' => $u['id']])) ?>">Ubah</a>
                    <?php if ((int) $u['id'] !== $saya): ?>
                    <form class="inline" method="post" action="<?= e(url('user/hapus')) ?>"
                          onsubmit="return confirm('Hapus pengguna ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</section>
