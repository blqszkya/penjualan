<?php
	include 'header.php';
?>

<style>
	body {
	    background: #e6f0ff; 
	    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
	    color: #2f4f7f;
	}
	.container {
	    max-width: 500px;
	    margin: 80px auto;
	}
	.panel {
	    background: #ffffff; 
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
			<h4>Edit Barang</h4>
		</div>
		<div class="panel-body">
			<?php
				include '../koneksi.php';
				$id  = $_GET['id'];
				$data = mysqli_query($koneksi,"SELECT * FROM barang WHERE id_barang='$id'");
				while ($d=mysqli_fetch_array($data)){
			?>
				<form method="post" action="barang_update.php">
					<input type="hidden" name="id" value="<?php echo $d['id_barang']; ?>">

					<div class="form-group">
						<label>Nama Barang</label>
						<input type="text" name="nama" class="form-control" value="<?php echo $d['nama_barang']; ?>" required>
					</div>

					<div class="form-group">
						<label>Harga Beli</label>
						<input type="number" name="beli" class="form-control" value="<?php echo $d['harga_beli']; ?>" required>
					</div>

					<div class="form-group">
						<label>Harga Jual</label>
						<input type="number" name="jual" class="form-control" value="<?php echo $d['harga_jual']; ?>" required>
					</div>

					<div class="form-group">
						<label>Stok</label>
						<input type="number" name="stok" class="form-control" value="<?php echo $d['stok']; ?>" required>
					</div>

					<br>
					<input type="submit" class="btn btn-primary" value="Simpan">
				</form>
			<?php
				}
			?>
		</div>
	</div>
</div>
