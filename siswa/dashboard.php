
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | VanaraEdu</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=2">
    <script src="../assets/js/script.js"></script>
</head>

<body class="auth-body">

    <div class="auth-container">

        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>Vanara<span>Edu</span></h2>
                <p>Learning Management</p>
            </div>

            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-link">Dashboard</a>
                <a href="kursus.php" class="menu-link">Kursus Saya</a>
                <a href="kelas.php" class="menu-link">Kelas Saya</a>
                <a href="jadwal.php" class="menu-link">Jadwal Kursus</a>
                <a href="absensi.php" class="menu-link">Riwayat Absensi</a>
                <a href="pendaftaran.php" class="menu-link">Pendaftaran</a>
                <a href="pembayaran.php" class="menu-link">Pembayaran</a>
                <a href="profil.php" class="menu-link">Profil Saya</a>
            </div>

            <div class="sidebar-footer">
                <p>VanaraEdu © 2026</p>
            </div>
        </aside>

        <main class="auth-main">

            <header class="auth-topbar">
                <div>
                    <h2>Dashboard Siswa</h2>
                    <p>Selamat datang di portal belajar VanaraEdu.</p>
                </div>

                <div class="auth-profile">
                    <div class="avatar">S</div>
                    <span>Siswa</span>
                </div>
            </header>

            <section class="welcome-section">
                <h2>Halo, Andi Pratama!</h2>
                <p>
                    Selamat datang di VanaraEdu.
                    Terus semangat belajar dan kembangkan
                    kemampuanmu bersama kami.
                </p>
            </section>

            <section class="statistic-section">
                <div class="statistic-grid">

                    <div class="statistic-card">
                        <div class="statistic-icon">01</div>
                        <p>Kursus Diikuti</p>
                        <h2>3</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">02</div>
                        <p>Total Pertemuan</p>
                        <h2>12</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">03</div>
                        <p>Total Kehadiran</p>
                        <h2>10</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">04</div>
                        <p>Pendaftaran</p>
                        <h2>3</h2>
                    </div>

                </div>
            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Kursus Saya</h3>
                    <a href="kursus.php">Lihat Semua</a>
                </div>

                <div class="course-list">

                    <div class="course-item">
                        <div>
                            <h4>Microsoft Office</h4>
                            <p>Kursus Komputer</p>
                        </div>
                        <span class="status active-status">Aktif</span>
                    </div>

                    <div class="course-item">
                        <div>
                            <h4>Bahasa Inggris</h4>
                            <p>Kursus Bahasa</p>
                        </div>
                        <span class="status active-status">Aktif</span>
                    </div>

                    <div class="course-item">
                        <div>
                            <h4>Desain Grafis</h4>
                            <p>Kursus Desain</p>
                        </div>
                        <span class="status active-status">Aktif</span>
                    </div>

                </div>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Jadwal Kursus</h3>
                    <a href="jadwal.php">Lihat Semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kursus</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Microsoft Office</td>
                            <td>Senin</td>
                            <td>09.00 - 10.30</td>
                            <td><span class="status active-status">Aktif</span></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bahasa Inggris</td>
                            <td>Rabu</td>
                            <td>13.00 - 14.30</td>
                            <td><span class="status active-status">Aktif</span></td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Desain Grafis</td>
                            <td>Jumat</td>
                            <td>10.00 - 11.30</td>
                            <td><span class="status active-status">Aktif</span></td>
                        </tr>
                    </tbody>
                </table>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Riwayat Absensi</h3>
                    <a href="absensi.php">Lihat Semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kursus</th>
                            <th>Tanggal</th>
                            <th>Status Kehadiran</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Microsoft Office</td>
                            <td>01 Desember 2026</td>
                            <td><span class="status active-status">Hadir</span></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bahasa Inggris</td>
                            <td>03 Desember 2026</td>
                            <td><span class="status active-status">Hadir</span></td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Desain Grafis</td>
                            <td>05 Desember 2026</td>
                            <td><span class="status pending-status">Izin</span></td>
                        </tr>
                    </tbody>
                </table>

            </section>

        </main>
    </div>

</body>
</html>
