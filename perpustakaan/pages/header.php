<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Perpustakaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="dashboard.php">Perpustakaan</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="dashboard.php">Dashboard</a>
</li>

<li class="nav-item">
<a class="nav-link" href="buku.php">Buku</a>
</li>

<li class="nav-item">
<a class="nav-link" href="anggota.php">Anggota</a>
</li>

<li class="nav-item">
<a class="nav-link" href="peminjaman.php">Peminjaman</a>
</li>

<li class="nav-item">
<a class="nav-link" href="pengembalian.php">Pengembalian</a>
</li>

<li class="nav-item">
<a class="nav-link" href="laporan.php">Laporan</a>
</li>

<li class="nav-item">
<a href="../proses/logout.php" class="btn btn-danger btn-sm ms-3">Logout</a>
</li>

</ul>
</div>
</div>
</nav>

<div class="container mt-4">