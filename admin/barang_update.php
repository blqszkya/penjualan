<?php
	include '../koneksi.php';
	$id = $_POST['id'];
	$nama = $_POST['nama'];
	$hargabeli =$_POST['beli'];
	$hargajual =$_POST['jual'];
	$stok =$_POST['stok'];

	mysqli_query($koneksi, "update barang set nama_barang='$nama', harga_beli='$hargabeli', harga_jual= '$hargajual', stok= '$stok' where id_barang='$id'");

	echo "<script>alert('Data sudah diubah'); window.location.href='barang.php'</script>";
?>