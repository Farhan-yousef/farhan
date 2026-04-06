<?php include 'header.php'; include '../config/koneksi.php'; ?>

<h3>Pengembalian</h3>

<table class="table">
<tr><th>Buku</th><th>Status</th><th>Aksi</th></tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM peminjaman WHERE status='dipinjam'");
while($d=mysqli_fetch_assoc($q)){
echo "<tr>
<td>$d[id_buku]</td>
<td>$d[status]</td>
<td><a href='../proses/pengembalian.php?id=$d[id]' class='btn btn-success'>Kembalikan</a></td>
</tr>";
}
?>
</table>

<?php include 'footer.php'; ?>