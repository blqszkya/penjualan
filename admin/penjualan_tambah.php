<?php 
include 'header.php'; 
include '../koneksi.php';
?>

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