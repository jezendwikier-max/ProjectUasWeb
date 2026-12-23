<?php $rows = $db->getAllKategori(); ?>
<h2>Daftar Kategori</h2>
<?php if (Auth::isAdmin()): ?>
<p><a href="<?= e(url("kategori/tambah")) ?>">+ Tambah Kategori</a></p>
<?php endif; ?>
<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
<tr><th>No</th><th>Nama</th><?php if (Auth::isAdmin()): ?><th>Aksi</th><?php endif; ?></tr>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($r["nama"]) ?></td>
    <?php if (Auth::isAdmin()): ?>
    <td>
        <a href="<?= e(url("kategori/ubah", ["id" => $r["id"]])) ?>">Ubah</a>
        <form class="inline" method="POST" action="<?= e(url("kategori/hapus")) ?>"
              onsubmit="return confirm('Hapus kategori ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= e($r["id"]) ?>">
            <button type="submit">Hapus</button>
        </form>
    </td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="3">Belum ada data.</td></tr><?php endif; ?>
</table>
</div>
