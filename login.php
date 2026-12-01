<?php
require_once 'auth.php';
if (!empty($_SESSION['username'])) {
    header('Location: index.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $akun = cariAkun($username);
    if ($akun && password_verify($password, $akun['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $akun['username'];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!DOCTYPE html>
<html lang="id">
    <head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - ProdiMatch</title><link rel="stylesheet" href="style.css"></head><body>
<header class="navbar"><a class="brand" href="index.php"><span class="brand-icon">PM</span> ProdiMatch</a><a href="index.php">Beranda</a></header>
<main class="auth-wrap"><section class="auth-card"><span class="alis">SELAMAT DATANG KEMBALI</span><h1>Login</h1><p>Masuk untuk melanjutkan tes minat dan bakatmu.</p>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label for="username">Username</label><input id="username" name="username" type="text" required autocomplete="username"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"><button class="button primary full" type="submit">Masuk</button></form>
<p class="auth-foot">Belum punya akun? <a href="daftar.php">Daftar sekarang</a></p></section></main></body></html>
