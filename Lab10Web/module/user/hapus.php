<?php
// Hapus hanya lewat POST + token CSRF.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('gagal', 'Penghapusan harus melalui tombol Hapus.');
    redirect('user/index');
}
if (!csrfValid()) {
    setFlash('gagal', 'Token keamanan tidak valid.');
    redirect('user/index');
}

$id = filter_var(input('id'), FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID tidak valid.');
    redirect('user/index');
}
if ($id === (int) Auth::user()['id']) {
    setFlash('gagal', 'Akun yang sedang dipakai tidak dapat dihapus.');
    redirect('user/index');
}
if (!$db->getUser($id)) {
    setFlash('gagal', 'Data tidak ditemukan.');
    redirect('user/index');
}

$db->deleteUser($id);
setFlash('sukses', 'Pengguna berhasil dihapus.');
redirect('user/index');
