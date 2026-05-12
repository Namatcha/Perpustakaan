<?php
include 'koneksi.php';

if($_SESSION['role']!='admin'){
    header("Location: login.php");
    exit();
}

$id=$_GET['id'];

if(isset($_POST['update'])){
mysqli_query($conn,"UPDATE buku SET
judul='$_POST[judul]',
penulis='$_POST[penulis]',
stok='$_POST[stok]'
WHERE id='$id'");
header("Location: dashboard_admin.php");
exit();
}

$data=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM buku WHERE id='$id'"));
?>

<form method="POST">
Judul:<input name="judul" value="<?= $data['judul']; ?>"><br>
Penulis:<input name="penulis" value="<?= $data['penulis']; ?>"><br>
Stok:<input name="stok" value="<?= $data['stok']; ?>"><br>
<button name="update">Update</button>
</form>