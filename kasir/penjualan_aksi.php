<?php
include '../koneksi.php';

$tgl_jual = $_POST['tgl_jual'];
$user_id = $_POST['user_id'];
$id_barang = $_POST['id_barang'];
$jumlah = $_POST['jumlah'];

for($i = 0; $i < count($id_barang); $i++) {
    if($id_barang[$i] != "" && (int)$jumlah[$i] > 0){
        $q = mysqli_query($koneksi, "SELECT harga_jual, stok FROM barang WHERE id_barang='".$id_barang[$i]."'");
        $b = mysqli_fetch_array($q);
        $jumlah = (int)$jumlah[$i];
        $total_harga = $b['harga_jual'] * $jumlah;
        $stok_baru = $b['stok'] - $jumlah;
        mysqli_query($koneksi, "UPDATE barang SET stok='$stok_baru' WHERE id_barang='".$id_barang[$i]."'");
        mysqli_query($koneksi, "INSERT INTO penjualan(tgl_jual, user_id, id_barang, jumlah, total_harga) VALUES(
            '$tgl_jual', '$user_id', '".$id_barang[$i]."', '$jumlah', '$total_harga'
        )");
    }
}

header("location:penjualan.php");
?>