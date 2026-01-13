<?php
// Tidak perlu session_start jika hanya mendaftar, 
// tapi bagus untuk mengecek jika user sudah login.
session_start();
include 'config/koneksi.php';

// Jika sudah login, lempar ke dashboard masing-masing
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') header("Location: admin/dashboard.php");
    else header("Location: siswa/profile.php");
    exit();
}

$pesan = "";
if (isset($_POST['register'])) {
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = $_POST['password'];
    $role = "siswa"; 

    // 1. Cek apakah NISN sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE nisn='$nisn'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "<div class='error'>❌ NISN sudah terdaftar!</div>";
    } else {
        // 2. Hash password (menggunakan DEFAULT sama dengan verify di login)
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // 3. Simpan data
        $insert = mysqli_query($conn, "INSERT INTO users (nisn, nama, password, role) VALUES ('$nisn', '$nama', '$password_hash', '$role')");
        
        if ($insert) {
            $pesan = "<div class='success'>✅ Berhasil daftar! Silakan <a href='index.php'><b>Login di sini</b></a></div>";
        } else {
            $pesan = "<div class='error'>❌ Gagal mendaftar, coba lagi.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SMK IP YAKIN</title>
    <style>
        :root { --primary: #1a1a1a; --bg: #f4f7fa; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        
        .card { 
            background: white; 
            padding: 40px; 
            border-radius: 25px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            width: 100%;
            max-width: 350px; 
            text-align: center; 
        }

        h2 { margin: 0 0 10px 0; color: var(--primary); }
        input { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 1px solid #eee; 
            border-radius: 12px; 
            box-sizing: border-box; 
            outline: none; 
            transition: 0.3s;
        }
        input:focus { border-color: var(--primary); }

        button { 
            width: 100%; 
            padding: 12px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            cursor: pointer; 
            font-weight: bold; 
            margin-top: 10px; 
            font-size: 16px;
        }

        .error { color: #e74c3c; background: #fff5f5; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 13px; border: 1px solid #fed7d7; }
        .success { color: #2ecc71; background: #f0fff4; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 13px; border: 1px solid #c6f6d5; }
        
        .footer-link { margin-top: 20px; font-size: 13px; color: #9eaab6; }
        .footer-link a { color: var(--primary); font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <img src="assets/logo.png" alt="Logo" style="width: 70px; margin-bottom: 15px;">
    <h2>Daftar Akun</h2>
    <p style="color: #9eaab6; font-size: 14px; margin-bottom: 25px;">Lengkapi data diri untuk akses absensi</p>

    <?php echo $pesan; ?>

    <form method="POST">
        <input type="text" name="nisn" placeholder="Masukkan NISN" required autocomplete="off">
        <input type="text" name="nama" placeholder="Nama Lengkap" required autocomplete="off">
        <input type="password" name="password" placeholder="Buat Password" required>
        
        <button type="submit" name="register">Daftar Sekarang</button>
        
        <div class="footer-link">
            Sudah punya akun? <a href="index.php">Login di sini</a>
        </div>
    </form>
</div>

</body>
</html>