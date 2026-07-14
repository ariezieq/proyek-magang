<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "arsip_digital";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal!");
}

?>