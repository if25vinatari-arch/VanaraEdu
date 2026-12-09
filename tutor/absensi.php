
<?php
$pageTitle = "Absensi Siswa";
$pageDescription = "Informasi kehadiran siswa dalam kegiatan kursus.";
$activePage = "absensi";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Riwayat Absensi Siswa</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kursus</th>
                <th>Tanggal</th>
                <th>Pertemuan</th>
                <th>Status Kehadiran</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Andi Pratama</td>
                <td>Microsoft Office</td>
                <td>01 Desember 2026</td>
                <td>1</td>
                <td><span class="status active-status">Hadir</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Budi Santoso</td>
                <td>Bahasa Inggris</td>
                <td>03 Desember 2026</td>
                <td>1</td>
                <td><span class="status pending-status">Izin</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Citra Amelia</td>
                <td>Desain Grafis</td>
                <td>05 Desember 2026</td>
                <td>1</td>
                <td><span class="status active-status">Hadir</span></td>
            </tr>

            <tr>
                <td>4</td>
                <td>Andi Pratama</td>
                <td>Microsoft Office</td>
                <td>08 Desember 2026</td>
                <td>2</td>
                <td><span class="status active-status">Hadir</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>