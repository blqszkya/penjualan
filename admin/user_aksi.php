<?php
include '../koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']); 
$nama     = $_POST['nama'];
$status   = $_POST['status'];

mysqli_query($koneksi, "INSERT INTO user 
    (username, password, user_nama, user_status) 
    VALUES 
    ('$username', '$password', '$nama', '$status')
");

echo "<script>
        alert('Data user berhasil ditambahkan');
        window.location.href='user.php';
      </script>";
?>