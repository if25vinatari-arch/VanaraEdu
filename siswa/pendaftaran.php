
<?php
$pageTitle = "Pendaftaran";
$pageDescription = "Informasi pendaftaran kursus VanaraEdu.";
$activePage = "pendaftaran";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Riwayat Pendaftaran</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kursus</th>
                <th>Tanggal Daftar</th>
                <th>Kategori</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Microsoft Office</td>
                <td>01 Desember 2026</td>
                <td>Komputer</td>
                <td><span class="status active-status">Diterima</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Bahasa Inggris</td>
                <td>03 Desember 2026</td>
                <td>Bahasa</td>
                <td><span class="status active-status">Diterima</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Desain Grafis</td>
                <td>05 Desember 2026</td>
                <td>Desain</td>
                <td><span class="status pending-status">Menunggu</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>