<?php include 'header.php'; include '../config/koneksi.php'; ?>

<h3>Data Buku</h3>

<form method="POST" action="../proses/buku.php">
<input name="judul" class="form-control mb-2" placeholder="Judul">
<input name="penulis" class="form-control mb-2" placeholder="Penulis">
<input name="tahun" class="form-control mb-2" placeholder="Tahun">
<button class="btn btn-primary">Simpan</button>
</form>

<table class="table mt-3">
<tr><th>Judul</th><th>Penulis</th><th>Tahun</th></tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM buku");
while($d = mysqli_fetch_assoc($q)){
    echo "<tr>
    <td>$d[judul]</td>
    <td>$d[penulis]</td>
    <td>$d[tahun]</td>
    </tr>";
}
?>

</table>

<?php include 'footer.php'; ?>