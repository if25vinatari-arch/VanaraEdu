
<?php
if (!isset($pageTitle)) {
    $pageTitle = "Portal Orang Tua";
}

if (!isset($pageDescription)) {
    $pageDescription = "Portal Orang Tua VanaraEdu";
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

            <a href="data_anak.php"
               class="menu-link <?= $activePage == 'anak' ? 'active' : '' ?>">
                Data Anak
            </a>

            <a href="kursus_anak.php"
               class="menu-link <?= $activePage == 'kursus' ? 'active' : '' ?>">
                Kursus Anak
            </a>

            <a href="jadwal.php"
               class="menu-link <?= $activePage == 'jadwal' ? 'active' : '' ?>">
                Jadwal Kursus
            </a>

            <a href="absensi.php"
               class="menu-link <?= $activePage == 'absensi' ? 'active' : '' ?>">
                Riwayat Absensi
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
                <div class="avatar">O</div>
                <span>Orang Tua</span>
            </div>
        </header>