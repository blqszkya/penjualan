<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,"delete from penjualan where id_jual='$id'");
mysqli_query($koneksi,"delete from barang where id_barang='$id'");

echo "<script>alert('Data anda akan dihapus?'); window.location.href='penjualan.php'</script>"


?>