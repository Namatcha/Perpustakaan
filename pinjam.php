<?php
include 'koneksi.php';

if($_SESSION['role']!='siswa'){
    header("Location: login.php");
    exit();
}

$id_buku = $_GET['id'];
$id_user = $_SESSION['id'];

// kurangi stok
mysqli_query($conn,"UPDATE buku SET stok=stok-1 WHERE id='$id_buku'");

// simpan data peminjaman
mysqli_query($conn,"INSERT INTO peminjaman 
VALUES(NULL,'$id_user','$id_buku',CURDATE(),DATE_ADD(CURDATE(), INTERVAL 7 DAY),'Dipinjam')");

header("Location: riwayat_peminjaman.php");
exit();
?>