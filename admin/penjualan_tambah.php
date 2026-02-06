<?php 
include 'header.php'; 
include '../koneksi.php';
?>
    <style>
        body {
            background: #e6f0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2f4f7f;
        }
        .container {
            margin-top: 50px;
            margin-bottom: 50px;
        }/
        .panel {
            background: #ffffff; 
            border-radius: 24px; 
            padding: 30px;
            box-shadow: 0 15px 35px rgba(58,95,160,0.08);
            border: 1px solid #c7dbf5;  *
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
            <h4>Tambah Penjualan Baru</h4>
        </div>
        <div class="panel-body">
            <div class="col-md-8 col-md-offset-2">
                <a href="penjualan.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                <br/><br/>
                <form method="post" action="penjualan_aksi.php">
                    <div class="form-group">
                        <label>Kasir</label>
                        <select class="form-control" name="user_id" required>
                            <option value="">- Pilih Kasir -</option>
                            <?php
                            $data = mysqli_query($koneksi,"SELECT * FROM user");
                            while($d = mysqli_fetch_array($data)){
                            ?>
                                <option value="<?php echo $d['user_id']; ?>">
                                    <?php echo $d['user_nama']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Penjualan</label>
                        <input type="date" class="form-control" name="tgl_jual" required>
                    </div>
                    <br/>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>Nama Barang</th>
                            <th width="15%">Stok</th>
                            <th width="20%">Jumlah</th>
                        </tr>

                        <?php for($i=0; $i<5; $i++){ ?>
                        <tr>
                            <td>
                                <select class="form-control barang" name="id_barang[]">
                                    <option value="">- Pilih Barang -</option>
                                    <?php
                                    $barang = mysqli_query($koneksi,"SELECT * FROM barang");
                                    while($b = mysqli_fetch_array($barang)){
                                    ?>
                                        <option 
                                            value="<?php echo $b['id_barang']; ?>"
                                            data-stok="<?php echo $b['stok']; ?>">
                                            <?php echo $b['nama_barang']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control stok" readonly>
                            </td>
                            <td>
                                <input type="number" class="form-control" name="jumlah[]" min="1">
                            </td>
                        </tr>
                        <?php } ?>
                    </table>

                    <input type="submit" class="btn btn-primary" value="Simpan">
                </form>
            </div>
        </div>
    </div>
</div>

<script>
        document.querySelectorAll('.barang').forEach(function(select){
            select.addEventListener('change', function(){
                let stok = this.options[this.selectedIndex].getAttribute('data-stok');
        this.closest('tr').querySelector('.stok').value = stok ? stok : 0;
    });
});
</script>