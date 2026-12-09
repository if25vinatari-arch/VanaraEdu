
<?php
$pageTitle = "Kelas Saya";
$pageDescription = "Informasi kelas dari setiap kursus yang diikuti.";
$activePage = "kelas";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Daftar Kelas Saya</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Kursus</th>
                <th>Tutor</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Kelas A</td>
                <td>Microsoft Office</td>
                <td>Ibu Siti</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Kelas B</td>
                <td>Bahasa Inggris</td>
                <td>Bapak Andi</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Kelas A</td>
                <td>Desain Grafis</td>
                <td>Ibu Maya</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>