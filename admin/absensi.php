
<?php

$absensi = [
    [
        "id" => "ABS001",
        "siswa" => "Nabila Putri",
        "kursus" => "Pemrograman Web",
        "kelas" => "Web Programming A",
        "tutor" => "Andi Saputra",
        "tanggal" => "2026-12-01",
        "pertemuan" => 1,
        "status" => "Hadir"
    ],
    [
        "id" => "ABS002",
        "siswa" => "Fajar Ramadhan",
        "kursus" => "Microsoft Office",
        "kelas" => "Microsoft Office A",
        "tutor" => "Budi Santoso",
        "tanggal" => "2026-12-02",
        "pertemuan" => 1,
        "status" => "Izin"
    ],
    [
        "id" => "ABS003",
        "siswa" => "Citra Maharani",
        "kursus" => "Bahasa Inggris",
        "kelas" => "English Beginner A",
        "tutor" => "Siti Rahma",
        "tanggal" => "2026-12-03",
        "pertemuan" => 1,
        "status" => "Tidak Hadir"
    ],
    [
        "id" => "ABS004",
        "siswa" => "Aditya Prakoso",
        "kursus" => "Bahasa Jepang",
        "kelas" => "Japanese Beginner A",
        "tutor" => "Siti Rahma",
        "tanggal" => "2026-12-04",
        "pertemuan" => 2,
        "status" => "Hadir"
    ],
    [
        "id" => "ABS005",
        "siswa" => "Salsabila Putri",
        "kursus" => "Desain Grafis",
        "kelas" => "Graphic Design A",
        "tutor" => "Dewi Lestari",
        "tanggal" => "2026-12-05",
        "pertemuan" => 2,
        "status" => "Hadir"
    ],
    [
        "id" => "ABS006",
        "siswa" => "Nabila Putri",
        "kursus" => "UI/UX Design",
        "kelas" => "UI/UX Design A",
        "tutor" => "Rizky Pratama",
        "tanggal" => "2026-12-06",
        "pertemuan" => 1,
        "status" => "Izin"
    ]
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi | VanaraEdu</title>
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

            <a href="kelas.php" class="menu-link">
                <span>▤</span> Data Kelas
            </a>

            <a href="jadwal.php" class="menu-link">
                <span>◷</span> Jadwal Kursus
            </a>

            <a href="pendaftaran.php" class="menu-link">
                <span>▧</span> Pendaftaran
            </a>

            <a href="absensi.php" class="menu-link active">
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
                <h2>Data Absensi</h2>
                <p>Kelola data kehadiran siswa dalam kegiatan kursus.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>

        </header>


        <!-- DATA ABSENSI -->
        <section class="activity-section">

            <div class="section-heading">
                <div>
                    <h2>Daftar Absensi Siswa</h2>
                    <p>Informasi kehadiran siswa pada setiap pertemuan kursus.</p>
                </div>
            </div>


            <!-- RINGKASAN -->
            <div class="admin-summary-grid">

                <div class="admin-summary-card">
                    <p>Total Absensi</p>
                    <h3><?= count($absensi); ?></h3>
                </div>

                <div class="admin-summary-card">
                    <p>Hadir</p>
                    <h3>
                        <?= count(array_filter($absensi, function ($a) {
                            return $a["status"] == "Hadir";
                        })); ?>
                    </h3>
                </div>

                <div class="admin-summary-card">
                    <p>Izin</p>
                    <h3>
                        <?= count(array_filter($absensi, function ($a) {
                            return $a["status"] == "Izin";
                        })); ?>
                    </h3>
                </div>

                <div class="admin-summary-card">
                    <p>Tidak Hadir</p>
                    <h3>
                        <?= count(array_filter($absensi, function ($a) {
                            return $a["status"] == "Tidak Hadir";
                        })); ?>
                    </h3>
                </div>

            </div>


            <!-- TOOLBAR -->
            <div class="auth-toolbar">

                <input
                    type="text"
                    id="searchAbsensi"
                    placeholder="Cari siswa, kursus, kelas, atau status..."
                >

                <button
                    type="button"
                    class="btn-primary"
                    onclick="alert('Form tambah absensi akan dibuat pada tahap backend!')"
                >
                    + Tambah Absensi
                </button>

            </div>


            <!-- TABLE -->
            <div class="table-container">

                <table class="activity-table" id="absensiTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Absensi</th>
                            <th>Nama Siswa</th>
                            <th>Nama Kursus</th>
                            <th>Nama Kelas</th>
                            <th>Tutor</th>
                            <th>Tanggal</th>
                            <th>Pertemuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no = 1; ?>

                        <?php foreach ($absensi as $data) : ?>

                            <?php
                            if ($data["status"] == "Hadir") {
                                $statusClass = "aktif";
                            } elseif ($data["status"] == "Izin") {
                                $statusClass = "menunggu";
                            } else {
                                $statusClass = "nonaktif";
                            }
                            ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td><?= htmlspecialchars($data["id"]); ?></td>

                                <td><?= htmlspecialchars($data["siswa"]); ?></td>

                                <td><?= htmlspecialchars($data["kursus"]); ?></td>

                                <td><?= htmlspecialchars($data["kelas"]); ?></td>

                                <td><?= htmlspecialchars($data["tutor"]); ?></td>

                                <td>
                                    <?= date("d-m-Y", strtotime($data["tanggal"])); ?>
                                </td>

                                <td>
                                    Pertemuan <?= $data["pertemuan"]; ?>
                                </td>

                                <td>
                                    <span class="user-status <?= $statusClass; ?>">
                                        <?= htmlspecialchars($data["status"]); ?>
                                    </span>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="alert('Fitur edit absensi akan dibuat pada tahap backend!')"
                                    >
                                        Edit
                                    </button>

                                    <button
                                        type="button"
                                        class="btn-delete"
                                        onclick="alert('Fitur hapus absensi akan dibuat pada tahap backend!')"
                                    >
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


<!-- PENCARIAN TABEL -->
<script>
document.getElementById("searchAbsensi").addEventListener("keyup", function () {

    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll("#absensiTable tbody tr");

    rows.forEach(function (row) {
        let data = row.textContent.toLowerCase();
        row.style.display = data.includes(keyword) ? "" : "none";
    });

});
</script>

<script src="../assets/js/script.js"></script>

</body>
</html>