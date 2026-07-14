<?php
session_start();

// Mengambil koneksi dari folder config
include "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("location:index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM arsip WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data arsip tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Arsip - Sistem Pengarsipan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons untuk Tampilan Elegan -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { margin: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Roboto, sans-serif; }
        
        /* Sidebar Elegan & Modern */
        .sidebar { 
            position: fixed; 
            width: 250px; 
            height: 100vh; 
            background: #111827; 
            color: white; 
            padding: 25px 20px; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar h2 { 
            text-align: center; 
            margin-bottom: 35px; 
            font-weight: 700; 
            font-size: 1.3rem; 
            letter-spacing: 2px;
            color: #f3f4f6;
            border-bottom: 1px solid #374151;
            padding-bottom: 15px;
        }
        .sidebar a { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            color: #9ca3af; 
            text-decoration: none; 
            padding: 12px 15px; 
            margin-bottom: 8px; 
            border-radius: 8px; 
            font-weight: 500;
            transition: all 0.3s ease; 
        }
        .sidebar a i { font-size: 1.2rem; transition: all 0.3s ease; }
        .sidebar a:hover { background: #1f2937; color: #ffffff; }
        .sidebar a:hover i { color: #3b82f6; }
        
        .content { margin-left: 270px; padding: 30px; }
        .detail-container { background: white; padding: 30px; border-radius: 12px; border: 1px solid #dee2e6; }
        .file-preview { width: 100%; height: 600px; border: 1px solid #dee2e6; border-radius: 8px; margin-top: 15px; }
    </style>
</head>

<body>
    <!-- SIDEBAR LEFT ELEGAN -->
    <div class="sidebar">
        <h2>ARSIP DIGITAL</h2>
        <a href="index.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
        <a href="arsip.php"><i class="bi bi-folder-fill"></i> Arsip</a>
        <a href="bsi_tangan.php"><i class="bi bi-wallet2"></i> BSI Tangan</a>
        <a href="bsi_giro.php"><i class="bi bi-bank"></i> BSI Giro</a>
        <a href="kas_kecil.php"><i class="bi bi-journal-bookmark-fill"></i> Kas Kecil</a>
        <a href="bni_giro.php"><i class="bi bi-building-fill"></i> BNI Giro</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <a href="javascript:history.back()" class="btn btn-secondary btn-sm mb-2"><i class="bi bi-arrow-left"></i> Kembali</a>
                <h1 class="fw-bold m-0" style="color: #111827;">Detail Dokumen</h1>
            </div>
        </div>

        <div class="detail-container shadow-sm">
            <div class="row">
                <!-- Informasi Dokumen -->
                <div class="col-md-5 border-end">
                    <table class="table table-borderless fs-5">
                        <tr>
                            <td width="40%" class="fw-bold text-muted">Nama Dokumen</td>
                            <td>: <?php echo isset($data['nama_dokumen']) ? $data['nama_dokumen'] : '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">Nomor Arsip</td>
                            <td>: <?php echo isset($data['nomor_arsip']) ? $data['nomor_arsip'] : (isset($data['no_arsip']) ? $data['no_arsip'] : '-'); ?></td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">Kategori</td>
                            <td>: <span class="badge bg-dark"><?php echo isset($data['kategori']) ? $data['kategori'] : '-'; ?></span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">Tanggal</td>
                            <td>: <?php echo isset($data['tanggal']) ? date('d-m-Y', strtotime($data['tanggal'])) : '-'; ?></td>
                        </tr>
                    </table>
                </div>

                <!-- Preview File Dokumen -->
                <div class="col-md-7 px-4">
                    <h5 class="fw-bold"><i class="bi bi-file-earmark-pdf"></i> Berkas Dokumen</h5>
                    <?php 
                    // Otomatis membaca kolom file/berkas dari struktur database kamu
                    $nama_file = '';
                    if (!empty($data['file'])) { $nama_file = $data['file']; } 
                    elseif (!empty($data['file_arsip'])) { $nama_file = $data['file_arsip']; } 
                    elseif (!empty($data['nama_file'])) { $nama_file = $data['nama_file']; } 
                    elseif (!empty($data['berkas'])) { $nama_file = $data['berkas']; }
                    
                    if (!empty($nama_file)) {
                        // Disesuaikan dengan folder 'upload/' sesuai screenshot kamu
                        $path_lengkap = 'upload/' . $nama_file;
                        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
                        
                        if ($ekstensi == 'pdf') {
                            echo '<iframe src="'.$path_lengkap.'" class="file-preview"></iframe>';
                        } else {
                            echo '<div class="alert alert-info mt-2">Berkas berupa gambar/format lain (.'.$ekstensi.'). Silakan unduh langsung menggunakan tombol di bawah.</div>';
                        }
                        echo '<a href="'.$path_lengkap.'" class="btn btn-primary mt-3 d-inline-flex align-items-center gap-2" download><i class="bi bi-download"></i> Unduh File</a>';
                    } else {
                        echo '<div class="alert alert-warning mt-2">Tidak ada berkas fisik yang terunggah pada arsip ini.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>