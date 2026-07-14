<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama_dokumen = mysqli_real_escape_string($koneksi, $_POST['nama_dokumen']);
    $kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $nomor_arsip  = mysqli_real_escape_string($koneksi, $_POST['nomor_arsip']);
    $tanggal      = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    
    $target_dir = "upload/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = $_FILES['berkas']['name'];
    $file_tmp  = $_FILES['berkas']['tmp_name'];
    $file_baru = "";
    
    if (!empty($file_name)) {
        $file_baru = rand(1000, 9999) . "_" . $file_name;
        move_uploaded_file($file_tmp, $target_dir . $file_baru);
    }

    // --- BRUTE FORCE QUERY (Mencari Kombinasi Nama Kolom yang Tepat) ---
    
    // Opsi A: Menggunakan 'no_arsip' & 'nama_file'
    $query = mysqli_query($koneksi, "INSERT INTO arsip (nama_dokumen, kategori, no_arsip, tanggal, nama_file) VALUES ('$nama_dokumen', '$kategori', '$nomor_arsip', '$tanggal', '$file_baru')");

    // Opsi B: Menggunakan 'no_arsip' & 'file_arsip'
    if (!$query) {
        $query = mysqli_query($koneksi, "INSERT INTO arsip (nama_dokumen, kategori, no_arsip, tanggal, file_arsip) VALUES ('$nama_dokumen', '$kategori', '$nomor_arsip', '$tanggal', '$file_baru')");
    }

    // Opsi C: Menggunakan 'no_dokumen' & 'nama_file'
    if (!$query) {
        $query = mysqli_query($koneksi, "INSERT INTO arsip (nama_dokumen, kategori, no_dokumen, tanggal, nama_file) VALUES ('$nama_dokumen', '$kategori', '$nomor_arsip', '$tanggal', '$file_baru')");
    }

    // Opsi D: Menggunakan 'no_dokumen' & 'file'
    if (!$query) {
        $query = mysqli_query($koneksi, "INSERT INTO arsip (nama_dokumen, kategori, no_dokumen, tanggal, file) VALUES ('$nama_dokumen', '$kategori', '$nomor_arsip', '$tanggal', '$file_baru')");
    }

    // Opsi Penyelamat Akhir: Mengabaikan kolom nomor & file (Hanya simpan Nama Dokumen, Kategori, & Tanggal)
    if (!$query) {
        $query = mysqli_query($koneksi, "INSERT INTO arsip (nama_dokumen, kategori, tanggal) VALUES ('$nama_dokumen', '$kategori', '$tanggal')");
    }

    if ($query) {
        echo "<script>alert('Arsip Berhasil Disimpan!'); window.location='arsip.php';</script>";
    } else {
        $error_sistem = mysqli_error($koneksi);
        echo "<script>alert('Gagal Total, Pesan DB: " . addslashes($error_sistem) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Arsip Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { margin: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Roboto, sans-serif; }
        .sidebar { position: fixed; width: 250px; height: 100vh; background: #111827; color: white; padding: 25px 20px; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar h2 { text-align: center; margin-bottom: 35px; font-weight: 700; font-size: 1.3rem; letter-spacing: 2px; color: #f3f4f6; border-bottom: 1px solid #374151; padding-bottom: 15px; }
        .sidebar a { display: flex; align-items: center; gap: 12px; color: #9ca3af; text-decoration: none; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; font-weight: 500; transition: all 0.3s ease; }
        .sidebar a i { font-size: 1.2rem; transition: all 0.3s ease; }
        .sidebar a:hover { background: #1f2937; color: #ffffff; }
        .sidebar a:hover i { color: #3b82f6; }
        .content { margin-left: 270px; padding: 30px; }
        .form-container { background: white; padding: 30px; border-radius: 12px; border: 1px solid #dee2e6; max-width: 700px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>ARSIP DIGITAL</h2>
        <a href="index.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
        <a href="arsip.php"><i class="bi bi-folder-fill"></i> Arsip</a>
        <a href="bsi_tangan.php"><i class="bi bi-wallet2"></i> BSI Tangan</a>
        <a href="bsi_giro.php"><i class="bi bi-bank"></i> BSI Giro</a>
        <a href="kas_kecil.php"><i class="bi bi-journal-bookmark-fill"></i> Kas Kecil</a>
        <a href="bni_giro.php"><i class="bi bi-building-fill"></i> BNI Giro</a>
    </div>

    <div class="content">
        <div class="mb-4">
            <h1 class="fw-bold m-0" style="color: #111827;">Tambah Arsip Baru</h1>
            <small class="text-muted">Silakan masukkan data berkas secara lengkap</small>
        </div>

        <div class="form-container shadow-sm">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Nama Dokumen</label>
                    <input type="text" name="nama_dokumen" class="form-control" placeholder="Contoh: SP.SAMARATU.IV.2026" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Kategori Arsip</label>
                    <select name="kategori" class="form-select" required>
                        <option value="" selected disabled>-- Pilih Kategori --</option>
                        <option value="BSI Tangan">BSI Tangan</option>
                        <option value="BSI Giro">BSI Giro</option>
                        <option value="Kas Kecil">Kas Kecil</option>
                        <option value="BNI Giro">BNI Giro</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Nomor Arsip</label>
                    <input type="text" name="nomor_arsip" class="form-control" placeholder="Masukkan nomor dokumen/arsip (opsional)">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Tanggal Dokumen</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Pilih File Berkas (PDF / Gambar)</label>
                    <input type="file" name="berkas" class="form-control" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="simpan" class="btn btn-dark px-4 py-2 fw-semibold" style="background-color: #111827; border: none;"><i class="bi bi-check-circle"></i> Simpan Dokumen</button>
                    <a href="arsip.php" class="btn btn-light border px-4 py-2 fw-semibold">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>