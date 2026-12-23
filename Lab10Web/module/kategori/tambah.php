<h2>Tambah Kategori</h2>
<?php
$nama   = "";
$aksi   = url("kategori/tambah");
$tombol = "Simpan";
$simpan = function ($n) use ($db) { $db->insertKategori($n); };
require __DIR__ . "/_form.php";
