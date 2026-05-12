<?php
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='siswa'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

/*
Ambil data peminjaman
*/
$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT * FROM peminjaman WHERE id='$id'
"));

/*
Update status jadi Dikembalikan
*/
mysqli_query($conn,"
UPDATE peminjaman SET status='Dikembalikan'
WHERE id='$id'
");

/*
Tambah stok buku kembali
*/
mysqli_query($conn,"
UPDATE buku SET stok=stok+1
WHERE id='".$data['buku_id']."'
");

header("Location: riwayat_peminjaman.php");
exit();
?>