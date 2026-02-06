<?php include 'header.php'; ?>

    <style>
        body {
            background: #e6f0ff; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2f4f7f;
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
        }

        .panel {
            background: #f7fbff;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(58,95,160,0.1);
            border: 1px solid #c7dbf5;
        }

        .panel-heading h4 {
            color: #3a5fa0;
            font-weight: 700;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .form-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .form-inline label {
            font-weight: 600;
            margin-right: 5px;
        }

        .form-inline .form-control {
            border-radius: 12px;
            border: 1px solid #c7dbf5;
            padding: 8px 12px;
        }


        .btn {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary { background: #3a5fa0; color: white; }
        .btn-success { background: #6ca0ff; color: white; }
        .btn-danger  { background: #fd397a; color: white; }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            opacity: 0.9;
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

        /* Responsive */
        @media (max-width: 768px) {
            .form-inline {
                flex-direction: column;
            }

            .table th, .table td {
                padding: 10px;
                font-size: 13px;
            }
        }
    </style>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Laporan Penjualan</h4>
        </div>

        <div class="panel-body">

            <!-- FILTER TANGGAL -->
            <form method="get" class="form-inline">
                <div class="form-group">
                    <label>Dari</label>
                    <input type="date" name="dari" class="form-control"
                        value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>" required>
                </div>

                <div class="form-group">
                    <label>Sampai</label>
                    <input type="date" name="sampai" class="form-control"
                        value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>" required>
                </div>

                <button type="submit" class="btn btn-success btn-sm">
                    <i class="glyphicon glyphicon-search"></i> Tampilkan
                </button>
            </form>

            <a target="_blank" 
               href="cetak_print.php?dari=<?= $_GET['dari'] ?? '' ?>&sampai=<?= $_GET['sampai'] ?? '' ?>" 
               class="btn btn-primary btn-sm">
                <i class="glyphicon glyphicon-print"></i> Cetak
            </a>

            <?php if(isset($_GET['dari'])){ ?>
                <p style="margin-top: 15px;"><b>Periode:</b> <?= $_GET['dari']; ?> s/d <?= $_GET['sampai']; ?></p>
            <?php } ?>

            <div style="overflow-x:auto;">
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

                if(isset($_GET['dari']) && isset($_GET['sampai'])){
                    $dari = $_GET['dari'];
                    $sampai = $_GET['sampai'];

                    $data = mysqli_query($koneksi,"
                        SELECT p.*, b.nama_barang, u.user_nama
                        FROM penjualan p
                        JOIN barang b ON p.id_barang = b.id_barang
                        JOIN user u ON p.user_id = u.user_id
                        WHERE p.tgl_jual BETWEEN '$dari' AND '$sampai'
                        ORDER BY p.id_jual DESC
                    ");
                } else {
                    $data = mysqli_query($koneksi,"
                        SELECT p.*, b.nama_barang, u.user_nama
                        FROM penjualan p
                        JOIN barang b ON p.id_barang = b.id_barang
                        JOIN user u ON p.user_id = u.user_id
                        ORDER BY p.id_jual DESC
                    ");
                }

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
</div>
