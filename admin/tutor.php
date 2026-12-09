
<?php
$tutors = [
    [
        "id" => "TTR001",
        "nama" => "Andi Saputra",
        "email" => "andi@vanaraedu.com",
        "bidang" => "Komputer",
        "telepon" => "081234567890",
        "status" => "Aktif"
    ],
    [
        "id" => "TTR002",
        "nama" => "Siti Rahma",
        "email" => "siti@vanaraedu.com",
        "bidang" => "Bahasa",
        "telepon" => "081298765432",
        "status" => "Aktif"
    ],
    [
        "id" => "TTR003",
        "nama" => "Budi Santoso",
        "email" => "budi@vanaraedu.com",
        "bidang" => "Desain",
        "telepon" => "085712345678",
        "status" => "Aktif"
    ],
    [
        "id" => "TTR004",
        "nama" => "Dewi Lestari",
        "email" => "dewi@vanaraedu.com",
        "bidang" => "Komputer",
        "telepon" => "082112223333",
        "status" => "Nonaktif"
    ],
    [
        "id" => "TTR005",
        "nama" => "Rizky Pratama",
        "email" => "rizky@vanaraedu.com",
        "bidang" => "Bahasa",
        "telepon" => "087812345678",
        "status" => "Aktif"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tutor | VanaraEdu</title>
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

            <a href="tutor.php" class="menu-link active">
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
                <h2>Data Tutor</h2>
                <p>Kelola informasi tutor VanaraEdu.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <h4>Administrator</h4>
                    <p>Administrator</p>
                </div>
            </div>
        </header>

        <!-- DATA TUTOR -->
        <section class="activity-section">

            <div class="section-heading">
                <h3>Daftar Tutor</h3>
                <p>Informasi tutor yang mengajar di VanaraEdu.</p>
            </div>

            <!-- TOOLBAR -->
            <div class="auth-toolbar">
                <input
                    type="text"
                    id="searchTutor"
                    placeholder="Cari nama, email, atau bidang tutor..."
                >

                <button class="btn-primary"
                    onclick="alert('Form tambah tutor akan dibuat pada tahap backend!')">
                    + Tambah Tutor
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table class="activity-table" id="tutorTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Tutor</th>
                            <th>Nama Tutor</th>
                            <th>Email</th>
                            <th>Bidang Kursus</th>
                            <th>No. Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($tutors as $tutor) : ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $tutor["id"]; ?></td>
                            <td><?php echo $tutor["nama"]; ?></td>
                            <td><?php echo $tutor["email"]; ?></td>
                            <td><?php echo $tutor["bidang"]; ?></td>
                            <td><?php echo $tutor["telepon"]; ?></td>

                            <td>
                                <span class="user-status <?php echo strtolower($tutor["status"]); ?>">
                                    <?php echo $tutor["status"]; ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn-edit"
                                    onclick="alert('Fitur edit tutor akan dibuat pada tahap backend!')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus tutor akan dibuat pada tahap backend!')">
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