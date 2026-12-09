<?php
$jadwal = [
    [
        "id" => "JDW001",
        "kelas" => "Web Programming A",
        "tutor" => "Andi Saputra",
        "hari" => "Senin",
        "mulai" => "09:00",
        "selesai" => "11:00",
        "lokasi" => "Lab Komputer 1",
        "status" => "Aktif"
    ],
    [
        "id" => "JDW002",
        "kelas" => "Microsoft Office A",
        "tutor" => "Budi Santoso",
        "hari" => "Selasa",
        "mulai" => "13:00",
        "selesai" => "15:00",
        "lokasi" => "Lab Komputer 2",
        "status" => "Aktif"
    ],
    [
        "id" => "JDW003",
        "kelas" => "English Beginner A",
        "tutor" => "Siti Rahma",
        "hari" => "Rabu",
        "mulai" => "10:00",
        "selesai" => "12:00",
        "lokasi" => "Ruang Bahasa 1",
        "status" => "Aktif"
    ],
    [
        "id" => "JDW004",
        "kelas" => "Japanese Beginner A",
        "tutor" => "Siti Rahma",
        "hari" => "Kamis",
        "mulai" => "15:00",
        "selesai" => "17:00",
        "lokasi" => "Ruang Bahasa 2",
        "status" => "Aktif"
    ],
    [
        "id" => "JDW005",
        "kelas" => "Graphic Design A",
        "tutor" => "Dewi Lestari",
        "hari" => "Jumat",
        "mulai" => "09:00",
        "selesai" => "11:00",
        "lokasi" => "Lab Desain",
        "status" => "Aktif"
    ],
    [
        "id" => "JDW006",
        "kelas" => "UI/UX Design A",
        "tutor" => "Rizky Pratama",
        "hari" => "Sabtu",
        "mulai" => "13:00",
        "selesai" => "16:00",
        "lokasi" => "Lab Desain",
        "status" => "Nonaktif"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kursus - VanaraEdu</title>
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

            <a href="jadwal.php" class="menu-link active">
                Jadwal Kursus
            </a>

            <a href="pendaftaran.php" class="menu-link">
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
                <h1>Jadwal Kursus</h1>
                <p>Kelola jadwal kegiatan belajar setiap kelas kursus.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>
        </header>


        <!-- DATA JADWAL -->
        <section class="activity-section">

            <div class="section-heading">
                <div>
                    <h2>Data Jadwal Kursus</h2>
                    <p>Daftar jadwal belajar seluruh kelas VanaraEdu.</p>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="auth-toolbar">

                <input
                    type="text"
                    id="searchJadwal"
                    placeholder="Cari jadwal, kelas, tutor, hari..."
                >

                <button type="button" class="btn-primary">
                    + Tambah Jadwal
                </button>

            </div>


            <!-- TABLE -->
            <div class="table-container">

                <table class="activity-table" id="jadwalTable">

                    <thead>
                        <tr>
                            <th>ID Jadwal</th>
                            <th>Nama Kelas</th>
                            <th>Tutor</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($jadwal as $j): ?>

                        <tr>
                            <td><?= $j["id"]; ?></td>

                            <td><?= $j["kelas"]; ?></td>

                            <td><?= $j["tutor"]; ?></td>

                            <td><?= $j["hari"]; ?></td>

                            <td>
                                <?= $j["mulai"]; ?>
                                -
                                <?= $j["selesai"]; ?>
                            </td>

                            <td><?= $j["lokasi"]; ?></td>

                            <td>
                                <span class="user-status <?= strtolower($j["status"]) == "aktif" ? "aktif" : "nonaktif"; ?>">
                                    <?= $j["status"]; ?>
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