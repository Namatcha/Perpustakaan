<?php
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

/*
Hapus dulu data peminjaman yang berhubungan dengan buku ini
*/
mysqli_query($conn,"DELETE FROM peminjaman WHERE buku_id='$id'");

/*
Baru hapus buku
*/
mysqli_query($conn,"DELETE FROM buku WHERE id='$id'");

header("Location: dashboard_admin.php");
exit();
?>