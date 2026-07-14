<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama_dokumen = mysqli_real_escape_string($koneksi, $_POST['nama_dokumen']);
    $kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    
    $file_name    = $_FILES['file_dokumen']['name'];
    $file_tmp     = $_FILES['file_dokumen']['tmp_name'];
    
    $acak           = rand(1111, 9999);
    $nama_file_baru = $acak . "_" . $file_name;
    $folder       = "upload/";

    if (move_uploaded_file($file_tmp, $folder . $nama_file_baru)) {
        
        // ========================================================
        // DETEKSI OTOMATIS SEMUA NAMA KOLOM DI DATABASE KAMU
        // ========================================================
        $kolom_file = "";
        $kolom_tanggal = "";
        
        $ambil_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM arsip");
        while ($row = mysqli_fetch_array($ambil_kolom)) {
            $nama_kolom = strtolower($row['Field']);
            
            // 1. Deteksi kolom untuk File
            if (strpos($nama_kolom, 'file') !== false) {
                $kolom_file = $row['Field'];
            }
            
            // 2. Deteksi kolom untuk Tanggal
            if (strpos($nama_kolom, 'tang') !== false || strpos($nama_kolom, 'tgl') !== false || strpos($nama_kolom, 'date') !== false) {
                $kolom_tanggal = $row['Field'];
            }
        }
        
        // Pengaman jika deteksi otomatisnya tidak terbaca
        if (empty($kolom_file)) { $kolom_file = "nama_file"; }
        if (empty($kolom_tanggal)) { $kolom_tanggal = "tanggal"; }
        // ========================================================

        // Eksekusi Query menggunakan nama kolom hasil deteksi otomatis
        $query = "INSERT INTO arsip (nama_dokumen, kategori, $kolom_file, $kolom_tanggal) 
                  VALUES ('$nama_dokumen', '$kategori', '$nama_file_baru', NOW())";
        
        $simpan = mysqli_query($koneksi, $query);

        if ($simpan) {
            echo "<script>alert('Dokumen berhasil disimpan!'); window.location.href='arsip.php';</script>";
        } else {
            echo "Gagal menyimpan data ke database: " . mysqli_error($koneksi);
        }

    } else {
        echo "Gagal mengunggah file fisik ke folder upload. Pastikan folder bernama 'upload' sudah dibuat.";
    }
} else {
    header("location:arsip.php");
}
?>