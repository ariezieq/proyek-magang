<?php
session_start();
include "koneksi.php";

$pesan_error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Mencari user di tabel 'user'
    $query  = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $proses = mysqli_query($koneksi, $query);
    
    if ($proses && mysqli_num_rows($proses) > 0) {
        $data = mysqli_fetch_array($proses);
        $_SESSION['login']    = true;
        $_SESSION['id_user']  = $data['id']; 
        $_SESSION['username'] = $data['username'];
        
        header("location:index.php");
        exit;
    } else {
        $pesan_error = "Username atau Password salah!";
    }
}

// --- SCAN FORMAT ASLI GAMBAR ---
$gambar_final = "";
$ekstensi = ['png', 'jpg', 'jpeg', 'jfif', 'PNG', 'JPG', 'JPEG', 'JFIF'];
foreach ($ekstensi as $ext) {
    if (file_exists("assets/logo." . $ext)) {
        $gambar_final = "assets/logo." . $ext . "?v=" . time();
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KOPPEG SAMARATU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        body {
            background: #0f142c; /* Warna latar belakang gelap kebiruan sesuai referensi */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .login-card {
            background: #f8fafc; /* Warna card putih bersih agak keabu-abuan lembut */
            padding: 40px 35px;
            border-radius: 24px; /* Kelengkungan sudut kotak */
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 430px;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        /* SUSUNAN HEADER (Logo + Teks Samping) */
        .brand-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 35px;
            margin-top: 10px;
        }

        .logo-container {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .brand-text {
            text-align: left;
        }

        .brand-title {
            font-size: 32px;
            font-weight: 800;
            color: #111827; /* Warna hitam pekat elegan */
            line-height: 1.0;
            margin: 0;
            letter-spacing: -1px;
        }

        .brand-subtitle {
            font-size: 20px;
            font-weight: 700;
            color: #1e40af; /* Biru formal khas KOPPEG */
            line-height: 1.0;
            margin-top: 4px;
            margin-bottom: 0;
            letter-spacing: 0.5px;
        }

        /* TEXT LOGIN TENGAH */
        .login-card h3 {
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
            font-size: 28px;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .login-card .system-desc {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 25px;
            font-weight: 500;
            text-align: center;
        }

        /* INPUT KOLOM FORM */
        .form-control {
            padding: 14px 20px;
            border-radius: 16px; /* Lengkungan lonjong halus pas seperti gambar */
            border: 1px solid #cbd5e1;
            margin-bottom: 16px;
            font-size: 15px;
            background-color: #ffffff;
            color: #111827;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* TOMBOL LOGIN */
        .btn-login {
            background: #151c2e; /* Biru super gelap persis contoh */
            color: white;
            padding: 14px;
            border-radius: 16px;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            border: none;
            margin-top: 8px;
            box-shadow: 0 4px 12px rgba(21, 28, 46, 0.15);
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: #1e293b;
            color: white;
        }
    </style>
</head>
<body>

    <div class="login-card">
        
        <!-- Bagian Atas: Logo & Tulisan Samping -->
        <div class="brand-header">
            <div class="logo-container">
                <img src="<?php echo $gambar_final; ?>" alt="Logo KOPPEG" class="logo-img">
            </div>
            <div class="brand-text">
                <h1 class="brand-title">KOPPEG</h1>
                <h2 class="brand-subtitle">SAMARATU</h2>
            </div>
        </div>

        <!-- Judul Form -->
        <h3>Login</h3>
        <p class="system-desc">Sistem Pengarsipan Digital</p>

        <?php if ($pesan_error != ""): ?>
            <div class="alert alert-danger py-2 small text-center" role="alert">
                <?php echo $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- Form Input -->
        <form action="login.php" method="post">
            <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-login">Login</button>
        </form>
    </div>

</body>
</html>