
<?php
$pageTitle = "Jadwal Mengajar";
$pageDescription = "Lihat jadwal kegiatan mengajar kamu.";
$activePage = "jadwal";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Jadwal Mengajar</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kursus</th>
                <th>Kelas</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Microsoft Office</td>
                <td>A</td>
                <td>Senin</td>
                <td>09.00 - 10.30</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Bahasa Inggris</td>
                <td>B</td>
                <td>Rabu</td>
                <td>13.00 - 14.30</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Desain Grafis</td>
                <td>A</td>
                <td>Jumat</td>
                <td>10.00 - 11.30</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>