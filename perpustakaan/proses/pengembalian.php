<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM peminjaman WHERE id=$id"));

$tgl_kembali = date('Y-m-d');
$telat = (strtotime($tgl_kembali) - strtotime($data['tanggal_pinjam']))/86400;

$denda = ($telat > 7) ? ($telat-7)*1000 : 0;

mysqli_query($conn,"UPDATE peminjaman SET status='kembali', tanggal_kembali='$tgl_kembali' WHERE id=$id");

echo "Denda: Rp $denda <br><a href='../pages/pengembalian.php'>Kembali</a>";