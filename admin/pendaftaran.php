<?php
$pendaftaran = [
    [
        "id" => "REG001",
        "siswa" => "Nabila Putri",
        "kursus" => "Pemrograman Web",
        "kelas" => "Web Programming A",
        "tanggal" => "2026-11-20",
        "status" => "Diterima"
    ],
    [
        "id" => "REG002",
        "siswa" => "Fajar Ramadhan",
        "kursus" => "Microsoft Office",
        "kelas" => "Microsoft Office A",
        "tanggal" => "2026-11-21",
        "status" => "Menunggu"
    ],
    [
        "id" => "REG003",
        "siswa" => "Citra Maharani",
        "kursus" => "Bahasa Inggris",
        "kelas" => "English Beginner A",
        "tanggal" => "2026-11-21",
        "status" => "Diterima"
    ],
    [
        "id" => "REG004",
        "siswa" => "Aditya Prakoso",
        "kursus" => "Bahasa Jepang",
        "kelas" => "Japanese Beginner A",
        "tanggal" => "2026-11-22",
        "status" => "Menunggu"
    ],
    [
        "id" => "REG005",
        "siswa" => "Salsabila Putri",
        "kursus" => "Desain Grafis",
        "kelas" => "Graphic Design A",
        "tanggal" => "2026-11-23",
        "status" => "Ditolak"
    ],
    [
        "id" => "REG006",
        "siswa" => "Nabila Putri",
        "kursus" => "UI/UX Design",
        "kelas" => "UI/UX Design A",
        "tanggal" => "2026-11-24",
        "status" => "Menunggu"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - VanaraEdu</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=2">
</head>

<body class="auth-body">

<div class="auth-container">

    <!-- SIDEBAR -->
    <aside class="auth-sidebar">

        <div class="sidebar-brand">
            <h2>Vanara<span>Edu</span></h2>
            <p>Learning Management</p>
        </div>

        <nav class="sidebar-menu">

            <p class="menu-title">MENU UTAMA</p>

            <a href="dashboard.php" class="menu-link">
                Dashboard
            </a>

            <a href="user.php" class="menu-link">
                Data User
            </a>

            <p class="menu-title">MANAJEMEN KURSUS</p>

            <a href="admin.php" class="menu-link">
                Data Admin
            </a>

            <a href="tutor.php" class="menu-link">
                Data Tutor
            </a>

            <a href="siswa.php" class="menu-link">
                Data Siswa
            </a>

            <a href="orang_tua.php" class="menu-link">
                Data Orang Tua
            </a>

            <a href="kursus.php" class="menu-link">
                Data Kursus
            </a>

            <a href="kelas.php" class="menu-link">
                Data Kelas
            </a>

            <a href="jadwal.php" class="menu-link">
                Jadwal Kursus
            </a>

            <a href="pendaftaran.php" class="menu-link active">
                Pendaftaran
            </a>

            <a href="absensi.php" class="menu-link">
                Data Absensi
            </a>

            <a href="pembayaran.php" class="menu-link">
                Data Pembayaran
            </a>

            <p class="menu-title">LAINNYA</p>

            <a href="../logout.php" class="menu-link logout-link">
                Logout
            </a>

        </nav>

        <div class="sidebar-footer">
            <p>VanaraEdu © 2026</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="auth-main">

        <!-- TOPBAR -->
        <header class="auth-topbar">

            <div>
                <h1>Pendaftaran Kursus</h1>
                <p>Kelola data pendaftaran siswa pada program kursus.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>

        </header>


        <!-- DATA PENDAFTARAN -->
        <section class="activity-section">

            <div class="section-heading">
                <div>
                    <h2>Data Pendaftaran</h2>
                    <p>Daftar siswa yang mendaftar program kursus VanaraEdu.</p>
                </div>
            </div>


            <!-- TOOLBAR -->
            <div class="auth-toolbar">

                <input
                    type="text"
                    id="searchPendaftaran"
                    placeholder="Cari siswa, kursus, kelas, status..."
                >

                <button type="button" class="btn-primary">
                    + Tambah Pendaftaran
                </button>

            </div>


            <!-- TABLE -->
            <div class="table-container">

                <table class="activity-table" id="pendaftaranTable">

                    <thead>
                        <tr>
                            <th>ID Pendaftaran</th>
                            <th>Nama Siswa</th>
                            <th>Nama Kursus</th>
                            <th>Nama Kelas</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pendaftaran as $p): ?>

                        <?php
                        $statusClass = $p["status"] == "Diterima"
                            ? "aktif"
                            : "nonaktif";
                        ?>

                        <tr>

                            <td><?= $p["id"]; ?></td>

                            <td><?= $p["siswa"]; ?></td>

                            <td><?= $p["kursus"]; ?></td>

                            <td><?= $p["kelas"]; ?></td>

                            <td><?= date("d-m-Y", strtotime($p["tanggal"])); ?></td>

                            <td>
                                <span class="user-status <?= $statusClass; ?>">
                                    <?= $p["status"]; ?>
                                </span>
                            </td>

                            <td>
                                <button type="button" class="btn-edit">
                                    Edit
                                </button>

                                <button type="button" class="btn-delete">
                                    Hapus
                                </button>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="auth-footer">
            <p>© 2026 VanaraEdu. Sistem Informasi Pengelolaan Kursus.</p>
        </footer>

    </main>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>