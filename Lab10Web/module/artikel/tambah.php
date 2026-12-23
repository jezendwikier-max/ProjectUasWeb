<h2>Tambah Artikel</h2>
<?php
$data   = ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => [], "isi" => ""];
$aksi   = url("artikel/tambah");
$tombol = "Simpan";
$simpan = function (array $d) use ($db) { $db->insertArtikel($d); };
require __DIR__ . "/_form.php";
