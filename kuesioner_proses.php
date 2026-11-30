 
<?php
require_once 'data.php';

class Kuesioner {
    private $pertanyaan;
    private $historyJawaban = [];

    public function __construct($pertanyaan) {
        $this->pertanyaan = $pertanyaan;
    }

    public function validasiJawaban($jawaban) {
        $hasil = [];
        foreach ($this->pertanyaan as $soal) {
            $id = $soal['id'];
            if (!isset($jawaban[$id])) {
                return false;
            }
            $nilai = filter_var($jawaban[$id], FILTER_VALIDATE_INT);
            if ($nilai === false || $nilai < 1 || $nilai > 5) {
                return false;
            }
            $hasil[$id] = $nilai;
        }
        $this->pushJawaban($hasil);
        return $hasil;
    }
    public function pushJawaban($jawaban) {
        $this->historyJawaban[] = $jawaban;
    }
    public function popJawaban() {
        return array_pop($this->historyJawaban);
    }
    public function getPertanyaan() {
        return $this->pertanyaan;
    }
}

class Rekomendasi extends Kuesioner {
    private $kuesioner;
    private $program;

    public function __construct($kuesioner, $program) {
        $this->kuesioner = $kuesioner;
        $this->program = $program;
        parent::__construct($kuesioner->getPertanyaan());
    }

    public function getRanking($jawaban) {
        $total = [];
        $jumlah = [];

        foreach ($this->kuesioner->getPertanyaan() as $soal) {
            $kategori = $soal['kategori'];
            $nilai = $jawaban[$soal['id']];

            if (!isset($total[$kategori])) {
                $total[$kategori] = 0;
                $jumlah[$kategori] = 0;
            }

            $total[$kategori] += $nilai;
            $jumlah[$kategori]++;
        }

        // Membuat Queue program studi
        $queue = [];
        foreach ($this->program as $kategori => $data) {
            $rataRata = $total[$kategori] / $jumlah[$kategori];
            $skor = toPercentage($rataRata, 5);
            foreach ($data['prodi'] as $prodi) {

                $queue[] = [
                    'nama' => $prodi,
                    'bidang' => $data['nama'],
                    'deskripsi' => $data['deskripsi'],
                    'skor' => $skor
                ];
            }
        }

        // Mengambil data dari Queue
        $ranking = [];
        while (count($queue) > 0) {
            $ranking[] = array_shift($queue);
        }

        // Mengurutkan skor tertinggi
        usort($ranking, function ($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        return $ranking;
    }
}

// Membuat objek
$kuis = new Kuesioner($PERTANYAAN);
$rekomendasi = new Rekomendasi(
    $kuis,
    $PROGRAM_STUDI
);

$error = '';
$ranking = [];
$nama = '';

// Memproses jawaban ketika tombol diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['user_name'] ?? '');

    $jawaban = $kuis->validasiJawaban(
        $_POST['jawaban'] ?? []
    );

    if ($nama == '') {
        $error = 'Nama harus diisi.';
    } elseif ($jawaban === false) {
        $error = 'Semua pertanyaan wajib dijawab dengan benar.';
    } else {
        $ranking = $rekomendasi->getRanking($jawaban);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner - ProdiMatch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">
        <span class="brand-icon">PM</span> ProdiMatch</a>
    <a class="link-kembali" href="index.php">← Beranda</a>
</header>

<main class="container">
<?php if (!empty($ranking)): ?>
    <div class="page-heading">
        <span class="alis">HASIL KUESIONER</span>
        <h1>Halo, <?= e($nama) ?>!</h1>
        <p>Berikut 3 program studi yang paling sesuai dengan jawabanmu.</p>
    </div>
    <?php for ($i = 0; $i < 3; $i++): ?>
        <div class="pertanyaan">
            <h2>Peringkat <?= $i + 1 ?></h2>
            <h3><?= e($ranking[$i]['nama']) ?></h3>
            <p><?= e($ranking[$i]['bidang']) ?></p>
            <p><?= e($ranking[$i]['deskripsi']) ?></p>
            <strong>
                Skor: <?= $ranking[$i]['skor'] ?>%
            </strong>
        </div>
    <?php endfor; ?>
    <a href="kuesioner_proses.php" class="button primary"> Ulangi Kuesioner</a>
    <?php else: ?>
    <div class="page-heading">
        <span class="alis">KUESIONER MINAT & BAKAT</span>
        <h1>Kenali dirimu lebih jauh.</h1>
        <p>Pilih jawaban yang paling sesuai dengan dirimu.</p>
    </div>

    <?php if ($error != ''): ?>
        <div class="alert">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="kuesioner_proses.php">
        <section class="nama-panel">
            <label for="user_name">Nama panggilanmu</label>
            <input
                type="text"
                id="user_name"
                name="user_name"
                maxlength="60"
                required
                placeholder="Contoh: Bagaskara"
                value="<?= e($nama) ?>">
        </section>
        <div class="scale-note">
            <strong>Skala Penilaian</strong>
            <p>1 = Sangat tidak sesuai</p>
            <p>2 = Tidak sesuai</p>
            <p>3 = Netral</p>
            <p>4 = Sesuai</p>
            <p>5 = Sangat sesuai</p>
        </div>

        <?php foreach ($PERTANYAAN as $soal): ?>
            <div class="pertanyaan">
                <p>
                    <?= e($soal['text']) ?>
                </p>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <label>
                        <input
                            type="radio"
                            name="jawaban[<?= e($soal['id']) ?>]"
                            value="<?= $i ?>"
                            required>
                        <?= $i ?>
                    </label>
                <?php endfor; ?>
            </div>
        <?php endforeach; ?>

        <div class="submit-area">
            <p>Total pertanyaan: <?= count($PERTANYAAN) ?></p>
            <button type="submit" class="button primary">Lihat Rekomendasi →</button>
        </div>
    </form>
<?php endif; ?>
</main>
<footer class="footer">ProdiMatch · Jawablah dengan jujur sesuai dirimu.</footer>
</body>
</html>