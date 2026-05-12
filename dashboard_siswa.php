<?php
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='siswa'){
    header("Location: login.php");
    exit();
}
?>

<h2>Dashboard Siswa</h2>

<a href="riwayat_peminjaman.php">Riwayat</a>  d
<a href="logout.php">Logout</a>

<br><br>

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

    <?php if($d['stok'] > 0){ ?>
        <a href="pinjam.php?id=<?= $d['id']; ?>">Pinjam</a>
    <?php } else { ?>
        Habis
    <?php } ?>

    </td>
</tr>
<?php } ?>

</table>