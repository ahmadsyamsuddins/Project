<?php

$server = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$koneksi = mysqli_connect($server, $username, $password, $dbname) or die("Koneksi Ke Database Gagal!");
//Untuk Menghubungkan Dengan Database
//Die berfungsi untuk mengetes jika terjadi error
?>