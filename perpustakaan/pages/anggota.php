<?php include 'header.php'; include '../config/koneksi.php'; ?>

<h3>Data Anggota</h3>

<form method="POST" action="../proses/anggota.php">
<input name="nama" class="form-control mb-2" placeholder="Nama">
<textarea name="alamat" class="form-control mb-2"></textarea>
<button class="btn btn-primary">Simpan</button>
</form>

<table class="table mt-3">
<?php
$q = mysqli_query($conn,"SELECT * FROM anggota");
while($d = mysqli_fetch_assoc($q)){
    echo "<tr><td>$d[nama]</td><td>$d[alamat]</td></tr>";
}
?>
</table>

<?php include 'footer.php'; ?>