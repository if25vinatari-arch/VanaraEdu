
<?php

$daftarKursus = [

    "komputer" => [
        "nama" => "Kursus Komputer",
        "kategori" => "Kursus Komputer",
        "ikon" => "01",
        "deskripsi" => "Program pembelajaran yang membantu peserta memahami penggunaan komputer dan mengembangkan keterampilan di bidang teknologi digital.",
        "materi" => [
            "Pengenalan komputer dan sistem operasi",
            "Penggunaan Microsoft Word",
            "Penggunaan Microsoft Excel",
            "Penggunaan Microsoft PowerPoint",
            "Dasar pemrograman dan teknologi digital"
        ],
        "manfaat" => [
            "Memahami penggunaan komputer",
            "Meningkatkan keterampilan aplikasi perkantoran",
            "Mengenal dasar teknologi dan pemrograman",
            "Mengembangkan kemampuan digital"
        ],
        "cocok" => "Peserta yang ingin meningkatkan keterampilan komputer, memahami aplikasi perkantoran, dan mengenal teknologi digital."
    ],

    "bahasa" => [
        "nama" => "Kursus Bahasa",
        "kategori" => "Kursus Bahasa",
        "ikon" => "02",
        "deskripsi" => "Program pembelajaran bahasa yang dirancang untuk meningkatkan kemampuan memahami, berbicara, membaca, dan menulis dalam komunikasi sehari-hari.",
        "materi" => [
            "Kosakata dan ungkapan sehari-hari",
            "Dasar tata bahasa",
            "Latihan percakapan",
            "Kemampuan membaca dan memahami teks",
            "Latihan menulis dan menyusun kalimat"
        ],
        "manfaat" => [
            "Meningkatkan kemampuan komunikasi",
            "Menambah kosakata",
            "Melatih kemampuan berbicara",
            "Meningkatkan pemahaman bahasa"
        ],
        "cocok" => "Peserta yang ingin meningkatkan kemampuan berbahasa dan mengembangkan keterampilan komunikasi."
    ],

    "desain" => [
        "nama" => "Kursus Desain",
        "kategori" => "Kursus Desain",
        "ikon" => "03",
        "deskripsi" => "Program pembelajaran yang mengenalkan kreativitas visual dan keterampilan membuat desain grafis menggunakan perangkat digital.",
        "materi" => [
            "Pengenalan desain grafis",
            "Dasar warna dan tipografi",
            "Prinsip tata letak desain",
            "Penggunaan aplikasi desain",
            "Pembuatan karya desain sederhana"
        ],
        "manfaat" => [
            "Mengembangkan kreativitas visual",
            "Memahami prinsip desain",
            "Meningkatkan keterampilan desain digital",
            "Menghasilkan karya desain sederhana"
        ],
        "cocok" => "Peserta yang tertarik pada kreativitas visual, desain grafis, dan pembuatan karya digital."
    ]

];

// Mengambil kategori kursus dari URL
$jenis = $_GET['kursus'] ?? '';

