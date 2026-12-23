<?php
$admin = Auth::isAdmin();

// Ambil parameter pencarian dari URL (GET).
$ambil = fn(string $k): string => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : "";
$cari       = $ambil("cari");
$kategoriId = $ambil("kategori");
$status     = $ambil("status");

// Pagination.
$perHalaman   = 5;
$total        = $db->countArtikel($cari, $kategoriId, $status);
$totalHalaman = max(1, (int)ceil($total / $perHalaman));
$halaman      = min($totalHalaman, max(1, (int)$ambil("halaman")));
$offset       = ($halaman - 1) * $perHalaman;
$rows         = $db->cariArtikel($cari, $kategoriId, $status, $perHalaman, $offset);
?>
<h2>Daftar Artikel</h2>
<?php if ($admin): ?>
<p><a href="<?= e(url("artikel/tambah")) ?>">+ Tambah Artikel</a></p>
<?php else: ?>
<p class="hint">Hanya admin yang dapat menambah, mengubah, atau menghapus artikel.</p>
<?php endif; ?>
<form class="row g-2 mb-3" method="GET" action="<?= e(url("artikel/index")) ?>">
    <div class="col-12 col-md-4"><input class="form-control" type="text" name="cari" placeholder="Cari judul atau isi" value="<?= e($cari) ?>"></div>
    <div class="col-6 col-md-3"><select class="form-select" name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($db->getAllKategori() as $k): ?>
        <option value="<?= e($k["id"]) ?>" <?= (string)$k["id"] === $kategoriId ? "selected" : "" ?>><?= e($k["nama"]) ?></option>
        <?php endforeach; ?>
    </select></div>
    <div class="col-6 col-md-3"><select class="form-select" name="status">
        <option value="">Semua status</option>
        <option value="draft" <?= $status === "draft" ? "selected" : "" ?>>Draft</option>
        <option value="terbit" <?= $status === "terbit" ? "selected" : "" ?>>Terbit</option>
    </select></div>
    <div class="col-12 col-md-2 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit">Cari</button>
        <a class="btn btn-outline-secondary" href="<?= e(url("artikel/index")) ?>">Reset</a>
    </div>
</form>
<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
<tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><?php if ($admin): ?><th>Aksi</th><?php endif; ?></tr>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?= $offset + $i + 1 ?></td>
    <td><?= e($r["judul"]) ?></td>
    <td><?= e($r["kategori"]) ?></td>
    <td><?= e($r["status"]) ?></td>
    <td><?= e($r["tag"]) ?></td>
    <?php if ($admin): ?>
    <td>
        <a href="<?= e(url("artikel/ubah", ["id" => $r["id"]])) ?>">Ubah</a>
        <form class="inline" method="POST" action="<?= e(url("artikel/hapus")) ?>"
              onsubmit="return confirm('Hapus artikel ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= e($r["id"]) ?>">
            <button type="submit" class="btn-danger">Hapus</button>
        </form>
    </td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">Data tidak ditemukan.</td></tr><?php endif; ?>
</table>
</div>
<p>
    Total: <?= $total ?> artikel. Halaman <?= $halaman ?> dari <?= $totalHalaman ?>.
</p>
<?php if ($totalHalaman > 1): ?>
<nav aria-label="Halaman artikel">
    <ul class="pagination flex-wrap">
    <?php for ($p = 1; $p <= $totalHalaman; $p++): ?>
        <li class="page-item <?= $p === $halaman ? "active" : "" ?>">
            <a class="page-link" href="<?= e(url("artikel/index", ["cari" => $cari, "kategori" => $kategoriId, "status" => $status, "halaman" => $p])) ?>"><?= $p ?></a>
        </li>
    <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
