<!DOCTYPE html>
<html>
<head>
    <title>Invoice Penjualan</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
</head>

<body>
    <style>
        body{
            background:#f3f8ff;
            font-family: Arial, sans-serif;
        }

        .box-invoice{
            background:#f7fbff;
            border:1.5px solid #c7dbf5;
            border-radius:24px;
            padding:35px;
            margin-top:40px;
            box-shadow:0 10px 25px rgba(100,150,220,0.15);
        }

        h2{
            color:#3a5fa0;
            font-weight:800;
            letter-spacing:1px;
        }

        h4{
            color:#5b7fc4;
            font-weight:600;
        }

        hr{
            border-top:1px solid #d6e4f8;
        }

        .table-info-invoice{
            background:#edf4ff;
            border-radius:16px;
            overflow:hidden;
            border:1px solid #d6e4f8;
        }

        .table-info-invoice th{
            background:#edf4ff;
            color:#4a6fb3;
            font-weight:600;
            width:25%;
        }

        .table-info-invoice td{
            background:#f7fbff;
            color:#2f4f7f;
        }

        .table{
            background:#edf4ff;
            border-radius:16px;
            overflow:hidden;
            border:1px solid #d6e4f8;
        }

        .table th{
            background:#edf4ff;
            color:#3a5fa0;
            text-align:center;
            font-weight:700;
            border:1px solid #d6e4f8;
        }

        .table td{
            background:#f7fbff;
            text-align:center;
            border:1px solid #e4efff;
            color:#2f4f7f;
        }

        .table tr:last-child th,
        .table tr:last-child td{
            background:#e6f0ff;
            font-weight:700;
            color:#3a5fa0;
        }

        .footer-text{
            margin-top:25px;
            text-align:center;
            color:#5b7fc4;
            font-style:italic;
        }

        .invoice-card {
  max-width:900px;
  margin:40px auto;
  background:#ffffff;
  border:1.5px solid #d6e6ff;
  border-radius:24px;
  padding:35px 40px;
  box-shadow:0 15px 35px rgba(80,130,200,0.15);
}


    </style>


<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

// ambil data invoice
$data = mysqli_query($koneksi,"
    SELECT p.*, u.user_nama, b.nama_barang, b.harga_jual
    FROM penjualan p
    JOIN user u ON p.user_id = u.user_id
    JOIN barang b ON p.id_barang = b.id_barang
    WHERE p.id_jual = '$id'
");

$p = mysqli_fetch_assoc($data);

if(!$p){
    echo "<h3 class='text-center'>Invoice tidak ditemukan</h3>";
    exit;
}

$subtotal = $p['harga_jual'] * $p['jumlah'];
?>

<div class="container">
    <div class="col-md-10 col-md-offset-1">

        <div class="box-invoice">

        <center>
            <h2><b>SUPERMARKET</b></h2>
            <h4>Invoice Penjualan</h4>
        </center>

        <a href="penjualan_invoice_cetak.php?id=<?= $id; ?>" target="_blank"
           class="btn btn-primary pull-right">
           <i class="glyphicon glyphicon-print"></i> Cetak
        </a>

        <br><br>

        <table class="table table-bordered">
            <tr>
                <th width="30%">No Invoice</th>
                <td>INV-<?= $p['id_jual']; ?></td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td><?= $p['tgl_jual']; ?></td>
            </tr>
            <tr>
                <th>Kasir</th>
                <td><?= $p['user_nama']; ?></td>
            </tr>
        </table>

        <hr>

        <h4 class="text-center">Detail Barang</h4>

        <table class="table table-bordered table-striped">
            <tr class="info">
                <th width="5%">No</th>
                <th>Nama Barang</th>
                <th width="20%">Harga</th>
                <th width="10%">Jumlah</th>
                <th width="20%">Subtotal</th>
            </tr>

            <tr>
                <td>1</td>
                <td><?= $p['nama_barang']; ?></td>
                <td>Rp <?= number_format($p['harga_jual'],0,",","."); ?></td>
                <td><?= $p['jumlah']; ?></td>
                <td>Rp <?= number_format($subtotal,0,",","."); ?></td>
            </tr>

            <tr>
                <th colspan="4" class="text-right">TOTAL</th>
                <th>Rp <?= number_format($subtotal,0,",","."); ?></th>
            </tr>
        </table>

        <br>
        <center>
            <i>" Terima kasih telah berbelanja di Supermarket kami "</i>
        </center>

    </div>
</div>

</body>
</html>
