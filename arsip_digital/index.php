<?php
session_start();

// Jalur koneksi database kamu
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit;
}

// Mengambil total jumlah arsip untuk ditampilkan di Dashboard
$query_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM arsip");
$data_total = mysqli_fetch_assoc($query_total);
$total_arsip = $data_total['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Pengarsipan Digital</title>
    <!-- Framework CSS & Ikon Premium -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body { margin: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Roboto, sans-serif; }
        
        /* Style Sidebar Elegan (Slate Dark) */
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
        
        /* Area Konten Utama */
        .content { margin-left: 270px; padding: 30px; }
        .welcome-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #dee2e6; }
        .stat-card { background: #1f2937; color: white; padding: 25px; border-radius: 12px; border: none; }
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold m-0" style="color: #111827;">Dashboard Utama</h1>
                <small class="text-muted">KOPPEG Samaratu</small>
            </div>
            <a href="logout.php" class="btn btn-danger d-flex align-items-center gap-2"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <div class="row g-4">
            <!-- Selamat Datang -->
            <div class="col-md-8">
                <div class="welcome-card shadow-sm h-100 d-flex flex-column justify-content-center">
                    <h3 class="fw-bold text-dark">Selamat Datang, <?= $_SESSION['username']; ?>! 👋</h3>
                    <p class="text-muted m-0">Silakan gunakan menu di sebelah kiri untuk mengelola, mencari, dan melihat berkas arsip digital dengan cepat dan efisien.</p>
                </div>
            </div>
            
            <!-- Statistik Singkat -->
            <div class="col-md-4">
                <div class="stat-card shadow-sm h-100 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-semibold uppercase small d-block mb-1">TOTAL DOKUMEN ARSIP</span>
                        <h2 class="fw-bold m-0 fs-1"><?= $total_arsip; ?></h2>
                    </div>
                    <div class="fs-1 text-secondary opacity-50"><i class="bi bi-files"></i></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>