<?php
include 'koneksi.php';

if(isset($_SESSION['role'])){
    if($_SESSION['role']=='admin'){
        header("Location: login.php");
        exit();
}
}
?>

<h2>Homepage Sistem Perpustakaan</h2>
<a href="login.php">Login</a>