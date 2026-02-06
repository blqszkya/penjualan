<?php include 'header.php'; ?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
        
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Tambah User Baru</h4>
            </div>

            <div class="panel-body">

                <form method="post" action="user_aksi.php">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username" placeholder="Masukkan username..." required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Masukkan password..." required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" placeholder="Masukkan nama..." required>
                    </div>
                    <div class="form-group alert alert-info">
                        <label>Status Akses</label>
                        <select class="form-control" name="status" required>
                            <option value="Admin">Admin</option>
                            <option value="Kasir">Kasir</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <br>
                    <input type="submit" class="btn btn-primary" value="Simpan">

                </form>

            </div>
        </div>

    </div>
</div>