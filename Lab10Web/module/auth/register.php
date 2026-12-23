<?php
if (Auth::check()) {
    redirect('dashboard/index');
}

$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = input('nama');
    $email      = input('email');
    $password   = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';
    // Field "role" dari request SENGAJA diabaikan: akun publik selalu "user".

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!validasiEmail($email) || mb_strlen($email) > 100) {
        $errors[] = 'Email yang valid wajib diisi.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Password maksimal 72 karakter.';
    } elseif ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        if ($db->findUserByEmail($email)) {
            $errors[] = 'Email sudah terdaftar.';
        } else {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $db->registerUser($nama, $email, $hash);
                setFlash('sukses', 'Registrasi berhasil. Silakan login.');
                redirect('auth/login');
            } catch (mysqli_sql_exception $ex) {
                // 1062 = email sama terdaftar bersamaan (race condition)
                if ($ex->getCode() !== 1062) throw $ex;
                $errors[] = 'Email sudah terdaftar.';
            }
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-gagal"><?= e($err) ?></div>
<?php endforeach; ?>
<?php
$form = new Form(url('auth/register'), 'Daftar');
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama', 'text', [], true, $nama);
$form->addField('email', 'Email', 'email', [], true, $email);
$form->addField('password', 'Password (min. 8 karakter)', 'password', [], true);
$form->addField('konfirmasi', 'Konfirmasi Password', 'password', [], true);
$form->displayForm();
?>
<p><a href="<?= e(url('auth/login')) ?>">Sudah punya akun? Login</a></p>
