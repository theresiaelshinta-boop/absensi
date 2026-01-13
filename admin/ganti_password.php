<?php
session_start();
include '../config/koneksi.php';

// Proteksi: Hanya role admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$session_nisn = $_SESSION['nisn'];

// Ambil data admin yang sedang login untuk ditampilkan di form
$query_admin = mysqli_query($conn, "SELECT * FROM users WHERE nisn='$session_nisn' AND role='admin'");
$data = mysqli_fetch_assoc($query_admin);

// Proses saat tombol simpan ditekan
if (isset($_POST['simpan_perubahan'])) {
    $nisn_baru = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama']);
    $pass_baru = $_POST['password'];

    // 1. Cek apakah NISN baru sudah dipakai orang lain
    $cek_nisn = mysqli_query($conn, "SELECT * FROM users WHERE nisn='$nisn_baru' AND nisn != '$session_nisn'");
    
    if (mysqli_num_rows($cek_nisn) > 0) {
        echo "<script>alert('Gagal! NISN/Username sudah digunakan orang lain.');</script>";
    } else {
        // 2. Cek apakah admin mengisi password baru atau tidak
        if (!empty($pass_baru)) {
            $pass_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET nisn='$nisn_baru', nama='$nama_baru', password='$pass_hash' WHERE nisn='$session_nisn'";
        } else {
            $update_sql = "UPDATE users SET nisn='$nisn_baru', nama='$nama_baru' WHERE nisn='$session_nisn'";
        }

        if (mysqli_query($conn, $update_sql)) {
            // PENTING: Update session NISN agar login tidak terputus setelah ganti NISN
            $_SESSION['nisn'] = $nisn_baru;
            echo "<script>alert('Profil & Password Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan sistem!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Akun Admin</title>
    <style>
        body { font-family: sans-serif; background: #f4f7fa; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { margin-bottom: 20px; font-size: 22px; color: #333; text-align: center; }
        label { font-size: 13px; font-weight: bold; color: #666; }
        input { width: 100%; padding: 12px; margin: 8px 0 18px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 15px; }
        button { width: 100%; padding: 13px; background: #1a1a1a; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; }
        button:hover { background: #000; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Profil Admin</h2>
    <form method="POST">
        <label>NISN Admin (Username)</label>
        <input type="text" name="nisn" value="<?php echo $data['nisn']; ?>" required>
        
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
        
        <label>Password Baru</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">
        
        <button type="submit" name="simpan_perubahan">Simpan Perubahan</button>
    </form>
    <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
</div>

</body>
</html>