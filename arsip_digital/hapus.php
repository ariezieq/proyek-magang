<?php
include "config/koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama file terlebih dahulu untuk dihapus dari folder upload
    $query_file = "SELECT nama_file FROM dokumen WHERE id = '$id'";
    $data_file = mysqli_query($koneksi, $query_file);
    $hasil = mysqli_fetch_array($data_file);
    $nama_file = $hasil['nama_file'];

    // 2. Hapus file fisik di folder upload
    if (file_exists("upload/" . $nama_file)) {
        unlink("upload/" . $nama_file);
    }

    // 3. Hapus data dari database
    $query_hapus = "DELETE FROM dokumen WHERE id = '$id'";
    $hapus = mysqli_query($koneksi, $query_hapus);

    if ($hapus) {
        echo "<script>
                alert('Dokumen berhasil dihapus!');
                window.location='arsip.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus dokumen.');
                window.location='arsip.php';
              </script>";
    }
}
?>