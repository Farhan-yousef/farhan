<?php
include '../config/koneksi.php';

mysqli_query($conn,"INSERT INTO peminjaman VALUES('','$_POST[anggota]','$_POST[buku]','$_POST[tgl]',NULL,'dipinjam')");
header("Location: ../pages/peminjaman.php");