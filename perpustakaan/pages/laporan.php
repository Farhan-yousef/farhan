<?php include 'header.php'; include '../config/koneksi.php'; ?>

<h3>Laporan</h3>

<table class="table">
<tr><th>Anggota</th><th>Buku</th><th>Status</th></tr>

<?php
$q = mysqli_query($conn,"
SELECT anggota.nama, buku.judul, peminjaman.status
FROM peminjaman
JOIN anggota ON peminjaman.id_anggota=anggota.id
JOIN buku ON peminjaman.id_buku=buku.id
");

while($d=mysqli_fetch_assoc($q)){
echo "<tr><td>$d[nama]</td><td>$d[judul]</td><td>$d[status]</td></tr>";
}
?>

</table>

<?php include 'footer.php'; ?>