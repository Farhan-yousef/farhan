<?php include 'header.php'; include '../config/koneksi.php'; ?>

<h3>Peminjaman</h3>

<form method="POST" action="../proses/peminjaman.php">
<select name="anggota" class="form-control mb-2">
<?php
$a = mysqli_query($conn,"SELECT * FROM anggota");
while($d=mysqli_fetch_assoc($a)){
echo "<option value='$d[id]'>$d[nama]</option>";
}
?>
</select>

<select name="buku" class="form-control mb-2">
<?php
$b = mysqli_query($conn,"SELECT * FROM buku");
while($d=mysqli_fetch_assoc($b)){
echo "<option value='$d[id]'>$d[judul]</option>";
}
?>
</select>

<input type="date" name="tgl" class="form-control mb-2">
<button class="btn btn-primary">Pinjam</button>
</form>

<?php include 'footer.php'; ?>