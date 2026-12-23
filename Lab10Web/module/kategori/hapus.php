<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfValid()) {
    setFlash("gagal", "Permintaan hapus tidak valid.");
    redirect("kategori/index");
}
$id = filter_var(input("id"), FILTER_VALIDATE_INT);
if (!$id || !$db->getKategori($id)) {
    setFlash("gagal", "Kategori tidak ditemukan.");
    redirect("kategori/index");
}
try {
    $db->deleteKategori($id);
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() !== 1451) throw $ex; // 1451 = masih dipakai foreign key
    setFlash("gagal", "Kategori masih dipakai artikel, tidak dapat dihapus.");
    redirect("kategori/index");
}
setFlash("sukses", "Kategori berhasil dihapus.");
redirect("kategori/index");
