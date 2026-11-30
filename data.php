<?php
session_start ();

$PERTANYAAN = [
    ['id' => 'p1', 'kategori' => 'teknologi', 'text' => 'Saya tertarik mempelajari pemrograman, aplikasi, atau cara kerja sistem digital.'],
    ['id' => 'p2', 'kategori' => 'teknologi', 'text' => 'Saya senang membongkar, merakit, atau memperbaiki perangkat keras, mesin, atau alat elekronik.'],
    ['id' => 'p3', 'kategori' => 'teknologi', 'text' => 'Saya lebih suka belajar melalui praktik langsung dilapangan atau laboratorium daripada sekedar membaca teori'],
    ['id' => 'p4', 'kategori' => 'teknologi', 'text' => 'Saya nyaman jika bekerja dengan peralatan fisik, perkakas, atau instrumen pengukuran.'],
    ['id' => 'p5', 'kategori' => 'kesehatan', 'text' => 'Saya tertarik mempelajari anatomi tubuh manusia, penyakit, obat-obatan, dan cara menjaga kesehatan.'],
    ['id' => 'p6', 'kategori' => 'kesehatan', 'text' => 'Saya tetap tenang dan sigap saat menghadapi situasi darurat atau kondisi yang membutuhkan pertolongan cepat.'],
    ['id' => 'p7', 'kategori' => 'kesehatan', 'text' => 'Saya sabar mendampingi orang yang sedang sakit atau membutuhkan perawatan jangka panjang.'],
    ['id' => 'p8', 'kategori' => 'kesehatan', 'text' => 'Saya senang membantu orang lain agar memiliki kondisi fisik yang lebih baik.'],
    ['id' => 'p9', 'kategori' => 'bisnis', 'text' => 'Saya tertarik berwirausaha, mengelola uang, atau mengembangkan sebuah usaha.'],
    ['id' => 'p10', 'kategori' => 'bisnis', 'text' => 'Saya percaya diri saat harus memimpin kelompok, mengambil keputusan, atau berbicara didepan umum.'],
    ['id' => 'p11', 'kategori' => 'bisnis', 'text' => 'Saya tertantang untuk mengambil risiko yang terukur demi mencapai target yang terukur demi mencapai target ambisius.'],
    ['id' => 'p12', 'kategori' => 'bisnis', 'text' => 'Saya senang menyusun strategi, merencanakan kegiatan, dan mengatur sumber daya.'],
    ['id' => 'p13', 'kategori' => 'pendidikan', 'text' => 'Saya senang menjelaskan sesuatu dan membantu orang lain memahami hal baru.'],
    ['id' => 'p15', 'kategori' => 'pendidikan', 'text' => 'Saya tertarik pada cara belajar, perkembangan manusia, dan dunia pendidikan.'],
    ['id' => 'p16', 'kategori' => 'pendidikan', 'text' => 'Saya tetap bersemangat meski harus mengulang penjelasan dengan cara yang berbeda agar orang lain mengerti.'],
    ['id' => 'p17', 'kategori' => 'pendidikan', 'text' => 'Saya menyukai kegiatan merancang modul, presentasi, permainan edukatif, atau lembar latihan belajar.'],
    ['id' => 'p18', 'kategori' => 'design', 'text' => 'Saya senang membuat karya visual seperti ilustrasi, desain, foto, atau video.'],
    ['id' => 'p19', 'kategori' => 'design', 'text' => 'Saya tertarik menggabungkan kreativitas dengan pemecahan masalah.'],
    ['id' => 'p20', 'kategori' => 'design', 'text' => 'Saya merasa puas ketika berhasil mengubah ide abstrak dikepala menjadi sketsa, prototipe, atau karya visual nyata.'],
    ['id' => 'p21', 'kategori' => 'design', 'text' => 'saya tertarik memahami begaimana sebuah karya desaain memengaruhi emosi, kenyamanan, atau keputusan orang yang melihat dan menggunakannya.'],
    ['id' => 'p22', 'kategori' => 'sosial', 'text' => 'Saya tertarik memahami perilaku manusia dan permasalahan di masyarakat.'],
    ['id' => 'p23', 'kategori' => 'sosial', 'text' => 'Saya senang berkomunikasi, bekerja sama, dan terlibat dalam kegiatan sosial.'],
    ['id' => 'p24', 'kategori' => 'sosial', 'text' => 'Saya tertarik mengikuti berita, isu, kebijakan publik, budaya populer, atau perubahan sosial yang terjadi.'],
    ['id' => 'p25', 'kategori' => 'sosial', 'text' => 'Saya menikmati berdiskusi, bertukar pendapat, atau mendengar sudut padang yang berbeda dari orang lain.'],
    ['id' => 'p26', 'kategori' => 'ilmu budaya', 'text' => 'Saya tertarik membaca karya satra,esai, kisah sejarah, atau tulisan yang membahas, makna dibalik sebuah fenomena budaya.'],
    ['id' => 'p27', 'kategori' => 'ilmu budaya', 'text' => 'Saya senang mengunjungi museum, situs sejarah, ruang pameran seni, festival budaya, atau membaca arsip/catatan lama.'],
    ['id' => 'p28', 'kategori' => 'ilmu budaya', 'text' => 'Saya tertarik memahami bagaimana mitos, simbolisme, atau nilai tradisi mempengaruhi kehidupan manusia hingga masa kini.'],
    ['id' => 'p29', 'kategori' => 'ilmu budaya', 'text' => 'Saya menikmati kegiatan menulis,bercerita, menerjemahkan makna, atau mengulas karya seni, film, dan pertunjukan.'],
    ['id' => 'p30', 'kategori' => 'pertanian dan peternakan', 'text' => 'Saya tertarik mengamati pertumbuhan tanaman, cuaca, atau perilaku hewan ternak dilingkungan sekitar.'],
    ['id' => 'p31', 'kategori' => 'pertanian dan peternakan', 'text' => 'Saya merasa terdorong untuk berkonribusi dalam menjaga ketahanan pangan, kesejahteraan hewan, atau berkelanjutan lahan.'],
    ['id' => 'p32', 'kategori' => 'pertanian dan peternakan', 'text' => 'Saya senang melakukan aktivitas lapangan, eksperimen sederhana, atau praktik langsung yang melibatkan alam dan makhluk hidup.'],
    ['id' => 'p33', 'kategori' => 'pertanian dan peternakan', 'text' => 'Saya sabar melakukan pengamatan rutin secara teliti dan mencatat perubahan kecil dari waktu ke waktu.'],
    ['id' => 'p34', 'kategori' => 'analitis dan riset', 'text' => 'Saya senang memecahkan teka-teki logika, soal analitis, permodelan, atau masalah yang membutuhkan alur berpikir sistematis.'],
    ['id' => 'p35', 'kategori' => 'analitis dan riset', 'text' => 'Saya merasa puas ketika berhasil membuktikan suatu dugaan atau menemukan jawaban yang akurat setelah melalui proses pengujian.'],
    ['id' => 'p36', 'kategori' => 'analitis dan riset', 'text' => 'Saya mampu memecah masalah yang besar dan rumit menjadi bagian-bagian kecil yang lebih terukur dan mudah dianalisis.'],
    ['id' => 'p37', 'kategori' => 'analitis dan riset', 'text' => 'Saya dapat menyusun argumen atau laporan analisis secara runtut, objektif, dan berbasis bukti yang jelas.'],
];

