<?php
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.php");
    exit();
}
?>
<h2>Daftar Peminjaman</h2>
<table border="1">
<tr>
    <th>Nama Siswa</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
</tr>

<?php
$data = mysqli_query($conn,"
SELECT peminjaman.*, users.nama, buku.judul
FROM peminjaman
JOIN users ON peminjaman.user_id = users.id
JOIN buku ON peminjaman.buku_id = buku.id
");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['judul']; ?></td>
    <td><?= $d['tgl_pinjam']; ?></td>
    <td><?= $d['tgl_kembali']; ?></td>
    <td><?= $d['status']; ?></td>
</tr>
<?php } ?>

</table>