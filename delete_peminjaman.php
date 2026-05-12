<?php
include 'koneksi.php';

if($_SESSION['role']!='admin'){
    header("Location: login.php");
    exit();
}

mysqli_query($conn,"DELETE FROM peminjaman WHERE id='$_GET[id]'");
header("Location: daftar_peminjaman.php");
exit();
?>