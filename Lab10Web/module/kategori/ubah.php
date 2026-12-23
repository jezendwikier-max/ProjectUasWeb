<?php
$id  = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$row = $id ? $db->getKategori($id) : null;
if (!$row) {
    http_response_code(404);
    echo "<h2>404 - Kategori tidak ditemukan</h2>";
    return;
}
?>
<h2>Ubah Kategori</h2>
<?php
$nama   = $row["nama"];
$aksi   = url("kategori/ubah") . "?id=" . $id;
$tombol = "Simpan Perubahan";
$simpan = function ($n) use ($db, $id) { $db->updateKategori($id, $n); };
require __DIR__ . "/_form.php";
