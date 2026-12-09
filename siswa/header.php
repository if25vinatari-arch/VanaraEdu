
<?php
if (!isset($pageTitle)) {
    $pageTitle = "Portal Siswa";
}

if (!isset($pageDescription)) {
    $pageDescription = "Portal belajar VanaraEdu";
}

if (!isset($activePage)) {
    $activePage = "";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | VanaraEdu</title>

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

            <a href="dashboard.php"
               class="menu-link <?= $activePage == 'dashboard' ? 'active' : '' ?>">
                Dashboard
            </a>

            <a href="kursus.php"
               class="menu-link <?= $activePage == 'kursus' ? 'active' : '' ?>">
                Kursus Saya
            </a>

            <a href="kelas.php"
               class="menu-link <?= $activePage == 'kelas' ? 'active' : '' ?>">
                Kelas Saya
            </a>

            <a href="jadwal.php"
               class="menu-link <?= $activePage == 'jadwal' ? 'active' : '' ?>">
                Jadwal Kursus
            </a>

            <a href="absensi.php"
               class="menu-link <?= $activePage == 'absensi' ? 'active' : '' ?>">
                Riwayat Absensi
            </a>

            <a href="pendaftaran.php"
               class="menu-link <?= $activePage == 'pendaftaran' ? 'active' : '' ?>">
                Pendaftaran
            </a>

            <a href="pembayaran.php"
               class="menu-link <?= $activePage == 'pembayaran' ? 'active' : '' ?>">
                Pembayaran
            </a>

            <a href="profil.php"
               class="menu-link <?= $activePage == 'profil' ? 'active' : '' ?>">
                Profil Saya
            </a>

        </div>

        <div class="sidebar-footer">
            <p>VanaraEdu © 2026</p>
        </div>

    </aside>

    <main class="auth-main">

        <header class="auth-topbar">

            <div>
                <h2><?= htmlspecialchars($pageTitle) ?></h2>
                <p><?= htmlspecialchars($pageDescription) ?></p>
            </div>

            <div class="auth-profile">
                <div class="avatar">S</div>
                <span>Siswa</span>
            </div>

        </header>