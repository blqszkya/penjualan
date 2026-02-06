<!DOCTYPE html>
<html>
<head>
    <title>Cetak Invoice</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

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

        .invoice-card{
        max-width:900px;
        margin:40px auto;
        background:#ffffff;
        border:1.5px solid #d6e6ff;
        border-radius:24px;
        padding:35px 40px;
        box-shadow:0 15px 35px rgba(80,130,200,0.15);
       }

    </style>


<body onload="window.print()">

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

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

        <div class="box-invoice">

            <center>
                <h2>SUPERMARKET</h2>
                <h4>Invoice Penjualan</h4>
            </center>

            <br>

            <table class="table table-bordered table-info-invoice">
                <tr>
                    <th width="20%">No. Invoice</th>
                    <th width="1%">:</th>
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
                    <td><?php echo "Rp ".number_format($d['harga_jual'],0,",","."); ?></td>
                    <td><?php echo $d['jumlah']; ?></td>
                    <td><?php echo "Rp ".number_format($subtotal,0,",","."); ?></td>
                </tr>
                <?php } ?>

                <tr>
                    <th colspan="4" class="text-right">TOTAL</th>
                    <th><?php echo "Rp ".number_format($total,0,",","."); ?></th>
                </tr>
            </table>

            <div class="footer-text">
                " Terima kasih telah berbelanja di Supermarket kami "
            </div>

        </div>

    </div>
</div>

</body>
</html>