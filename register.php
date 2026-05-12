<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    mysqli_query($conn,"INSERT INTO users (nama, username, password, role)
    VALUES ('$nama','$username','$password','siswa')");

    header("Location: login.php");
    exit();
}
?>

<h2>Register Siswa</h2>
<form method="POST">
Nama: <input type="text" name="nama"><br>
Username: <input type="text" name="username"><br>
Password: <input type="password" name="password"><br>
<button name="register">Daftar</button>
</form>