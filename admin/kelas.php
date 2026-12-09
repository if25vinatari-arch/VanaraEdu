
<?php
$kelas = [
    [
        "id" => "KLS001",
        "nama" => "Web Programming A",
        "kursus" => "Pemrograman Web",
        "tutor" => "Andi Saputra",
        "kapasitas" => 15,
        "jumlah_siswa" => 12,
        "status" => "Aktif"
    ],
    [
        "id" => "KLS002",
        "nama" => "Microsoft Office A",
        "kursus" => "Microsoft Office",
        "tutor" => "Dewi Lestari",
        "kapasitas" => 15,
        "jumlah_siswa" => 10,
        "status" => "Aktif"
    ],
    [
        "id" => "KLS003",
        "nama" => "English Beginner A",
        "kursus" => "Bahasa Inggris",
        "tutor" => "Siti Rahma",
        "kapasitas" => 12,
        "jumlah_siswa" => 12,
        "status" => "Aktif"
    ],
    [
        "id" => "KLS004",
        "nama" => "Japanese Beginner A",
        "kursus" => "Bahasa Jepang",
        "tutor" => "Rizky Pratama",
        "kapasitas" => 12,
        "jumlah_siswa" => 8,
        "status" => "Aktif"
    ],
    [
        "id" => "KLS005",
        "nama" => "Graphic Design A",
        "kursus" => "Desain Grafis",
        "tutor" => "Budi Santoso",
        "kapasitas" => 15,
        "jumlah_siswa" => 9,
        "status" => "Aktif"
    ],
    [
        "id" => "KLS006",
        "nama" => "UI/UX Design A",
        "kursus" => "UI/UX Design",
        "tutor" => "Budi Santoso",
        "kapasitas" => 10,
        "jumlah_siswa" => 0,
        "status" => "Nonaktif"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas | VanaraEdu</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=2">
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

            <a href="dashboard.php" class="menu-link">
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

            <a href="kelas.php" class="menu-link active">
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
                <h2>Data Kelas</h2>
                <p>Kelola kelas kursus VanaraEdu.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <h4>Administrator</h4>
                    <p>Administrator</p>
                </div>
            </div>
        </header>

        <!-- DATA KELAS -->
        <section class="activity-section">

            <div class="section-heading">
                <h3>Daftar Kelas</h3>
                <p>Informasi kelas, tutor, dan kapasitas siswa.</p>
            </div>

            <!-- TOOLBAR -->
            <div class="auth-toolbar">
                <input
                    type="text"
                    id="searchKelas"
                    placeholder="Cari nama kelas, kursus, atau tutor..."
                >

                <button class="btn-primary"
                    onclick="alert('Form tambah kelas akan dibuat pada tahap backend!')">
                    + Tambah Kelas
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table class="activity-table" id="kelasTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Kelas</th>
                            <th>Nama Kelas</th>
                            <th>Nama Kursus</th>
                            <th>Tutor</th>
                            <th>Kapasitas</th>
                            <th>Jumlah Siswa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($kelas as $data) : ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data["id"]; ?></td>
                            <td><?php echo $data["nama"]; ?></td>
                            <td><?php echo $data["kursus"]; ?></td>
                            <td><?php echo $data["tutor"]; ?></td>
                            <td><?php echo $data["kapasitas"]; ?> siswa</td>
                            <td><?php echo $data["jumlah_siswa"]; ?> siswa</td>

                            <td>
                                <span class="user-status <?php echo strtolower($data["status"]); ?>">
                                    <?php echo $data["status"]; ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn-edit"
                                    onclick="alert('Fitur edit kelas akan dibuat pada tahap backend!')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus kelas akan dibuat pada tahap backend!')">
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