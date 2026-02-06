<?php
include '../koneksi.php';

$id_jual   = $_POST['id_jual'];
$user_id   = $_POST['user_id'];
$tgl_jual  = $_POST['tgl_jual'];
$total     = $_POST['total_harga'];

$id_barang = $_POST['id_barang'][0]; 
mysqli_query($koneksi, "
    UPDATE penjualan SET 
        id_barang   = '$id_barang',
        user_id     = '$user_id',
        tgl_jual    = '$tgl_jual',
        total_harga = '$total'
    WHERE id_jual = '$id_jual'
");

echo "<script>
    alert('Data penjualan berhasil diupdate');
    window.location.href='penjualan.php';
</script>";
?>