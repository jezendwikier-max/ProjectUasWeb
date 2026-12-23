<?php
if (Auth::check()) {
    redirect('dashboard/index');
}

$pesan = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = input('email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!csrfValid()) {
        $pesan = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {
        $user = $db->findUserByEmail($email);

        if ($user && $user['password_hash'] !== ''
            && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);   // cegah session fixation
            // Simpan data minimum. Jangan pernah menyimpan password_hash.
            $_SESSION['user'] = [
                'id'    => (int) $user['id'],
                'nama'  => $user['nama'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ];
            setFlash('sukses', 'Login berhasil.');
            redirect('dashboard/index');
        }
        // Pesan umum: tidak membocorkan apakah email terdaftar.
        $pesan = 'Email atau password tidak sesuai.';
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ''): ?>
    <div class="alert alert-gagal"><?= e($pesan) ?></div>
<?php endif; ?>
<?php
$form = new Form(url('auth/login'), 'Login');
$form->addHidden('csrf', csrfToken());
$form->addField('email', 'Email', 'email', [], true, $email);
$form->addField('password', 'Password', 'password', [], true);
$form->displayForm();
?>
<p><a href="<?= e(url('auth/register')) ?>">Belum punya akun? Registrasi</a></p>
