<?php
// Hapus data session, cookie session, lalu hentikan session.
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

// Mulai session baru (kosong) hanya untuk membawa pesan logout.
session_start();
session_regenerate_id(true);   // ID baru + cookie baru, agar pesan di bawah terbawa
setFlash('sukses', 'Anda sudah logout.');
redirect('auth/login');
