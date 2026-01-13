<?php
session_start();
include 'config/koneksi.php';

/**
 * PROTEKSI: Cek apakah user sudah login.
 * Menggunakan pengecekan kunci unik (admin_login / siswa_login)
 */
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin' && isset($_SESSION['admin_login'])) {
        header("Location: admin/dashboard.php");
        exit();
    } else if ($_SESSION['role'] === 'siswa' && isset($_SESSION['siswa_login'])) {
        header("Location: siswa/profile.php");
        exit();
    }
}

$error = "";
if (isset($_POST['login'])) {
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE nisn='$nisn'");
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        
        // Verifikasi password dengan Hash
        if (password_verify($password, $data['password'])) {
            // Data Sesi Umum
            $_SESSION['nisn'] = $data['nisn'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['nama'] = $data['nama'];

            // Pembuatan Kunci Unik Pembeda
            if ($data['role'] === 'admin') {
                $_SESSION['admin_login'] = true;
                header("Location: admin/dashboard.php");
            } else {
                $_SESSION['siswa_login'] = true;
                header("Location: siswa/profile.php");
            }
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "NISN tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Absensi - SMK IP YAKIN</title>
    <style>
        :root { --primary: #1a1a1a; --bg: #f4f7fa; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        
        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 25px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            width: 100%; 
            max-width: 350px; 
            text-align: center; 
        }

        .logo-sekolah { width: 80px; height: auto; margin-bottom: 15px; }
        h2 { margin: 0; font-size: 22px; color: var(--primary); }
        p { color: #9eaab6; font-size: 14px; margin: 5px 0 25px 0; }
        
        input { 
            width: 100%; 
            padding: 12px 15px; 
            margin-bottom: 15px; 
            border: 1px solid #eee; 
            border-radius: 12px; 
            box-sizing: border-box; 
            outline: none; 
            font-size: 14px; 
        }
        input:focus { border-color: var(--primary); }

        /* Container Password */
        .password-wrapper { position: relative; width: 100%; }
        .toggle-password { 
            position: absolute; 
            right: 15px; 
            top: 50%; 
            transform: translateY(-80%); 
            cursor: pointer; 
            font-size: 18px; 
            user-select: none;
            color: #9eaab6;
        }

        button { 
            width: 100%; 
            padding: 12px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px; 
            margin-top: 5px; 
        }

        .error-msg { 
            background: #fff5f5; 
            color: #e74c3c; 
            font-size: 13px; 
            padding: 10px; 
            border-radius: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #fed7d7;
        }

        /* Styling Tombol Daftar */
        .register-link {
            margin-top: 25px;
            font-size: 13px;
            color: #9eaab6;
            border-top: 1px solid #f0f0f0;
            padding-top: 20px;
        }
        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <img src="assets/logo.png" alt="Logo SMK IP YAKIN" class="logo-sekolah">
    
    <h2>SMK IP YAKIN</h2>
    <p>Sistem Absensi Digital</p>

    <?php if($error): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nisn" placeholder="NISN Siswa / Username Admin" required>
        
        <div class="password-wrapper">
            <input type="password" name="password" id="passInput" placeholder="Password" required>
            <span class="toggle-password" id="eyeBtn">👁️</span>
        </div>

        <button type="submit" name="login">Masuk Sekarang</button>
    </form>

    <div class="register-link">
        Belum punya akun siswa? <br>
        <a href="registrasi.php">Daftar Akun Baru</a>
    </div>
</div>

<script>
    const passInput = document.getElementById('passInput');
    const eyeBtn = document.getElementById('eyeBtn');

    eyeBtn.addEventListener('click', function() {
        const isPassword = passInput.getAttribute('type') === 'password';
        passInput.setAttribute('type', isPassword ? 'text' : 'password');
        this.innerText = isPassword ? '🙈' : '👁️';
    });
</script>

</body>
</html>