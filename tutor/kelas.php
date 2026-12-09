
<?php
$pageTitle = "Kelas Saya";
$pageDescription = "Informasi kelas dan siswa yang kamu ajar.";
$activePage = "kelas";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Daftar Kelas</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Nama Kursus</th>
                <th>Jumlah Siswa</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Kelas A</td>
                <td>Microsoft Office</td>
                <td>5</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Kelas B</td>
                <td>Bahasa Inggris</td>
                <td>6</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Kelas A</td>
                <td>Desain Grafis</td>
                <td>4</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>
        </tbody>
    </table>

</section>

<section class="content-card">

    <div class="section-header">
        <h3>Informasi Siswa</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kursus</th>
                <th>Kelas</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Andi Pratama</td>
                <td>Microsoft Office</td>
                <td>A</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Budi Santoso</td>
                <td>Bahasa Inggris</td>
                <td>B</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Citra Amelia</td>
                <td>Desain Grafis</td>
                <td>A</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>