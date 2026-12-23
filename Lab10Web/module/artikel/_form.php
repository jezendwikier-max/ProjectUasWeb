<?php
// Dipakai bersama oleh tambah.php dan ubah.php.
// Variabel yang disediakan pemanggil: $db, $data, $aksi, $tombol, $simpan (callable)
$kategori = array_column($db->getAllKategori(), "nama", "id");
$statusList = ["draft" => "Draft", "terbit" => "Terbit"];
$tagList = ["php" => "PHP", "web" => "Web", "database" => "Database"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tag = $_POST["tag"] ?? [];
    $data = [
        "judul"       => input("judul"),
        "kategori_id" => input("kategori_id"),
        "status"      => input("status"),
        "tag"         => is_array($tag) ? array_values(array_intersect(array_keys($tagList), $tag)) : [],
        "isi"         => input("isi"),
    ];

    // Validasi server-side
    if (!csrfValid()) $errors[] = "Sesi form tidak valid, kirim ulang.";
    if ($data["judul"] === "") $errors[] = "Judul wajib diisi.";
    if (strlen($data["judul"]) > 200) $errors[] = "Judul maksimal 200 karakter.";
    if (!isset($kategori[$data["kategori_id"]])) $errors[] = "Kategori wajib dipilih.";
    if (!isset($statusList[$data["status"]])) $errors[] = "Status wajib dipilih.";
    if ($data["isi"] === "") $errors[] = "Isi wajib diisi.";

    if (!$errors) {
        $simpan($data);
        setFlash("sukses", "Artikel berhasil disimpan.");
        redirect("artikel/index");
    }
}

if ($errors) {
    echo '<ul class="error">';
    foreach ($errors as $err) echo "<li>" . e($err) . "</li>";
    echo "</ul>";
}

$form = new Form($aksi, $tombol);
$form->addHidden("csrf", csrfToken());
$form->addField("judul", "Judul", "text", [], true, $data["judul"]);
$form->addField("kategori_id", "Kategori", "select", $kategori, true, $data["kategori_id"]);
$form->addField("status", "Status", "radio", $statusList, true, $data["status"]);
$form->addField("tag", "Tag", "checkbox", $tagList, false, $data["tag"]);
$form->addField("isi", "Isi", "textarea", [], true, $data["isi"]);
$form->displayForm();
