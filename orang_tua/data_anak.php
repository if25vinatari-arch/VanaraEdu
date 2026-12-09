
<?php
$pageTitle = "Data Anak";
$pageDescription = "Informasi data anak yang terdaftar di VanaraEdu.";
$activePage = "anak";
include 'header.php';
?>

<section class="content-card">
    <div class="section-header">
        <h3>Informasi Data Anak</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anak</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Andi Pratama</td>
                <td>andi@email.com</td>
                <td><span class="status active-status">Aktif</span></td>
            </tr>
        </tbody>
    </table>
</section>

<section class="content-card">
    <div class="section-header">
        <h3>Informasi Orang Tua</h3>
    </div>

    <table>
        <tr>
            <th>Nama Orang Tua</th>
            <td>Rina Amelia</td>
        </tr>
        <tr>
            <th>Hubungan</th>
            <td>Ibu</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>rina@email.com</td>
        </tr>
    </table>
</section>

<?php include 'footer.php'; ?>