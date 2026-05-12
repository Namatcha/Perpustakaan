<?php
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.php");
    exit();
}
?>

<h2>Dashboard Admin - Data Buku</h2>

<a href="add_buku.php">Tambah Buku</a>
<a href="daftar_peminjaman.php">Daftar Peminjaman</a>
<a href="logout.php">Logout</a>

<table border="1">
<tr>
<th>Judul</th>
<th>Penulis</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM buku");
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?= $d['judul']; ?></td>
<td><?= $d['penulis']; ?></td>
<td><?= $d['stok']; ?></td>
<td>
<a href="edit_buku.php?id=<?= $d['id']; ?>">Edit</a>
<a href="delete_buku.php?id=<?= $d['id']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>