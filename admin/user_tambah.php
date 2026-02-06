<?php include 'header.php'; ?>

<style>
    body {
        background: #e6f0ff; /* soft biru */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2f4f7f;
    }

    .container {
        max-width: 500px;
        margin: 80px auto;
    }

    .panel {
        background: #ffffff; /* putih bersih */
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 12px 30px rgba(58,95,160,0.08);
        border: 1px solid #c7dbf5;
    }

    .panel-heading h4 {
        color: #3a5fa0;
        font-weight: 700;
        font-size: 22px;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-group label {
        font-weight: 600;
        color: #2f4f7f;
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #c7dbf5;
        padding: 10px 12px;
        color: #2f4f7f;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #3a5fa0;
        box-shadow: 0 0 5px rgba(58,95,160,0.2);
        outline: none;
    }

    .btn-primary {
        width: 100%;
        background: #3a5fa0;
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        padding: 10px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: #2c4875;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .alert-info {
        background: #eaf0ff;
        border-color: #c7dbf5;
        color: #2f4f7f;
        border-radius: 12px;
        padding: 10px 15px;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .panel {
            padding: 20px 15px;
        }

        .panel-heading h4 {
            font-size: 20px;
        }
    }
</style>

<div class="container">
    <div class="panel">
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
