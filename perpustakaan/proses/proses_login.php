<?php
session_start();
include '../config/koneksi.php';

$user = $_POST['username'];
$pass = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM user WHERE username='$user' AND password='$pass'");
$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['login'] = true;
    $_SESSION['username'] = $user;
    header("Location: ../index.php");
} else {
    header("Location: ../pages/login.php");
}