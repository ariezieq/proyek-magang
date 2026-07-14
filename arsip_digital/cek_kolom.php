<?php
$koneksi = mysqli_connect("localhost", "root", "", "arsip_digital");
$hasil = mysqli_query($koneksi, "SHOW COLUMNS FROM arsip");
echo "<h3>Nama kolom di tabel database kamu:</h3><ul>";
while($row = mysqli_fetch_assoc($hasil)){
    echo "<li><strong>" . $row['Field'] . "</strong></li>";
}
echo "</ul>";
?>