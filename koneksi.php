<?php
    $server = "localhost"; //Ini alamat database (phpmyadmin)
    $user = "root"; //Ini Username
    $pass = ""; //Ini Password
    $database = "perpuspplg1"; //Nama Database Kalian

    $conn = mysqli_connect($server, $user, $pass, $database);
    if(!$conn) {
        echo "Koneksi Gagal Bro..!!!!";
    }

?>