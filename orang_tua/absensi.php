
<?php
$pageTitle = "Riwayat Absensi";
$pageDescription = "Pantau catatan kehadiran anak selama mengikuti kursus.";
$activePage = "absensi";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Riwayat Kehadiran Anak</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kursus</th>
                <th>Tanggal</th>
                <th>Pertemuan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Microsoft Office</td>
                <td>01 Desember 2026</td>
                <td>1</td>
                <td><span class="status active-status">Hadir</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Microsoft Office</td>
                <td>03 Desember 2026</td>
                <td>2</td>
                <td><span class="status active-status">Hadir</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Bahasa Inggris</td>
                <td>05 Desember 2026</td>
                <td>1</td>
                <td><span class="status pending-status">Izin</span></td>
            </tr>

            <tr>
                <td>4</td>
                <td>Desain Grafis</td>
                <td>07 Desember 2026</td>
                <td>1</td>
                <td><span class="status active-status">Hadir</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>