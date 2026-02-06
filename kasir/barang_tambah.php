<?php include 'header.php'; ?>
	<style>
		body {
		    background: #d9e8ff; /* soft biru */
		    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		    color: #1a3d7c;
		}
		.container {
		    max-width: 600px;
		    margin: 80px auto;
		}
		.panel {
		    background: #ffffff; /* putih */
		    border-radius: 24px;
		    padding: 30px 25px;
		    box-shadow: 0 10px 30px rgba(58,95,160,0.15);
		    border: 1px solid #e0e8f5; /* soft border */
		}
		.panel-heading h4 {
		    color: #1a3d7c;
		    font-weight: 700;
		    font-size: 22px;
		    margin-bottom: 25px;
		    text-align: center;
		}
		.form-group label {
		    font-weight: 600;
		    color: #1a3d7c;
		}
		.form-control {
		    border-radius: 12px;
		    border: 1px solid #b0c7f0;
		    padding: 10px 12px;
		    color: #1a3d7c;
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
            <h4>Tambah Barang Baru</h4>
        </div>
        <div class="panel-body">
            <form method="post" action="barang_aksi.php">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" class="form-control" name="nama_barang" placeholder="Masukkan nama barang">
                </div>
                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" class="form-control" name="harga_beli" placeholder="Masukkan harga beli">
                </div>
                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" class="form-control" name="harga_jual" placeholder="Masukkan harga jual">
                </div>  
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" class="form-control" name="stok" placeholder="Masukkan jumlah stok">
                </div>  

                <br/>
                <input type="submit" class="btn btn-primary" value="Simpan">          
            </form>
        </div>
    </div>
</div>
