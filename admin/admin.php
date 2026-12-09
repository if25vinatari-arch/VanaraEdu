
<?php
$admins = [
    [
        "id" => "ADM001",
        "nama" => "Aulia Putri",
        "email" => "aulia@vanaraedu.com",
        "username" => "auliaadmin",
        "status" => "Aktif"
    ],
    [
        "id" => "ADM002",
        "nama" => "Rizky Ramadhan",
        "email" => "rizky@vanaraedu.com",
        "username" => "rizkyadmin",
        "status" => "Aktif"
    ],
    [
        "id" => "ADM003",
        "nama" => "Nadia Safitri",
        "email" => "nadia@vanaraedu.com",
        "username" => "nadiaadmin",
        "status" => "Nonaktif"
    ],
    [
        "id" => "ADM004",
        "nama" => "Dimas Pratama",
        "email" => "dimas@vanaraedu.com",
        "username" => "dimasadmin",
        "status" => "Aktif"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Admin | VanaraEdu</title>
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

            <a href="admin.php" class="menu-link active">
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
                <h2>Data Admin</h2>
                <p>Kelola informasi administrator VanaraEdu.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <h4>Administrator</h4>
                    <p>Administrator</p>
                </div>
            </div>
        </header>

        <!-- DATA ADMIN -->
        <section class="activity-section">

            <div class="section-heading">
                <h3>Daftar Administrator</h3>
                <p>Informasi administrator yang mengelola sistem.</p>
            </div>

            <div class="auth-toolbar">
                <input
                    type="text"
                    id="searchAdmin"
                    placeholder="Cari nama, email, atau username..."
                >

                <button class="btn-primary"
                    onclick="alert('Form tambah admin akan dibuat pada tahap backend!')">
                    + Tambah Admin
                </button>
            </div>

            <div class="table-container">
                <table class="activity-table" id="adminTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Admin</th>
                            <th>Nama Admin</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($admins as $admin) : ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $admin["id"]; ?></td>
                            <td><?php echo $admin["nama"]; ?></td>
                            <td><?php echo $admin["email"]; ?></td>
                            <td><?php echo $admin["username"]; ?></td>

                            <td>
                                <span class="user-status <?php echo strtolower($admin["status"]); ?>">
                                    <?php echo $admin["status"]; ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn-edit"
                                    onclick="alert('Fitur edit admin akan dibuat pada tahap backend!')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus admin akan dibuat pada tahap backend!')">
                                    Hapus
                                </button>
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