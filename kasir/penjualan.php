<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<style>
    body {
        background: #e6f0ff; /* biru soft lembut */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2f4f7f;
    }
    .container {
        margin-top: 50px;
        margin-bottom: 50px;
    }
    .panel {
        background: #f7fbff; /* putih kebiruan */
        border-radius: 24px; 
        padding: 30px;
        box-shadow: 0 15px 35px rgba(58,95,160,0.08);
        border: 1px solid #c7dbf5;
    }
    .panel-heading {
        background: transparent;
        border-bottom: none;
        margin-bottom: 20px;
    }
    .panel-heading h4 {
        color: #3a5fa0;
        font-weight: 700;
        font-size: 24px;
    }
    .table {
        border-radius: 15px;
        overflow: hidden; 
        border: none;
        width: 100%;
        background: #eaf0ff;
    }
    .table th {
        background-color: #3a5fa0 !important;
        color: white !important;
        text-align: center;
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .table td {
        text-align: center;
        padding: 12px;
        border-bottom: 1px solid #d6e4f8;
        color: #2f4f7f;
    }
    .table tbody tr:nth-child(even) td {
        background: #f0f5ff;
    }
    .table tbody tr:hover td {
        background: #dce7ff;
    }
    .btn {
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }
    .btn-info { background: #3a5fa0; color: white; }
    .btn-warning { background: #6ca0ff; color: white; }
    .btn-danger { background: #fd397a; color: white; }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        opacity: 0.9;
    }
    .pull-right {
        margin-bottom: 15px;
    }
</style>
<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Penjualan</h4>
        </div>
        <div class="panel-body">

            <a href="penjualan_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal Jual</th>
                    <th>Nama Kasir</th>
                    <th>Total Harga</th>
                    <th>Opsi</th>
                </tr>

                <?php 
                include '../koneksi.php';

                $data = mysqli_query($koneksi, "
                        SELECT 
                            penjualan.id_jual,
                            penjualan.tgl_jual,
                            penjualan.total_harga,
                            user.user_nama
                        FROM penjualan
                        INNER JOIN user ON penjualan.user_id = user.user_id
                        ORDER BY penjualan.id_jual DESC
                    ");

                $no = 1;
                while($d = mysqli_fetch_array($data)){
                ?>
 
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong>INV-<?php echo $d['id_jual']; ?></strong></td>
                    <td><?= $d['tgl_jual']; ?></td>
                    <td><?= $d['user_nama']; ?></td>
                    <td>Rp <?= number_format($d['total_harga'],0,","," ."); ?></td>
                      <td>
                        <a href="penjualan_invoice.php?id=<?= $d['id_jual']; ?>" class="btn btn-sm btn-warning">Invoice</a>
                        <a href="penjualan_edit.php?id=<?= $d['id_jual']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="penjualan_hapus.php?id=<?= $d['id_jual']; ?>" class="btn btn-sm btn-danger">Hapus</a>           
                        </td>
                </tr>
                <?php } ?>
            </table>

        </div>
    </div>
</div>