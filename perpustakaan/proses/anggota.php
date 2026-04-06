<?php
include '../config/koneksi.php';

mysqli_query($conn,"INSERT INTO anggota VALUES('','$_POST[nama]','$_POST[alamat]')");
header("Location: ../pages/anggota.php");