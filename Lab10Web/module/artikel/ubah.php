<?php
$id   = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$data = $id ? $db->getArtikel($id) : null;
if (!$data) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}
$data["tag"] = $data["tag"] === "" ? [] : explode(",", $data["tag"]);
?>
<h2>Ubah Artikel</h2>
<?php
$aksi   = url("artikel/ubah") . "?id=" . $id;
$tombol = "Simpan Perubahan";
$simpan = function (array $d) use ($db, $id) { $db->updateArtikel($id, $d); };
require __DIR__ . "/_form.php";
