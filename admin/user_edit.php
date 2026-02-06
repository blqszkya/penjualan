<?php
    include 'header.php';
?>
<style>
    body {
        background: #f0f6ff; 
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }
    .container { margin-top: 50px; }
    .panel-modern {
        background: #ffffff;
        border: none;
        border-radius: 60px 20px 60px 20px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(58, 95, 160, 0.12);
    }
    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .panel-heading h4 {
        color: #3a5fa0;
        font-weight: 800;
        font-size: 24px;
        margin: 0;
    }
    .table-container {
        border-radius: 30px;
        overflow: hidden; 
    }
    .table {
        margin-bottom: 0;
        border: none;
    }
    .table thead th {
        background-color: #3a5fa0 !important;
        color: #ffffff !important;
        border: none !important;
        padding: 18px 20px;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
    }
    .table tbody tr {
        background-color: #ffffff;
        transition: all 0.3s ease;
    }
    .table tbody tr:nth-child(even) {
        background-color: #f9fbff;
    }
    .table tbody td {
        padding: 18px 20px;
        border: none !important;
        vertical-align: middle;
        color: #4a6fa5;
    }
    .table tbody tr:hover {
        background-color: #eef4ff;
        transform: scale(1.005);
    }
    .btn-rounded {
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }
    .btn-info-custom { background: #3a5fa0; color: white; }
    .btn-warning-custom { background: #ffb822; color: white; }
    .btn-danger-custom { background: #fd397a; color: white; }
    .btn-rounded:hover {
        box-shadow: 0 8px 15px rgba(58, 95, 160, 0.2);
        opacity: 0.9;
        transform: translateY(-2px);
    }
    .badge-id {
        background: #e6f0ff;
        color: #3a5fa0;
        padding: 6px 12px;
        border-radius: 15px;
        font-weight: bold;
    }
</style>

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