<?php include 'header.php'; include '../config/koneksi.php'; ?>

<h3 class="mb-4">Dashboard</h3>

<?php
$buku = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM buku"));
$anggota = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM anggota"));
$pinjam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'"));
?>

<!-- STATISTIK -->
<div class="row mb-4">

<div class="col-md-4">
<div class="card text-white bg-primary">
<div class="card-body">
<h5>Total Buku</h5>
<h3><?= $buku['total'] ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-success">
<div class="card-body">
<h5>Total Anggota</h5>
<h3><?= $anggota['total'] ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-warning">
<div class="card-body">
<h5>Dipinjam</h5>
<h3><?= $pinjam['total'] ?></h3>
</div>
</div>
</div>

</div>

<!-- MENU CEPAT -->
<div class="row">

<div class="col-md-4 mb-3">
<a href="buku.php" class="text-decoration-none">
<div class="card text-center shadow">
<div class="card-body">
<h5>📚 Data Buku</h5>
<p>Kelola buku</p>
</div>
</div>
</a>
</div>

<div class="col-md-4 mb-3">
<a href="anggota.php" class="text-decoration-none">
<div class="card text-center shadow">
<div class="card-body">
<h5>👥 Anggota</h5>
<p>Kelola anggota</p>
</div>
</div>
</a>
</div>

<div class="col-md-4 mb-3">
<a href="peminjaman.php" class="text-decoration-none">
<div class="card text-center shadow">
<div class="card-body">
<h5>📥 Peminjaman</h5>
<p>Pinjam buku</p>
</div>
</div>
</a>
</div>

<div class="col-md-4 mb-3">
<a href="pengembalian.php" class="text-decoration-none">
<div class="card text-center shadow">
<div class="card-body">
<h5>📤 Pengembalian</h5>
<p>Kembalikan buku</p>
</div>
</div>
</a>
</div>

<div class="col-md-4 mb-3">
<a href="laporan.php" class="text-decoration-none">
<div class="card text-center shadow">
<div class="card-body">
<h5>📊 Laporan</h5>
<p>Lihat laporan</p>
</div>
</div>
</a>
</div>

</div>

<?php include 'footer.php'; ?>