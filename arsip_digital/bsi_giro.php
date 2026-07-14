<?php
session_start();

// Jalur koneksi yang benar sesuai folder kamu (sejajar)
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Arsip: BSI Giro</title>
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
        .sidebar a:hover i { color: #3b82f6; } /* Ikon berubah biru saat disentuh kursor */
        
        /* Area Konten Utama */
        .content { margin-left: 270px; padding: 30px; }
        .table-container { background: white; padding: 25px; border-radius: 12px; border: 1px solid #dee2e6; }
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
                <h1 class="fw-bold m-0" style="color: #111827;">Data Arsip: BSI Giro</h1>
                <small class="text-muted">KOPPEG Samaratu</small>
            </div>
            <!-- Tombol Logout yang mengarah ke file baru kita -->
            <a href="logout.php" class="btn btn-danger d-flex align-items-center gap-2"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- Wadah Tabel Data -->
        <div class="table-container shadow-sm">
            <h5 class="fw-bold mb-3">Daftar Dokumen BSI Giro</h5>
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Dokumen</th>
                        <th>Nomor Arsip</th>
                        <th>Tanggal</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Mengambil data arsip khusus kategori BSI Giro
                    $query_tabel = mysqli_query($koneksi, "SELECT * FROM arsip WHERE kategori='BSI Giro'");
                    while ($row = mysqli_fetch_assoc($query_tabel)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-semibold text-secondary"><?= $row['nama_dokumen']; ?></td>
                        <td><?= !empty($row['nomor_arsip']) ? $row['nomor_arsip'] : '-'; ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                        <td class="text-center">
                            <!-- Tombol aksi dengan Bootstrap Icons -->
                            <a href="detail_arsip.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm text-white" title="Lihat Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-white" title="Ubah Data"><i class="bi bi-pencil-square"></i></a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus dokumen ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>