
<?php
$pageTitle = "Pembayaran";
$pageDescription = "Informasi pembayaran kursus anak.";
$activePage = "pembayaran";
include 'header.php';
?>

<section class="content-card">

    <div class="section-header">
        <h3>Riwayat Pembayaran</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kursus</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Microsoft Office</td>
                <td>01 Desember 2026</td>
                <td>Rp300.000</td>
                <td><span class="status active-status">Lunas</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>Bahasa Inggris</td>
                <td>05 Desember 2026</td>
                <td>Rp250.000</td>
                <td><span class="status pending-status">Menunggu</span></td>
            </tr>

            <tr>
                <td>3</td>
                <td>Desain Grafis</td>
                <td>07 Desember 2026</td>
                <td>Rp350.000</td>
                <td><span class="status active-status">Lunas</span></td>
            </tr>
        </tbody>
    </table>

</section>

<?php include 'footer.php'; ?>