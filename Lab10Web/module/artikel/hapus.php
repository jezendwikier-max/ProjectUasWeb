<?php
// Hapus hanya lewat POST + token CSRF, bukan lewat link GET.
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfValid()) {
    setFlash("gagal", "Permintaan hapus tidak valid.");
    redirect("artikel/index");
}
$id = filter_var(input("id"), FILTER_VALIDATE_INT);
if (!$id || !$db->getArtikel($id)) {
    setFlash("gagal", "Artikel tidak ditemukan.");
    redirect("artikel/index");
}
$db->deleteArtikel($id);
setFlash("sukses", "Artikel berhasil dihapus.");
redirect("artikel/index");
