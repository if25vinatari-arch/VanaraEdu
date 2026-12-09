<?php
$kursus = [
    [
        "nama" => "Kursus Komputer",
        "deskripsi" => "Pelajari keterampilan komputer, pemrograman, dan teknologi digital.",
        "ikon" => "01"
    ],
    [
        "nama" => "Kursus Bahasa",
        "deskripsi" => "Tingkatkan kemampuan bahasa untuk komunikasi dan pengembangan diri.",
        "ikon" => "02"
    ],
    [
        "nama" => "Kursus Desain",
        "deskripsi" => "Pelajari kreativitas visual, desain grafis, dan keterampilan desain.",
        "ikon" => "03"
    ]
];

$keunggulan = [
    "Pembelajaran terstruktur",
    "Tutor yang berpengalaman",
    "Jadwal pembelajaran terorganisir",
    "Informasi kursus yang mudah diakses"
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VanaraEdu | Beranda</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="guest-body">

    <!-- NAVBAR -->
    <nav class="guest-navbar">

        <div class="guest-logo">
            Vanara<span>Edu</span>
        </div>

        <div class="guest-nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#kursus">Kursus</a>
            <a href="#keunggulan">Keunggulan</a>
        </div>

        <div class="guest-nav-button">
            <a href="login.php" class="guest-login-btn">Login</a>
        </div>

    </nav>


    <!-- HERO -->
    <section class="guest-hero" id="beranda">

        <div class="guest-hero-content">

            <span class="guest-label">
                SISTEM INFORMASI PENGELOLAAN KURSUS
            </span>

            <h1>
                Belajar dan Berkembang
                Bersama <span>VanaraEdu</span>
            </h1>

            <p>
                Temukan program kursus yang sesuai dengan minat,
                kembangkan keterampilan, dan raih pengalaman belajar
                yang lebih terstruktur bersama VanaraEdu.
            </p>

            <div class="guest-hero-button">
                <a href="#kursus" class="guest-primary-btn">
                    Jelajahi Kursus
                </a>

                <a href="#tentang" class="guest-secondary-btn">
                    Tentang Kami
                </a>
            </div>

        </div>

        <div class="guest-hero-visual">
            <div class="guest-visual-box">
                <div class="guest-visual-top">
                    <span>VanaraEdu</span>
                    <span>Learning</span>
                </div>

                <div class="guest-visual-content">
                    <div class="guest-circle">V</div>

                    <h2>Learning Journey</h2>

                    <p>
                        Learn something new.
                        Build your skills.
                    </p>
                </div>

                <div class="guest-visual-bottom">
                    <div>
                        <strong>Computer</strong>
                        <small>Technology</small>
                    </div>

                    <div>
                        <strong>Language</strong>
                        <small>Communication</small>
                    </div>

                    <div>
                        <strong>Design</strong>
                        <small>Creativity</small>
                    </div>
                </div>
            </div>
        </div>

    </section>


    <!-- TENTANG -->
    <section class="guest-about" id="tentang">

        <div class="guest-section-title">
            <span>TENTANG VANARAEDU</span>
            <h2>Platform Pengelolaan Kursus</h2>
        </div>

        <div class="guest-about-content">

            <p>
                VanaraEdu merupakan sistem informasi pengelolaan kursus
                berbasis web yang dirancang untuk memudahkan pengelolaan
                kegiatan kursus, mulai dari informasi kursus, pengelolaan
                kelas, jadwal, pendaftaran, absensi, hingga pembayaran.
            </p>

            <p>
                VanaraEdu menyediakan informasi kursus yang membantu
                pengunjung mengenal program pembelajaran serta memudahkan
                pengguna dalam mengakses layanan sesuai perannya.
            </p>

        </div>

    </section>


    <!-- KURSUS -->
    <section class="guest-course" id="kursus">

        <div class="guest-section-title">
            <span>PROGRAM KAMI</span>
            <h2>Jenis Kursus</h2>

            <p>
                Pilih bidang pembelajaran yang sesuai dengan
                minat dan keterampilan yang ingin dikembangkan.
            </p>
        </div>

        <div class="guest-course-grid">

            <?php foreach ($kursus as $data): ?>

                <div class="guest-course-card">

                    <div class="guest-course-number">
                        <?php echo $data["ikon"]; ?>
                    </div>

                    <h3><?php echo $data["nama"]; ?></h3>

                    <p><?php echo $data["deskripsi"]; ?></p>

                    <a href="detail_kursus.php?kursus=<?php echo strtolower(str_replace(' ', '-', str_replace('Kursus ', '', $data['nama']))); ?>"
                        class="guest-course-link">
                        Pelajari Lebih Lanjut →
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- KEUNGGULAN -->
    <section class="guest-benefit" id="keunggulan">

        <div class="guest-section-title">
            <span>KEUNGGULAN</span>
            <h2>Mengapa VanaraEdu?</h2>
        </div>

        <div class="guest-benefit-grid">

            <?php foreach ($keunggulan as $index => $item): ?>

                <div class="guest-benefit-card">

                    <div class="guest-benefit-number">
                        0<?php echo $index + 1; ?>
                    </div>

                    <h3><?php echo $item; ?></h3>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- CTA -->
    <section class="guest-cta">

        <h2>Mulai Perjalanan Belajarmu</h2>

        <p>
            Kenali berbagai program kursus dan akses layanan
            VanaraEdu melalui akun pengguna.
        </p>

        <a href="login.php" class="guest-primary-btn">
            Masuk ke VanaraEdu
        </a>

    </section>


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

            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#kursus">Kursus</a>
            <a href="#keunggulan">Keunggulan</a>

        </div>

        <div class="guest-footer-info">

            <h3>Akses</h3>

            <a href="login.php">Login</a>

        </div>

        <div class="guest-footer-bottom">
            <p>
                © 2026 VanaraEdu. All Rights Reserved.
            </p>
        </div>

    </footer>

</body>

</html>