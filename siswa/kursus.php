
<?php
$pageTitle = "Kursus Saya";
$pageDescription = "Informasi kursus yang sedang kamu ikuti.";
$activePage = "kursus";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Daftar Kursus Saya</h3>
    </div>

    <div class="course-list">

        <div class="course-item">
            <div>
                <h4>Microsoft Office</h4>
                <p>Kategori: Kursus Komputer</p>
                <p>Tutor: Ibu Siti Rahma</p>
            </div>
            <span class="status active-status">Aktif</span>
        </div>

        <div class="course-item">
            <div>
                <h4>Bahasa Inggris</h4>
                <p>Kategori: Kursus Bahasa</p>
                <p>Tutor: Bapak Andi</p>
            </div>
            <span class="status active-status">Aktif</span>
        </div>

        <div class="course-item">
            <div>
                <h4>Desain Grafis</h4>
                <p>Kategori: Kursus Desain</p>
                <p>Tutor: Ibu Maya</p>
            </div>
            <span class="status active-status">Aktif</span>
        </div>

    </div>

</section>

<?php include 'footer.php'; ?>