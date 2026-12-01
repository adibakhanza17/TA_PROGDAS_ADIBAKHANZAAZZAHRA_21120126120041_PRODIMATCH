<?php
require_once 'auth.php';

if (!empty($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Semua kolom harus diisi.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Username harus terdiri dari 3–30 karakter.';
    } elseif (cariAkun($username)) {
        $error = 'Username sudah digunakan.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        global $userFile;

        $akun = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $dataAkun = json_encode($akun, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        file_put_contents($userFile, $dataAkun, FILE_APPEND | LOCK_EX);

        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - ProdiMatch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-icon">PM</span> ProdiMatch</a>
        <a href="index.php">Beranda</a>
    </header>

    <main class="auth-wrap">
        <section class="auth-card">
            <span class="alis">MULAI PERJALANANMU</span>
            <h1>Buat akun</h1>
            <p>Daftar untuk menyimpan hasil dan riwayat tesmu.</p>

            <?php if ($error): ?>
                <div class="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" minlength="3" maxlength="30" required autocomplete="username">

                <label for="password">Password</label>
                <input id="password" name="password" type="password" minlength="6" required autocomplete="new-password">

                <button class="button primary full" type="submit">Daftar</button>
            </form>

            <p class="auth-foot">Sudah punya akun? <a href="login.php">Login</a></p>
        </section>
    </main>
</body>
</html>
