<h2>Tambah Pengguna</h2>
<?php
$mode = 'tambah';
$editSelf = false;
$roleLama = 'user';
$data = ['nama' => '', 'email' => '', 'role' => 'user'];
$aksi = url('user/tambah');
$tombol = 'Simpan';
$pesanSukses = 'Pengguna berhasil ditambahkan.';
$simpan = function ($d, $pw) use ($db) {
    $db->createUser($d['nama'], $d['email'], password_hash($pw, PASSWORD_DEFAULT), $d['role']);
};
require __DIR__ . '/_form.php';
