<?php include 'header.php'; ?>
<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Laporan Penjualan</h4>
        </div>

        <div class="panel-body">

            <a target="_blank" href="laporan_cetak.php" class="btn btn-primary btn-sm">
                <i class="glyphicon glyphicon-print"></i> Cetak
            </a>

            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>ID Jual</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                </tr>

                <?php
                include '../koneksi.php';

                $no = 1;
                $data = mysqli_query($koneksi,"
                    SELECT p.*, b.nama_barang, u.user_nama
                    FROM penjualan p
                    JOIN barang b ON p.id_barang = b.id_barang
                    JOIN user u ON p.user_id = u.user_id
                    ORDER BY p.id_jual DESC
                ");

                while($d = mysqli_fetch_array($data)){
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
            </table>

        </div>
    </div>
</div>