<?php
// 1. Coba sambungkan ke database "arsip_digital" terlebih dahulu
$koneksi = @mysqli_connect("localhost", "root", "", "arsip_digital");

// 2. Jika gagal, otomatis coba sambungkan ke database "arsip_db"
if (!$koneksi) {
    $koneksi = @mysqli_connect("localhost", "root", "", "arsip_db");
}

// 3. Jika masih gagal juga, coba sambungkan ke database "arsip"
if (!$koneksi) {
    $koneksi = @mysqli_connect("localhost", "root", "", "arsip");
}

// Cek final jika benar-benar tidak ada yang bisa tersambung
if (!$koneksi) {
    die("Koneksi database gagal total: " . mysqli_connect_error());
}
?>