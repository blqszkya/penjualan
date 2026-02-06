<?php
    include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Edit Data User</h4>
            </div>
            <div class="panel-body">
                <?php
                    include '../koneksi.php';
                    $id  = $_GET['id'];
                    $data = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
                    while ($d = mysqli_fetch_array($data)) {
                ?>
                <form method="post" action="user_update.php">

                    <div class="form-group">
                        <label>ID User</label>
                        <input type="text" name="id" class="form-control" 
                               value="<?php echo $d['user_id']; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" 
                               value="<?php echo $d['username']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password (kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
                    </div>

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" 
                               value="<?php echo $d['user_nama']; ?>" required>
                    </div>
                    <div class="form-group alert alert-info">
                        <label>Status (Akses Login)</label>
                        <select class="form-control" name="status" required>
                            <option value="Admin" <?php if($d['user_status']=="Admin") echo "selected"; ?>>Admin</option>
                            <option value="Kasir" <?php if($d['user_status']=="Kasir") echo "selected"; ?>>Kasir</option>
                            <option value="Nonaktif" <?php if($d['user_status']=="Nonaktif") echo "selected"; ?>>Nonaktif</option>
                        </select>
                    </div>

                    <br>
                    <input type="submit" class="btn btn-primary" value="Simpan">

                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</div>