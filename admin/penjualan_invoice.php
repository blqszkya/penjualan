<!DOCTYPE html>
<html>
<head>
    <title>Invoice Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</head>
<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

// ambil data penjualan berdasarkan id_jual
$data = mysqli_query($koneksi,"
    SELECT p.*, u.user_nama
    FROM penjualan p
    JOIN user u ON p.user_id = u.user_id
    WHERE p.id_jual = '$id'
");

$p = mysqli_fetch_assoc($data);

if(!$p){
    echo "<h3 class='text-center'>Data tidak ditemukan!</h3>";
    exit;
}
?>

<div class="container">
    <div class="col-md-10 col-md-offset-1">

        <center><h2>SUPERMARKET</h2></center>
        <center><h4>Invoice Penjualan</h4></center>

        <a href="penjualan_invoice_cetak.php?id=<?php echo $id; ?>" target="_blank"
           class="btn btn-primary pull-right">
           <i class="glyphicon glyphicon-print"></i> CETAK
        </a>

        <br><br>

        <table class="table">
            <tr>
                <th width="20%">No. Invoice</th>
                <th>:</th>
                <td>INVOICE-<?php echo $p['id_jual']; ?></td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <th>:</th>
                <td><?php echo $p['tgl_jual']; ?></td>
            </tr>
            <tr>
                <th>Kasir</th>
                <th>:</th>
                <td><?php echo $p['user_nama']; ?></td>
            </tr>
        </table>

        <hr>

        <h4 class="text-center">Daftar Barang</h4>

        <table class="table table-bordered table-striped">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>

            <?php
            $no = 1;
            $total = 0;

            $detail = mysqli_query($koneksi,"
                SELECT p.*, b.nama_barang, b.harga_jual
                FROM penjualan p
                JOIN barang b ON p.id_barang = b.id_barang
                WHERE p.id_jual = '$id'
            ");

            while($d = mysqli_fetch_assoc($detail)){
                $subtotal = $d['harga_jual'] * $d['jumlah'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_barang']; ?></td>
                <td><?php echo "Rp. ".number_format($d['harga_jual']); ?></td>
                <td><?php echo $d['jumlah']; ?></td>
                <td><?php echo "Rp. ".number_format($subtotal); ?></td>
            </tr>
            <?php } ?>

            <tr>
                <th colspan="4" class="text-right">TOTAL</th>
                <th><?php echo "Rp. ".number_format($total); ?></th>
            </tr>
        </table>

        <br>
        <p><center><i>" Terima kasih telah berbelanja di Supermarket kami "</i></center></p>

    </div>
</div>

</body>
</html>