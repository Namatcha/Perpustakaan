<?php

include 'koneksi.php';

if($_SESSION['role']!='admin'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO buku 
    VALUES(NULL,'$_POST[judul]','$_POST[penulis]',
    '$_POST[penerbit]','$_POST[tahun]','$_POST[stok]')");
    
    header("Location: dashboard_admin.php");
    exit();
}
?>

<form method="POST">
    <h2>Tambah Buku</h2>
    <label>Judul:</label> <input name="judul">
    <label>Penulis:</label> <input name="penulis">
    <label>Penerbit:</label> <input name="penerbit">
    <label>Tahun:</label> <input name="tahun">
    <label>Stok:</label> <input name="stok">
    <button name="simpan">Simpan Data</button>
    <br>
    <a href="dashboard_admin.php">Kembali</a>
</form>