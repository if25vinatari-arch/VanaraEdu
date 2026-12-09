<?php
$namaAdmin = "administrator";

$statistik = [
    [
        "judul" => "Total Siswa",
        "jumlah" => "125",
        "keterangan" => "Siswa terdaftar",
        "ikon" => "♙"
    ],
    [
        "judul" => "Total Tutor",
        "jumlah" => "18",
        "keterangan" => "Tutor aktif",
        "ikon" => "♧"
    ],
    [
        "judul" => "Total Kursus",
        "jumlah" => "12",
        "keterangan" => "Kursus tersedia",
        "ikon" => "▣"
    ],
    [
        "judul" => "Pendaftaran",
        "jumlah" => "35",
        "keterangan" => "Total pendaftaran",
        "ikon" => "▤"
    ]
];

$aktivitas = [
    ["nama" => "Andi Saputra", "aktivitas" => "Pendaftaran kursus", "tanggal" => "21 Nov 2026", "status" => "Menunggu"],
    ["nama" => "Siti Rahma", "aktivitas" => "Pembayaran kursus", "tanggal" => "21 Nov 2026", "status" => "Berhasil"],
    ["nama" => "Budi Santoso", "aktivitas" => "Pendaftaran kursus", "tanggal" => "20 Nov 2026", "status" => "Berhasil"],
    ["nama" => "Dina Amelia", "aktivitas" => "Pembayaran kursus", "tanggal" => "20 Nov 2026", "status" => "Menunggu"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | VanaraEdu</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=2">
    <script src="../assets/js/script.js"></script>
</head>
<body class="auth-body">

<div class="auth-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Vanara<span>Edu</span></h2>
            <p>Learning Management</p>
        </div>

        <div class="sidebar-menu">
            <p class="menu-title">MENU UTAMA</p>

            <a href="dashboard.php" class="menu-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="user.php" class="menu-link">
                <span>♙</span> Data User
            </a>

            <a href="admin.php" class="menu-link">
                <span>♧</span> Data Admin
            </a>

            <a href="tutor.php" class="menu-link">
                <span>♧</span> Data Tutor
            </a>

            <a href="siswa.php" class="menu-link">
                <span>♙</span> Data Siswa
            </a>

            <a href="orang_tua.php" class="menu-link">
                <span>♙</span> Data Orang Tua
            </a>

            <p class="menu-title">MANAJEMEN KURSUS</p>

            <a href="kursus.php" class="menu-link">
                <span>▣</span> Data Kursus
            </a>

            <a href="kelas.php" class="menu-link">
                <span>▤</span> Data Kelas
            </a>

            <a href="jadwal.php" class="menu-link">
                <span>◷</span> Jadwal Kursus
            </a>

            <a href="pendaftaran.php" class="menu-link">
                <span>▧</span> Pendaftaran
            </a>

            <a href="absensi.php" class="menu-link">
                <span>✓</span> Absensi
            </a>

            <a href="pembayaran.php" class="menu-link">
                <span>Rp</span> Pembayaran
            </a>

            <p class="menu-title">LAINNYA</p>

            <a href="../logout.php" class="menu-link logout-link">
                <span>⇥</span> Keluar
            </a>
        </div>

        <div class="sidebar-footer">
            <p>VanaraEdu © 2026</p>
        </div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="auth-main">

        <!-- TOPBAR -->
        <header class="auth-topbar">
            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang di halaman administrator.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <h4><?php echo $namaAdmin; ?></h4>
                    <p>Administrator</p>
                </div>
            </div>
        </header>


        <!-- WELCOME -->
        <section class="welcome-section">
            <div>
                <h2>Halo, <?php echo $namaAdmin; ?>!</h2>
                <p>
                    Selamat datang kembali di sistem pengelolaan
                    kursus VanaraEdu.
                </p>
            </div>
            <div class="welcome-icon">✦</div>
        </section>


        <!-- STATISTIK -->
        <section class="statistic-section">
            <div class="section-heading">
                <h3>Ringkasan Data</h3>
                <p>Informasi umum pengelolaan kursus.</p>
            </div>

            <div class="statistic-grid">

                <?php foreach ($statistik as $data) : ?>
                    <div class="statistic-card">
                        <div class="statistic-icon">
                            <?php echo $data["ikon"]; ?>
                        </div>

                        <div>
                            <p><?php echo $data["judul"]; ?></p>
                            <h2><?php echo $data["jumlah"]; ?></h2>
                            <small><?php echo $data["keterangan"]; ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </section>


        <!-- AKTIVITAS -->
        <section class="activity-section">

            <div class="section-heading">
                <h3>Aktivitas Terbaru</h3>
                <p>Daftar aktivitas pendaftaran dan pembayaran.</p>
            </div>

            <div class="table-container">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Aktivitas</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($aktivitas as $item) : ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $item["nama"]; ?></td>
                                <td><?php echo $item["aktivitas"]; ?></td>
                                <td><?php echo $item["tanggal"]; ?></td>
                                <td>
                                    <span class="status-badge
                                        <?php echo strtolower($item["status"]); ?>">
                                        <?php echo $item["status"]; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="auth-footer">
            <p>© 2026 VanaraEdu. Sistem Informasi Pengelolaan Kursus.</p>
        </footer>

    </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>