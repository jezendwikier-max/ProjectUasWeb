<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = input("nama");
    if (!csrfValid()) $errors[] = "Sesi form tidak valid, kirim ulang.";
    if ($nama === "") $errors[] = "Nama kategori wajib diisi.";
    if (strlen($nama) > 100) $errors[] = "Nama maksimal 100 karakter.";

    if (!$errors) {
        try {
            $simpan($nama);
            setFlash("sukses", "Kategori berhasil disimpan.");
            redirect("kategori/index");
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex; // 1062 = data duplikat
            $errors[] = "Nama kategori sudah ada.";
        }
    }
}

if ($errors) {
    echo '<ul class="error">';
    foreach ($errors as $err) echo "<li>" . e($err) . "</li>";
    echo "</ul>";
}

$form = new Form($aksi, $tombol);
$form->addHidden("csrf", csrfToken());
$form->addField("nama", "Nama Kategori", "text", [], true, $nama);
$form->displayForm();
