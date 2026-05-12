<?php
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='siswa'){
    header("Location: login.php");
    exit();
}
?>

<h2>Riwayat Peminjaman</h2>
<table border="1">
<tr>
    <th>Nama Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"
SELECT peminjaman.*, buku.judul
FROM peminjaman
JOIN buku ON peminjaman.buku_id = buku.id
WHERE peminjaman.user_id='".$_SESSION['id']."'
");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['judul']; ?></td>
    <td><?= $d['tgl_pinjam']; ?></td>
    <td><?= $d['tgl_kembali']; ?></td>
    <td><?= $d['status']; ?></td>
    <td>
        <?php if($d['status']=='Dipinjam'){ ?>
            <a href="kembali.php?id=<?= $d['id']; ?>">Kembalikan</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>