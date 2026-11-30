<?php
session_start();

if (!isset($_SESSION['jawaban'], $_SESSION['user_name'], $_SESSION['ranking'])) {
    header('Location: kuesioner_proses.php');
    exit;
}

$nama = htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8');
$ranking = $_SESSION['ranking'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi - ProdiMatch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a class="logo" href="index.php">
        <span class="brand-icon">PM</span> ProdiMatch</a>
    <a class="link-kembali" href="index.php">← Beranda</a>
</header>

<main class="container">
    <div class="page-heading">
        <span class="alis">HASIL KUESIONER</span>
        <h1>Halo, <?= $nama ?>!</h1>
        <p>Berikut 3 program studi yang paling sesuai dengan jawabanmu.</p>
    </div>

    <?php for ($i = 0; $i < min(3, count($ranking)); $i++): ?>
        <div class="pertanyaan">
            <h2>Peringkat <?= $i + 1 ?></h2>
            <h3><?= htmlspecialchars($ranking[$i]['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($ranking[$i]['bidang'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><?= htmlspecialchars($ranking[$i]['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
            <strong>Skor: <?= (int) $ranking[$i]['skor'] ?>%</strong>
        </div>
    <?php endfor; ?>

    <a href="kuesioner_proses.php" class="button primary">Ulangi Kuesioner</a>
    <a href="index.php" class="button secondary">Kembali ke Beranda</a>
</main>
<footer class="footer">ProdiMatch · Jawablah dengan jujur sesuai dirimu.</footer>
</body>
</html>
