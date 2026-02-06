<?php

include '../koneksi.php';
	$id = $_POST['id'];
	$nama = $_POST['nama_barang'];
	$hargabeli =$_POST['harga_beli'];
	$hargajual =$_POST['harga_jual'];
	$stok =$_POST['stok'];


mysqli_query($koneksi, "insert into barang values( '$id','$nama','$hargabeli','$hargajual', '$stok')");
echo "<script>alert('Data Tersimpan'); window.location.href='barang.php'</script>";

?>