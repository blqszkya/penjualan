<?php
include 'header.php';
include '../koneksi.php';

// ambil id dari URL
$id = $_GET['id'];

// ambil data penjualan
$penjualan = mysqli_query($koneksi, "
    SELECT penjualan.*, barang.nama_barang, barang.harga_jual 
    FROM penjualan 
    JOIN barang ON penjualan.id_barang = barang.id_barang
    WHERE penjualan.id_jual = '$id'
");

$p = mysqli_fetch_assoc($penjualan);

// ambil semua barang
$barang = mysqli_query($koneksi, "SELECT * FROM barang");

// ambil user
$user = mysqli_query($koneksi, "SELECT * FROM user");
?>

<div class="container">
    <br/><br/><br/>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">            
            <div class="panel-heading">
                <h4>Edit Penjualan</h4>
            </div>
            <div class="panel-body">
                <form method="post" action="penjualan_update.php">
                    <input type="hidden" name="id_jual" value="<?= $p['id_jual']; ?>">
                    <div class="form-group">
                        <label>Nama Kasir</label>
                        <select name="user_id" class="form-control" required>
                            <?php while($u = mysqli_fetch_assoc($user)) { ?>
                                <option value="<?= $u['user_id']; ?>"
                                    <?= ($u['user_id'] == $p['user_id']) ? 'selected' : ''; ?>>
                                    <?= $u['user_nama']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Jual</label>
                        <input type="date" name="tgl_jual" class="form-control"
                            value="<?= $p['tgl_jual']; ?>" required>
                    </div>
                    <hr>
                    <label>Daftar Barang</label>
                    <table class="table table-bordered" id="tabelBarang">
                        <tr>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                        <tr>
                            <td>
                                <select name="id_barang[]" class="form-control" required>
                                    <?php
                                    mysqli_data_seek($barang, 0);
                                    while($b = mysqli_fetch_assoc($barang)) {
                                    ?>
                                        <option value="<?= $b['id_barang']; ?>">
                                            <?= $b['nama_barang']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>

                            <td>
                                <input type="number" name="jumlah[]" class="form-control" 
                                    min="1" value="1" required>
                            </td>

                            <td align="center">
                                <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="hapusBaris(this)">X
                                </button>
                            </td>
                        </tr>
                    </table>

                    <button type="button" class="btn btn-primary" onclick="tambahBarang()">
                        + Tambah Barang
                    </button>
                    <br><br>
                    <div class="form-group">
                        <label>Total Harga</label>
                        <input type="number" name="total_harga" class="form-control"
                            value="<?= $p['total_harga']; ?>" required>
                    </div>

                    <input type="submit" class="btn btn-primary" value="Update">
                    <a href="penjualan.php" class="btn btn-danger">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function tambahBarang() {
    let tabel = document.getElementById("tabelBarang");
    let row = tabel.insertRow(-1);

    row.innerHTML = `
        <td>
            <select name="id_barang[]" class="form-control" required>
                <?php
                mysqli_data_seek($barang, 0);
                while($b = mysqli_fetch_assoc($barang)) {
                ?>
                    <option value="<?= $b['id_barang']; ?>">
                        <?= $b['nama_barang']; ?>
                    </option>
                <?php } ?>
            </select>
        </td>

        <td>
            <input type="number" name="jumlah[]" class="form-control" 
                min="1" value="1" required>
        </td>

        <td align="center">
            <button type="button" class="btn btn-danger btn-sm" 
                onclick="hapusBaris(this)">X
            </button>
        </td>
    `;
}

function hapusBaris(btn) {
    btn.closest("tr").remove();
}
</script>

<?php include 'footer.php'; ?>
