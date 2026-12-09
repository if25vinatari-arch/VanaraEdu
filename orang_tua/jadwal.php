
<?php
$pageTitle = "Jadwal Kursus";
$pageDescription = "Pantau jadwal kegiatan belajar anak.";
$activePage = "jadwal";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Jadwal Kursus Anak</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kursus</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Tutor</th>
                <th>Kelas</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Microsoft Office</td>
                <td>Senin</td>
                <td>09.00 - 10.30</td>
                <td>Ibu Siti</td>
                <td>A</td>
            </tr>

            <tr>
                <td>2</td>
                <td>Bahasa Inggris</td>
                <td>Rabu</td>
                <td>13.00 - 14.30</td>
                <td>Bapak Andi</td>
                <td>B</td>
            </tr>

            <tr>
                <td>3</td>
                <td>Desain Grafis</td>
                <td>Jumat</td>
                <td>10.00 - 11.30</td>
                <td>Ibu Maya</td>
                <td>A</td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>