
<?php
$kursus = [
    [
        "id" => "KRS001",
        "nama" => "Microsoft Office",
        "kategori" => "Komputer",
        "deskripsi" => "Belajar Word, Excel, dan PowerPoint",
        "harga" => "Rp500.000",
        "status" => "Aktif"
    ],
    [
        "id" => "KRS002",
        "nama" => "Pemrograman Web",
        "kategori" => "Komputer",
        "deskripsi" => "Belajar HTML, CSS, JavaScript, dan PHP",
        "harga" => "Rp750.000",
        "status" => "Aktif"
    ],
    [
        "id" => "KRS003",
        "nama" => "Bahasa Inggris",
        "kategori" => "Bahasa",
        "deskripsi" => "Belajar bahasa Inggris dasar hingga menengah",
        "harga" => "Rp600.000",
        "status" => "Aktif"
    ],
    [
        "id" => "KRS004",
        "nama" => "Bahasa Jepang",
        "kategori" => "Bahasa",
        "deskripsi" => "Belajar bahasa Jepang dasar",
        "harga" => "Rp650.000",
        "status" => "Aktif"
    ],
    [
        "id" => "KRS005",
        "nama" => "Desain Grafis",
        "kategori" => "Desain",
        "deskripsi" => "Belajar dasar desain grafis dan visual",
        "harga" => "Rp700.000",
        "status" => "Aktif"
    ],
    [
        "id" => "KRS006",
        "nama" => "UI/UX Design",
        "kategori" => "Desain",
        "deskripsi" => "Belajar merancang tampilan dan pengalaman pengguna",
        "harga" => "Rp800.000",
        "status" => "Nonaktif"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kursus | VanaraEdu</title>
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

            <a href="kursus.php" class="menu-link active">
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
                <h2>Data Kursus</h2>
                <p>Kelola katalog kursus VanaraEdu.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <h4>Administrator</h4>
                    <p>Administrator</p>
                </div>
            </div>
        </header>

        <!-- DATA KURSUS -->
        <section class="activity-section">

            <div class="section-heading">
                <h3>Daftar Kursus</h3>
                <p>Informasi kategori dan program kursus VanaraEdu.</p>
            </div>

            <!-- TOOLBAR -->
            <div class="auth-toolbar">
                <input
                    type="text"
                    id="searchKursus"
                    placeholder="Cari nama kursus atau kategori..."
                >

                <button class="btn-primary"
                    onclick="alert('Form tambah kursus akan dibuat pada tahap backend!')">
                    + Tambah Kursus
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table class="activity-table" id="kursusTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Kursus</th>
                            <th>Nama Kursus</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($kursus as $data) : ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data["id"]; ?></td>
                            <td><?php echo $data["nama"]; ?></td>
                            <td><?php echo $data["kategori"]; ?></td>
                            <td><?php echo $data["deskripsi"]; ?></td>
                            <td><?php echo $data["harga"]; ?></td>

                            <td>
                                <span class="user-status <?php echo strtolower($data["status"]); ?>">
                                    <?php echo $data["status"]; ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn-edit"
                                    onclick="alert('Fitur edit kursus akan dibuat pada tahap backend!')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus kursus akan dibuat pada tahap backend!')">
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