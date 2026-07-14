<?php
session_start();

// Menghapus semua session login
$_SESSION = array();
session_unset();
session_destroy();

// Mengembalikan user ke halaman login setelah keluar
header("Location: login.php");
exit;
?>