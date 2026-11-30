<?php
session_start();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProdiMatch - Program Studi MatchMaker </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class ="navbar">
    <a class="brand" href="index.php">
        <span class="brand-ikon">PM</span> ProdiMatch</a>
        <span class="nav-catatan">Kenali Minat-Bakatmu, Temukan arahmu</span>
</header>

<main class="hero container">
    <section class="hero-copy">
        <span class="alis">PROGRAM STUDI MATCHMAKER</span>
        <h1> Ayo Temukan Program Studi Yang <span>Cocok Denganmu.</span></h1>
        <p>Jawab beberapa pernyataan sederhana tentang minat dan kemampuanmu. ProdiMatch akan membantu menyusun rekomendasi program studi berdasarkan jawabanmu.</p>
        <div class="hero-points">
            <div>✓ Kuesioner singkat</div>
            <div>✓ Hasil berbentuk peringkat</div>
            <div>✓ Gratis dan mudah digunakan</div>
        </div>
        <a class="tombol primary" href="kuesioner_proses.php">Mulai Tes →</span></a>
        <p class="disclaimer">Catatan: hasil ini hanya rekomendasi awal, bukan penentu mutlak pilihan pendidikan kalian.</p>
    </section>
    <section class="hero-art" aria-label="Ilustrasi pilihan pendidikan">
         <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="art-card">
            <div class="art-cap">✦</div>
            <div class="art-title">Mimpimu<br><strong>Dimulai dari sini</strong></div>
            <div class="art-bars"><i></i><i></i><i></i></div>
            <div class="art-badge">✧ Eksplor Potensimu!</div>
        </div>
        <div class="floating float-top">💡 Minat</div>
        <div class="floating float-bottom">🎯 Bakat</div>
    </section>
</main>
<footer class="footer">© <?= date('Y') ?> ProdiMatch · Dibuat untuk pembelajaran Pemrograman Dasar</footer>
</body>
</html>