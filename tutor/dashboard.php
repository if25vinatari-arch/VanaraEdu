<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tutor | VanaraEdu</title>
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
                <a href="jadwal.php" class="menu-link">Jadwal Mengajar</a>
                <a href="absensi.php" class="menu-link">Absensi Siswa</a>
                <a href="profil.php" class="menu-link">Profil Saya</a>
            </div>

            <div class="sidebar-footer">
                <p>VanaraEdu © 2026</p>
            </div>
        </aside>

        <main class="auth-main">

            <header class="auth-topbar">
                <div>
                    <h2>Dashboard Tutor</h2>
                    <p>Selamat datang di portal pengajar VanaraEdu.</p>
                </div>

                <div class="auth-profile">
                    <div class="avatar">T</div>
                    <span>Tutor</span>
                </div>
            </header>

            <section class="welcome-section">
                <h2>Halo, Ibu Siti Rahma!</h2>
                <p>
                    Selamat datang di VanaraEdu.
                    Mari bantu siswa mengembangkan pengetahuan
                    dan keterampilan mereka.
                </p>
            </section>

            <section class="statistic-section">
                <div class="statistic-grid">

                    <div class="statistic-card">
                        <div class="statistic-icon">01</div>
                        <p>Total Kursus</p>
                        <h2>3</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">02</div>
                        <p>Total Kelas</p>
                        <h2>4</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">03</div>
                        <p>Total Siswa</p>
                        <h2>15</h2>
                    </div>

                    <div class="statistic-card">
                        <div class="statistic-icon">04</div>
                        <p>Jadwal Mengajar</p>
                        <h2>8</h2>
                    </div>
                </div>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Kursus yang Diampu</h3>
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
                    <h3>Jadwal Mengajar</h3>
                    <a href="jadwal.php">Lihat Semua</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kursus</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Microsoft Office</td>
                            <td>Senin</td>
                            <td>09.00 - 10.30</td>
                            <td>Kelas A</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bahasa Inggris</td>
                            <td>Rabu</td>
                            <td>13.00 - 14.30</td>
                            <td>Kelas B</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Desain Grafis</td>
                            <td>Jumat</td>
                            <td>10.00 - 11.30</td>
                            <td>Kelas A</td>
                        </tr>
                    </tbody>
                </table>

            </section>

            <section class="content-card">

                <div class="section-header">
                    <h3>Informasi Siswa</h3>
                    <a href="kelas.php">Lihat Kelas</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kursus</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Andi Pratama</td>
                            <td>Microsoft Office</td>
                            <td><span class="status active-status">Aktif</span></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Budi Santoso</td>
                            <td>Bahasa Inggris</td>
                            <td><span class="status active-status">Aktif</span></td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Citra Amelia</td>
                            <td>Desain Grafis</td>
                            <td><span class="status active-status">Aktif</span></td>
                        </tr>
                    </tbody>
                </table>

            </section>

        </main>
    </div>

</body>

</html>