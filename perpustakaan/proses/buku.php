<?php
include '../config/koneksi.php';

mysqli_query($conn,"INSERT INTO buku VALUES('','$_POST[judul]','$_POST[penulis]','$_POST[tahun]')");
header("Location: ../pages/buku.php");