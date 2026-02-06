<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Penjualan</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <style>
        @media print{
            .no-print{
                display:none;
            }
        }
    </style>
</head>

<body>

<?php
session_start();
if($_SESSION['status']!="login"){
    header("location:../index.php?pesan=belum_login");
    exit;
}

include '../koneksi.php';
?>

<div class="container">

    <center>
        <h2>SUPERMARKET</h2>
        <h4>Laporan Penjualan</h4>
    </center>

    <br>

    <?php
    if(isset($_GET['dari']) && isset($_GET['sampai'])){
        $dari   = $_GET['dari'];
        $sampai = $_GET['sampai'];
    ?>
        <h4>
            Data Laporan Penjualan dari
            <b><?= $dari; ?></b> sampai <b><?= $sampai; ?></b>
        </h4>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="5%">No</th>
                <th>ID Jual</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Kasir</th>
            </tr>

            <?php
            $no = 1;
            $total = 0;

            $data = mysqli_query($koneksi,"
                SELECT p.*, b.nama_barang, u.user_nama
                FROM penjualan p
                JOIN barang b ON p.id_barang = b.id_barang
                JOIN user u ON p.user_id = u.user_id
                WHERE p.tgl_jual BETWEEN '$dari' AND '$sampai'
                ORDER BY p.id_jual DESC
            ");

            while($d = mysqli_fetch_array($data)){
                $total += $d['total_harga'];
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['id_jual']; ?></td>
                <td><?= $d['tgl_jual']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td><?= $d['jumlah']; ?></td>
                <td>Rp <?= number_format($d['total_harga']); ?></td>
                <td><?= $d['user_nama']; ?></td>
            </tr>
            <?php } ?>

            <tr>
                <th colspan="5" class="text-right">TOTAL</th>
                <th colspan="2">Rp <?= number_format($total); ?></th>
            </tr>
        </table>

    <?php } ?>

</div>

<script type="text/javascript">
    window.print();
</script>

</body>
</html>