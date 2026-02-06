<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Penjualan</h4>
        </div>
        <div class="panel-body">

            <a href="penjualan_tambah.php" class="btn btn-sm btn-info pull-right">TAMBAH</a>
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