<?php include 'header.php'; ?>

<div class="container">
	<br/>
	<br/>
	<br/>
	<div class="col-md-5 col-md-offset-3">
		
		<div class="panel">
			<div class="panel-heading">
				<h4>Tambah Barang Baru</h4>
			</div>
			<div class="panel-body">
				

				<form method="post" action="barang_aksi.php">
					<div class="form-group">
						<label>Nama Barang</label>
						<input type="text" class="form-control" name="nama_barang" placeholder="Masukkan nomor..">
					</div>
					<div class="form-group">
						<label>Harga Beli</label>
						<input type="number" class="form-control" name="harga_beli" placeholder="Masukkan nama ..">
					</div>
					<div class="form-group">
						<label>Harga Jual</label>
						<input type="number" class="form-control" name="harga_jual" placeholder="Masukkan tipe ..">
					</div>	
					<div class="form-group">
						<label>Stok</label>
						<input type="number" class="form-control" name="stok" placeholder="Masukkan harga per hari ..">
					</div>	

					<br/>
					<input type="submit" class="btn btn-primary" value="Simpan">			
				</form>

			</div>
		</div>
	</div>

</div>