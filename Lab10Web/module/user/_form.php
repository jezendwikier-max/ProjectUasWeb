<?php
// Form bersama tambah/ubah pengguna. Hanya admin yang sampai ke sini.
// Disediakan pemanggil: $mode, $data, $aksi, $tombol, $pesanSukses, $simpan,
//                       $editSelf, $roleLama
$errors = [];
$roles  = ['user' => 'User', 'admin' => 'Admin'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['nama' => input('nama'), 'email' => input('email'), 'role' => input('role')];
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    // Admin tidak boleh menurunkan role akunnya sendiri.
    if ($editSelf) $data['role'] = $roleLama;

    if (!csrfValid()) $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    if ($data['nama'] === '' || mb_strlen($data['nama']) > 100) $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    if (!validasiEmail($data['email']) || mb_strlen($data['email']) > 100) $errors[] = 'Email yang valid wajib diisi.';
    if (!isset($roles[$data['role']])) $errors[] = 'Role tidak valid.';

    if ($mode === 'tambah' || $password !== '') {
        if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
        elseif (strlen($password) > 72) $errors[] = 'Password maksimal 72 karakter.';
    }

    if (!$errors) {
        try {
            $simpan($data, $password);
            setFlash('sukses', $pesanSukses);
            redirect('user/index');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex;
            $errors[] = 'Email sudah digunakan akun lain.';
        }
    }
}

foreach ($errors as $err) {
    echo '<div class="alert alert-gagal">' . e($err) . '</div>';
}

$form = new Form($aksi, $tombol);
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama', 'text', [], true, $data['nama']);
$form->addField('email', 'Email', 'email', [], true, $data['email']);
$form->addField('password', $mode === 'tambah' ? 'Password (min. 8 karakter)' : 'Password Baru (kosongkan jika tidak diubah)',
    'password', [], $mode === 'tambah');
$form->addField('role', 'Role', 'select', $roles, true, $data['role']);
$form->displayForm();
if ($editSelf) echo '<p class="hint">Role akun yang sedang dipakai tidak dapat diubah.</p>';
?>
<p><a href="<?= e(url('user/index')) ?>">Batal</a></p>
