<?php
/**
 * helpers/functions.php - function umum yang dipakai banyak modul.
 */

// ---------- Tampilan ----------

function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

function ringkasTeks(string $teks, int $panjang = 50): string
{
    if (mb_strlen($teks) <= $panjang) {
        return $teks;
    }
    return mb_substr($teks, 0, $panjang) . '...';
}

// ---------- Validasi ----------

function validasiEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// ---------- URL dan routing ----------

/** URL bersih, contoh: url('user/ubah', ['id' => 1]) */
function url(string $route = 'dashboard', array $params = []): string
{
    $hasil = BASE_URL . '/' . ltrim($route, '/');
    return $params ? $hasil . '?' . http_build_query($params) : $hasil;
}

/** URL aset statis relatif terhadap folder project (tetap benar walau URL di-rewrite) */
function asset(string $path): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $base . '/assets/' . ltrim($path, '/');
}

function redirect(string $page, array $params = []): void
{
    header('Location: ' . url($page, $params));
    exit;
}

function isActive(string $prefix): string
{
    return strpos(CURRENT_ROUTE, $prefix) === 0 ? 'active' : '';
}

// ---------- Pesan sukses / gagal (flash message) ----------

function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilkanFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $kelas = $f['tipe'] === 'sukses' ? 'alert-sukses' : 'alert-gagal';
        echo '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
    }
}

// ---------- CSRF ----------

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfValid(): bool
{
    $kirim = $_POST['csrf'] ?? '';
    // Dibandingkan dengan csrfToken() agar token kosong tidak pernah lolos.
    return is_string($kirim) && hash_equals(csrfToken(), $kirim);
}

// ---------- Input ----------

function input(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}
