<?php
$id   = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$user = $id ? $db->getUser($id) : null;

if (!$user) {
    setFlash('gagal', 'Data pengguna tidak ditemukan.');
    redirect('user/index');
}
?>
<h2>Ubah Pengguna</h2>
<?php
$mode = 'ubah';
$editSelf = ((int) $id === (int) Auth::user()['id']);
$roleLama = $user['role'];
$data = ['nama' => $user['nama'], 'email' => $user['email'], 'role' => $user['role']];
$aksi = url('user/ubah', ['id' => $id]);
$tombol = 'Perbarui';
$pesanSukses = 'Pengguna berhasil diperbarui.';
$simpan = function ($d, $pw) use ($db, $id, $editSelf) {
    $hash = $pw !== '' ? password_hash($pw, PASSWORD_DEFAULT) : null;
    $db->updateUser($id, $d['nama'], $d['email'], $d['role'], $hash);
    if ($editSelf) {   // jaga agar session tidak basi
        $_SESSION['user']['nama']  = $d['nama'];
        $_SESSION['user']['email'] = $d['email'];
    }
};
require __DIR__ . '/_form.php';
