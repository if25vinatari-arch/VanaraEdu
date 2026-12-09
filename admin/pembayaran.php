
<?php

$pembayaran = [
    [
        "id" => "BYR001",
        "siswa" => "Nabila Putri",
        "kursus" => "Pemrograman Web",
        "kelas" => "Web Programming A",
        "tanggal" => "2026-12-01",
        "jumlah" => 350000,
        "metode" => "Transfer Bank",
        "status" => "Lunas"
    ],
    [
        "id" => "BYR002",
        "siswa" => "Fajar Ramadhan",
        "kursus" => "Microsoft Office",
        "kelas" => "Microsoft Office A",
        "tanggal" => "2026-12-03",
        "jumlah" => 250000,
        "metode" => "Transfer Bank",
        "status" => "Menunggu"
    ],
    [
        "id" => "BYR003",
        "siswa" => "Citra Maharani",
        "kursus" => "Bahasa Inggris",
        "kelas" => "English Beginner A",
        "tanggal" => "2026-12-04",
        "jumlah" => 300000,
        "metode" => "Tunai",
        "status" => "Lunas"
    ],
    [
        "id" => "BYR004",
        "siswa" => "Aditya Prakoso",
        "kursus" => "Bahasa Jepang",
        "kelas" => "Japanese Beginner A",
        "tanggal" => "2026-12-05",
        "jumlah" => 300000,
        "metode" => "Transfer Bank",
        "status" => "Belum Lunas"
    ],
    [
        "id" => "BYR005",
        "siswa" => "Salsabila Putri",
        "kursus" => "Desain Grafis",
        "kelas" => "Graphic Design A",
        "tanggal" => "2026-12-06",
        "jumlah" => 400000,
        "metode" => "Tunai",
        "status" => "Lunas"
    ]
];

// Menghitung ringkasan pembayaran
$totalPembayaran = count($pembayaran);

$totalLunas = count(array_filter($pembayaran, function ($p) {
    return $p["status"] == "Lunas";
}));

$totalMenunggu = count(array_filter($pembayaran, function ($p) {
    return $p["status"] == "Menunggu";
}));

$totalBelumLunas = count(array_filter($pembayaran, function ($p) {
    return $p["status"] == "Belum Lunas";
}));

$totalNominal = array_sum(array_column($pembayaran, "jumlah"));

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran | VanaraEdu</title>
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

            <a href="absensi.php" class="menu-link">
                <span>✓</span> Absensi
            </a>

            <a href="pembayaran.php" class="menu-link active">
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
                <h2>Data Pembayaran</h2>
                <p>Kelola transaksi pembayaran kursus siswa.</p>
            </div>

            <div class="auth-profile">
                <div class="profile-avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>

        </header>


        <!-- DATA PEMBAYARAN -->
        <section class="activity-section">

            <div class="section-heading">
                <div>
                    <h2>Daftar Pembayaran Siswa</h2>
                    <p>Informasi transaksi pembayaran program kursus VanaraEdu.</p>
                </div>
            </div>


            <!-- RINGKASAN -->
            <div class="admin-summary-grid">

                <div class="admin-summary-card">
                    <p>Total Transaksi</p>
                    <h3><?= $totalPembayaran; ?></h3>
                </div>

                <div class="admin-summary-card">
                    <p>Pembayaran Lunas</p>
                    <h3><?= $totalLunas; ?></h3>
                </div>

                <div class="admin-summary-card">
                    <p>Menunggu Pembayaran</p>
                    <h3><?= $totalMenunggu; ?></h3>
                </div>

                <div class="admin-summary-card">
                    <p>Belum Lunas</p>
                    <h3><?= $totalBelumLunas; ?></h3>
                </div>

            </div>


            <!-- TOTAL NOMINAL -->
            <div class="admin-total-payment">
                <p>Total Nominal Transaksi</p>
                <h2>
                    Rp <?= number_format($totalNominal, 0, ',', '.'); ?>
                </h2>
            </div>


            <!-- TOOLBAR -->
            <div class="auth-toolbar">

                <input
                    type="text"
                    id="searchPembayaran"
                    placeholder="Cari siswa, kursus, metode, atau status..."
                >

                <button
                    type="button"
                    class="btn-primary"
                    onclick="alert('Form tambah pembayaran akan dibuat pada tahap backend!')"
                >
                    + Tambah Pembayaran
                </button>

            </div>


            <!-- TABLE -->
            <div class="table-container">

                <table class="activity-table" id="pembayaranTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Pembayaran</th>
                            <th>Nama Siswa</th>
                            <th>Nama Kursus</th>
                            <th>Nama Kelas</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no = 1; ?>

                        <?php foreach ($pembayaran as $data) : ?>

                            <?php
                            if ($data["status"] == "Lunas") {
                                $statusClass = "aktif";
                            } elseif ($data["status"] == "Menunggu") {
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

                                <td>
                                    <?= date("d-m-Y", strtotime($data["tanggal"])); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($data["jumlah"], 0, ',', '.'); ?>
                                </td>

                                <td><?= htmlspecialchars($data["metode"]); ?></td>

                                <td>
                                    <span class="user-status <?= $statusClass; ?>">
                                        <?= htmlspecialchars($data["status"]); ?>
                                    </span>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="alert('Fitur edit pembayaran akan dibuat pada tahap backend!')"
                                    >
                                        Edit
                                    </button>

                                    <button
                                        type="button"
                                        class="btn-delete"
                                        onclick="alert('Fitur hapus pembayaran akan dibuat pada tahap backend!')"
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
document.getElementById("searchPembayaran").addEventListener("keyup", function () {

    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll("#pembayaranTable tbody tr");

    rows.forEach(function (row) {
        let data = row.textContent.toLowerCase();
        row.style.display = data.includes(keyword) ? "" : "none";
    });

});
</script>

<script src="../assets/js/script.js"></script>

</body>
</html>