$PROGRAM_STUDI = [
    'teknologi' => [
        'nama' => 'Teknologi dan Komputasi',
        'deskripsi' => 'Bidang yang berfokus pada teknologi, komputasi, sistem informasi, dan pemecahan masalah digital.',
        'prodi' => ['Informatika', 'Teknik Mesin', 'Teknik Komputer', 'Teknik Elektro'],
    ],
    'kesehatan' => [
        'nama' => 'Kesehatan dan Sains Hayati',
        'deskripsi' => 'Bidang yang mempelajari kesehatan manusia, ilmu hayati, dan pelayanan kesehatan.',
        'prodi' => ['Kesehatan Masyarakat', 'Keperawatan', 'Kebidanan', 'Kedokteran'],
    ],
    'bisnis' => [
        'nama' => 'Bisnis dan Manajemen',
        'deskripsi' => 'Bidang yang berkaitan dengan pengelolaan organisasi, kewirausahaan, dan strategi bisnis.',
        'prodi' => ['Manajemen', 'Akuntansi', 'Bisnis Digital', 'Administrasi Bisnis'],
    ],
    'pendidikan' => [
        'nama' => 'Pendidikan dan Pengajaran',
        'deskripsi' => 'Bidang yang berfokus pada proses belajar, pengembangan peserta didik, dan pengajaran.',
        'prodi' => ['Pendidikan Bahasa', 'Pendidikan IPS & Sosial', 'PGSD', 'Pendidikan MIPA'],
    ],
    'design' => [
        'nama' => 'Kreativitas dan Desain',
        'deskripsi' => 'Bidang yang menggabungkan kreativitas, komunikasi visual, dan perancangan karya.',
        'prodi' => ['Desain Komunikasi Visual', 'Desain Produk', 'Film dan Televisi', 'Fashion Design'],
    ],
    'sosial' => [
        'nama' => 'Sosial dan Humaniora',
        'deskripsi' => 'Bidang yang mempelajari manusia, komunikasi, masyarakat, dan dinamika sosial.',
        'prodi' => ['Psikologi', 'Ilmu Komunikasi', 'Sosiologi', 'Antropologi'],
    ],
    'ilmu budaya' => [
        'nama' => 'Ilmu budaya dan Humaniora',
        'deskripsi' => 'Bidang yang mempelajari manusia dari sisi ekspresi, bahasa, karya, sejarah, dan tradisi.',
        'prodi' => ['Sastra Indonesia', 'Sastra Jawa', 'Arkeologi', 'Antropologi budaya'],
    ],
    'pertanian dan peternakan' => [
        'nama' => 'Ilmu pertanian dan peternakan',
        'deskripsi' => 'Bidang yang mempelajari pengelolaan sumber daya hayati khususnya tanaman, lahan, ekossistem, dan hewan ternak.',
        'prodi' => ['Agroteknologi', 'Agribisnis', 'Agronomi', 'Teknologi Pangan', 'Peternakan', 'Teknologi Hasil Ternak'],
    ],
    'analitis dan riset' => [
        'nama' => 'saintis dan penelitian',
        'deskripsi' => 'Bidang yang mempelajari dengan cara mengumpulkan, mengolah data, dan menarik kesimpulan untuk memecahkan masalah.',
        'prodi' => ['Statistika', 'Matematika', 'Aktuaria', 'Fisika Murni', 'Kimia Murni'],
    ],
];
?>

<?php
// Function umum untuk mengamankan teks sebelum ditampilkan ke HTML.
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Mengubah skor numerik menjadi persentase 0-100.
function toPercentage(float $score, float $maxScore): int {
    if ($maxScore <= 0) {
        return 0;
    }
    return (int) round(($score / $maxScore) * 100);
}
?>