if (!array_key_exists($jenis, $daftarKursus)) {
    http_response_code(404);
    $kursus = null;
} else {
    $kursus = $daftarKursus[$jenis];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo $kursus
            ? htmlspecialchars($kursus['nama']) . ' | VanaraEdu'
            : 'Kursus Tidak Ditemukan | VanaraEdu'; ?>
    </title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>

<body class="guest-body">

    <!-- NAVBAR -->
    <nav class="guest-navbar">

        <div class="guest-logo">
            Vanara<span>Edu</span>
        </div>

        <div class="guest-nav-menu">
            <a href="index.php#beranda">Beranda</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="index.php#kursus">Kursus</a>
            <a href="index.php#keunggulan">Keunggulan</a>
        </div>

        <div class="guest-nav-button">
            <a href="login.php" class="guest-login-btn">Login</a>
        </div>

    </nav>


    <?php if ($kursus) : ?>

        <!-- DETAIL KURSUS -->
        <section class="guest-detail-hero">

            <div class="guest-detail-content">

                <span class="guest-label">
                    INFORMASI PROGRAM KURSUS
                </span>

                <h1>
                    <?php echo htmlspecialchars($kursus['nama']); ?>
                </h1>

                <p>
                    <?php echo htmlspecialchars($kursus['deskripsi']); ?>
                </p>

                <a href="#informasi" class="guest-primary-btn">
                    Lihat Informasi Kursus
                </a>

            </div>

            <div class="guest-detail-visual">
                <div class="guest-detail-number">
                    <?php echo htmlspecialchars($kursus['ikon']); ?>
                </div>

                <h2>VanaraEdu</h2>
                <p>Learning and Skill Development</p>
            </div>

        </section>


        <!-- DESKRIPSI -->
        <section class="guest-detail-section" id="informasi">

            <div class="guest-section-title">
                <span>INFORMASI KURSUS</span>
                <h2>Tentang Program Ini</h2>
            </div>

            <div class="guest-detail-description">
                <p>
                    <?php echo htmlspecialchars($kursus['deskripsi']); ?>
                </p>

                <p>
                    Melalui program ini, peserta dapat mengikuti
                    kegiatan pembelajaran yang terstruktur dengan
                    pendampingan tutor sesuai bidang kursus.
                </p>
            </div>

        </section>


        <!-- MATERI -->
        <section class="guest-detail-section guest-detail-light">

            <div class="guest-section-title">
                <span>MATERI PEMBELAJARAN</span>
                <h2>Apa yang Akan Dipelajari?</h2>

                <p>
                    Berikut gambaran materi yang tersedia
                    dalam program <?php echo htmlspecialchars($kursus['nama']); ?>.
                </p>
            </div>

            <div class="guest-detail-grid">

                <?php foreach ($kursus['materi'] as $index => $materi) : ?>

                    <div class="guest-detail-card">

                        <div class="guest-detail-card-number">
                            <?php echo sprintf("%02d", $index + 1); ?>
                        </div>

                        <h3>
                            <?php echo htmlspecialchars($materi); ?>
                        </h3>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- MANFAAT -->
        <section class="guest-detail-section">

            <div class="guest-section-title">
                <span>MANFAAT PROGRAM</span>
                <h2>Manfaat Mengikuti Kursus</h2>
            </div>

            <div class="guest-detail-grid">

                <?php foreach ($kursus['manfaat'] as $index => $manfaat) : ?>

                    <div class="guest-detail-card">

                        <div class="guest-detail-card-number">
                            <?php echo sprintf("%02d", $index + 1); ?>
                        </div>

                        <h3>
                            <?php echo htmlspecialchars($manfaat); ?>
                        </h3>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- PESERTA -->
        <section class="guest-detail-section guest-detail-light">

            <div class="guest-section-title">
                <span>INFORMASI PESERTA</span>
                <h2>Siapa yang Dapat Mengikuti?</h2>
            </div>

            <div class="guest-detail-description">
                <p>
                    <?php echo htmlspecialchars($kursus['cocok']); ?>
                </p>
            </div>

        </section>


        <!-- CTA -->
        <section class="guest-cta">

            <h2>Tertarik Mengikuti Kursus Ini?</h2>

            <p>
                Buat akun atau login untuk melanjutkan
                proses pendaftaran kursus di VanaraEdu.
            </p>

            <a href="login.php" class="guest-primary-btn">
                Daftar Kursus
            </a>

            <div class="guest-detail-back">
                <a href="index.php#kursus">
                    ← Kembali ke Daftar Kursus
                </a>
            </div>

        </section>

    <?php else : ?>

        <!-- KURSUS TIDAK DITEMUKAN -->
        <section class="guest-detail-not-found">

            <h1>Kursus Tidak Ditemukan</h1>

            <p>
                Maaf, informasi kursus yang kamu cari
                tidak tersedia.
            </p>

            <a href="index.php#kursus" class="guest-primary-btn">
                Kembali ke Daftar Kursus
            </a>

        </section>

    <?php endif; ?>


    <!-- FOOTER -->
    <footer class="guest-footer">

        <div class="guest-footer-brand">
            <h2>Vanara<span>Edu</span></h2>

            <p>
                Sistem Informasi Pengelolaan Kursus Berbasis Web.
            </p>
        </div>

        <div class="guest-footer-info">
            <h3>Navigasi</h3>
            <a href="index.php#beranda">Beranda</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="index.php#kursus">Kursus</a>
        </div>

        <div class="guest-footer-info">
            <h3>Akses</h3>
            <a href="login.php">Login</a>
        </div>

        <div class="guest-footer-bottom">
            <p>© 2026 VanaraEdu. All Rights Reserved.</p>
        </div>

    </footer>

</body>
</html>
