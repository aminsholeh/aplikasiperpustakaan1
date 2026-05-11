<?php
session_start();

include "koneksi.php";

$username = $_POST['user'];
$password = $_POST['pass'];

$ambildata = mysqli_query($conn,"SELECT * FROM tbl_petugas
    WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($ambildata);
if($cek>0){
    $_SESSION['username']= $username;
    $_SESSION['status']= 'login';
    header("Location: admin/index.php");
}else{
    header("Location: index.php?pesan=gagal");
}
?>