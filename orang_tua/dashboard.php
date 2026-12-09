<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua | VanaraEdu</title>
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
                <a href="data_anak.php" class="menu-link">Data Anak</a>
                <a href="kursus_anak.php" class="menu-link">Kursus Anak</a>
                <a href="jadwal.php" class="menu-link">Jadwal Kursus</a>
                <a href="absensi.php" class="menu-link">Riwayat Absensi</a>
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
                    <h2>Dashboard Orang Tua</h2>
                    <p>Selamat datang di portal orang tua VanaraEdu.</p>
                </div>

                <div class="auth-profile">
                    <div class="avatar">O</div>
                    <span>Orang Tua</span>
                </div>
            </header>

            <section class="welcome-section">
                <h2>Halo, Ibu Rina Amelia!</h2>
                <p>
                    Selamat datang di VanaraEdu.
                    Pantau perkembangan belajar anak,
                    jadwal kursus, dan informasi pembayaran
                    dengan mudah melalui halaman ini.
                </p>
            </section>

            <section class="statistic-section">
                <div class="statistic-grid">

                    <div class="statistic-card">
                        <div class="statistic-icon">01</div>
                        <p>Total Anak</p>
                        <h2>1</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">02</div>
                        <p>Kursus Diikuti</p>
                        <h2>3</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">03</div>
                        <p>Total Kehadiran</p>
                        <h2>10</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">04</div>
                        <p>Pembayaran</p>
                        <h2>2</h2>
                    </div>

                </div>
            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Informasi Anak</h3>
                    <a href="data_anak.php">Lihat Detail</a>
                </div>

                <div class="course-list">

                    <div class="course-item">
                        <div>
                            <h4>Andi Pratama</h4>
                            <p>Siswa VanaraEdu</p>
                        </div>
                        <span class="status active-status">Aktif</span>
                    </div>

                </div>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Kursus Anak</h3>
                    <a href="kursus_anak.php">Lihat Semua</a>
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
                    <h3>Jadwal Kursus Anak</h3>
                    <a href="jadwal.php">Lihat Semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kursus</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Tutor</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Microsoft Office</td>
                            <td>Senin</td>
                            <td>09.00 - 10.30</td>
                            <td>Ibu Siti</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bahasa Inggris</td>
                            <td>Rabu</td>
                            <td>13.00 - 14.30</td>
                            <td>Bapak Andi</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Desain Grafis</td>
                            <td>Jumat</td>
                            <td>10.00 - 11.30</td>
                            <td>Ibu Maya</td>
                        </tr>
                    </tbody>
                </table>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Informasi Kehadiran Anak</h3>
                    <a href="absensi.php">Lihat Semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kursus</th>
                            <th>Total Pertemuan</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Microsoft Office</td>
                            <td>5</td>
                            <td>5</td>
                            <td>0</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bahasa Inggris</td>
                            <td>4</td>
                            <td>3</td>
                            <td>1</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Desain Grafis</td>
                            <td>3</td>
                            <td>2</td>
                            <td>1</td>
                        </tr>
                    </tbody>
                </table>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Informasi Pembayaran</h3>
                    <a href="pembayaran.php">Lihat Semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kursus</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Microsoft Office</td>
                            <td>Rp300.000</td>
                            <td><span class="status active-status">Lunas</span></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bahasa Inggris</td>
                            <td>Rp250.000</td>
                            <td><span class="status pending-status">Menunggu</span></td>
                        </tr>
                    </tbody>
                </table>

            </section>

        </main>
    </div>

</body>
</html>