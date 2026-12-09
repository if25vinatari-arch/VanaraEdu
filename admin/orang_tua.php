
<?php
$orangTuas = [
    [
        "id" => "ORT001",
        "nama" => "Hendra Wijaya",
        "email" => "hendra@gmail.com",
        "siswa" => "Nabila Putri",
        "telepon" => "081234567801",
        "status" => "Aktif"
    ],
    [
        "id" => "ORT002",
        "nama" => "Rina Marlina",
        "email" => "rina@gmail.com",
        "siswa" => "Fajar Ramadhan",
        "telepon" => "081234567802",
        "status" => "Aktif"
    ],
    [
        "id" => "ORT003",
        "nama" => "Agus Setiawan",
        "email" => "agus@gmail.com",
        "siswa" => "Citra Maharani",
        "telepon" => "081234567803",
        "status" => "Aktif"
    ],
    [
        "id" => "ORT004",
        "nama" => "Dian Puspita",
        "email" => "dian@gmail.com",
        "siswa" => "Aditya Prakoso",
        "telepon" => "081234567804",
        "status" => "Nonaktif"
    ],
    [
        "id" => "ORT005",
        "nama" => "Bambang Susilo",
        "email" => "bambang@gmail.com",
        "siswa" => "Salsabila Putri",
        "telepon" => "081234567805",
        "status" => "Aktif"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Orang Tua | VanaraEdu</title>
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

            <a href="orang_tua.php" class="menu-link active">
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
                <h2>Data Orang Tua</h2>
                <p>Kelola informasi orang tua siswa VanaraEdu.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <h4>Administrator</h4>
                    <p>Administrator</p>
                </div>
            </div>
        </header>

        <!-- DATA ORANG TUA -->
        <section class="activity-section">

            <div class="section-heading">
                <h3>Daftar Orang Tua</h3>
                <p>Informasi orang tua atau wali siswa VanaraEdu.</p>
            </div>

            <!-- TOOLBAR -->
            <div class="auth-toolbar">
                <input
                    type="text"
                    id="searchOrangTua"
                    placeholder="Cari nama, email, atau nama siswa..."
                >

                <button class="btn-primary"
                    onclick="alert('Form tambah orang tua akan dibuat pada tahap backend!')">
                    + Tambah Orang Tua
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table class="activity-table" id="orangTuaTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Orang Tua</th>
                            <th>Nama Orang Tua</th>
                            <th>Email</th>
                            <th>Nama Siswa</th>
                            <th>No. Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($orangTuas as $orangTua) : ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $orangTua["id"]; ?></td>
                            <td><?php echo $orangTua["nama"]; ?></td>
                            <td><?php echo $orangTua["email"]; ?></td>
                            <td><?php echo $orangTua["siswa"]; ?></td>
                            <td><?php echo $orangTua["telepon"]; ?></td>

                            <td>
                                <span class="user-status <?php echo strtolower($orangTua["status"]); ?>">
                                    <?php echo $orangTua["status"]; ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn-edit"
                                    onclick="alert('Fitur edit orang tua akan dibuat pada tahap backend!')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus orang tua akan dibuat pada tahap backend!')">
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