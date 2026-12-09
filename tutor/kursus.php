
<?php
$pageTitle = "Kursus Saya";
$pageDescription = "Daftar kursus yang kamu ampu di VanaraEdu.";
$activePage = "kursus";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Daftar Kursus yang Diampu</h3>
    </div>

    <div class="course-list">

        <div class="course-item">
            <div>
                <h4>Microsoft Office</h4>
                <p>Kategori: Kursus Komputer</p>
                <p>Jumlah Siswa: 5 orang</p>
            </div>
            <span class="status active-status">Aktif</span>
        </div>

        <div class="course-item">
            <div>
                <h4>Bahasa Inggris</h4>
                <p>Kategori: Kursus Bahasa</p>
                <p>Jumlah Siswa: 6 orang</p>
            </div>
            <span class="status active-status">Aktif</span>
        </div>

        <div class="course-item">
            <div>
                <h4>Desain Grafis</h4>
                <p>Kategori: Kursus Desain</p>
                <p>Jumlah Siswa: 4 orang</p>
            </div>
            <span class="status active-status">Aktif</span>
        </div>

    </div>

</section>

<?php include 'footer.php'; ?>