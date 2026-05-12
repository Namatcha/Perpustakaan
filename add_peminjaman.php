<?php
include 'koneksi.php';
if($_SESSION['role']!='admin') header("Location: login.php");

if(isset($_POST['simpan'])){
mysqli_query($conn,"INSERT INTO peminjaman 
VALUES(NULL,'$_POST[nama_siswa]','$_POST[nama_buku]',
'$_POST[tgl_pinjam]','$_POST[tgl_kembali]')");
header("Location: daftar_peminjaman.php");
}
?>

<form method="POST">
Nama Siswa:<input name="nama_siswa"><br>
Nama Buku:<input name="nama_buku"><br>
Tanggal Pinjam:<input type="date" name="tgl_pinjam"><br>
Tanggal Kembali:<input type="date" name="tgl_kembali"><br>
<button name="simpan">Simpan</button>
</form>