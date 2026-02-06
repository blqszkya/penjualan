<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
/* Card Dashboard */
.dashboard-card{
    display:block;
    text-decoration:none;
    color:inherit;
    transition:all .3s ease;
}
.dashboard-card:hover{
    transform:translateY(-8px) scale(1.03);
    box-shadow:0 15px 30px rgba(0,0,0,.25);
    text-decoration:none;
    color:#fff;
}
.dashboard-card:active{
    transform:scale(.97);
}
.panel{
    border-radius:10px;
}
.panel-heading{
    border-radius:10px;
}
</style>

<div class="container">
    <div class="alert text-center" style="background:#d0e7ff;color:#003366;border:none;">
        <h4><b>Selamat Datang Admin!</b> di Sistem Informasi Penjualan Supermarket</h4>
    </div>

    <div class="panel" style="border-color:#a0c4ff;">
        <div class="panel-heading" style="background:#a0c4ff;color:#003366;font-weight:bold;">
            <h4>Dashboard Admin</h4>
        </div>

        <div class="panel-body">
            <div class="row">
                <div class="col-md-3">
                    <a href="user.php" class="dashboard-card">
                        <div class="panel" style="background:#74b9ff;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-user"></i>
                                    <span class="pull-right">
                                        <?php
                                        $u = mysqli_query($koneksi,"SELECT * FROM user");
                                        echo mysqli_num_rows($u);
                                        ?>
                                    </span>
                                </h1>
                                Total User
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="barang.php" class="dashboard-card">
                        <div class="panel" style="background:#4da6ff;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-modal-window"></i>
                                    <span class="pull-right">
                                        <?php
                                        $p = mysqli_query($koneksi,"SELECT * FROM barang");
                                        echo mysqli_num_rows($p);
                                        ?>
                                    </span>
                                </h1>
                                Total Barang
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="penjualan.php" class="dashboard-card">
                        <div class="panel" style="background:#1a75ff;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-shopping-cart"></i>
                                    <span class="pull-right">
                                        <?php
                                        $t = mysqli_query($koneksi,"SELECT * FROM penjualan");
                                        echo mysqli_num_rows($t);
                                        ?>
                                    </span>
                                </h1>
                                Total Transaksi
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="penjualan.php" class="dashboard-card">
                        <div class="panel" style="background:#0066cc;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-usd"></i>
                                    <span class="pull-right">
                                        <?php
                                        $total = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan");
                                        $row = mysqli_fetch_assoc($total);
                                        echo "Rp ".number_format($row['total'],0,",",".");
                                        ?>
                                    </span>
                                </h1>
                                Total Pendapatan
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <div class="panel" style="border-color:#a0c4ff;">
        <div class="panel-heading" style="background:#a0c4ff;color:#003366;font-weight:bold;">
            <h4>Riwayat Penjualan Terakhir</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr style="background:#d0e7ff;">
                    <th>NO</th>
                    <th>Nama User</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,"
                    SELECT penjualan.*, user.user_nama, barang.nama_barang
                    FROM penjualan
                    JOIN user ON penjualan.user_id = user.user_id
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    ORDER BY penjualan.id_jual DESC
                    LIMIT 10
                ");

                $no=1;
                while($d=mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['user_nama'] ?></td>
                    <td><?= $d['nama_barang'] ?></td>
                    <td>
                        <span class="label label-primary"><?= $d['jumlah']; ?></span>
                    </td>
                    <td>Rp <?= number_format($d['total_harga'],0,",",".") ?></td>
                    <td><?= $d['tgl_jual'] ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
