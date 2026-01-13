<?php
session_start();
include '../config/koneksi.php';

/**
 * PROTEKSI: Pastikan hanya Admin yang bisa akses.
 * Kita mengecek variabel unik 'admin_login' yang dibuat saat login.
 */
if (!isset($_SESSION['admin_login']) || $_SESSION['role'] !== 'admin') {
    // Jika tidak valid, lempar ke halaman login
    header("Location: ../index.php");
    exit();
}

// Ambil waktu hari ini
$tgl_hari_ini = date('Y-m-d');

// Statistik
// 1. Total Seluruh Siswa
$query_siswa = mysqli_query($conn, "SELECT nisn FROM users WHERE role='siswa'");
$total_siswa = mysqli_num_rows($query_siswa);

// 2. Total Siswa Hadir Hari Ini
$query_hadir_count = mysqli_query($conn, "SELECT id FROM absensi WHERE tanggal = '$tgl_hari_ini'");
$hadir_count = mysqli_num_rows($query_hadir_count);

// 3. Total Siswa Belum Absen
$tidak_hadir_count = $total_siswa - $hadir_count;

/**
 * DATA TABEL
 */
$query_hadir = mysqli_query($conn, "SELECT users.nama, absensi.jam FROM absensi JOIN users ON absensi.nisn = users.nisn WHERE absensi.tanggal = '$tgl_hari_ini' ORDER BY absensi.jam DESC LIMIT 5");

$query_belum = mysqli_query($conn, "SELECT nama FROM users WHERE role = 'siswa' AND nisn NOT IN (SELECT nisn FROM absensi WHERE tanggal = '$tgl_hari_ini') ORDER BY nama ASC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMK IP YAKIN</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f7fa; margin: 0; padding: 20px; color: #2d3436; }
        .container { max-width: 1000px; margin: auto; }
        
        /* HEADER SECTION */
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background: white; 
            padding: 20px 30px; 
            border-radius: 20px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            margin-bottom: 25px;
        }

        /* BUTTONS */
        .btn-group { display: flex; gap: 10px; align-items: center; }
        .btn { 
            padding: 12px 20px; 
            border-radius: 12px; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: bold; 
            transition: 0.3s;
            display: inline-block;
        }
        .btn-riwayat { background: #ffffff; color: #1a1a1a; border: 2px solid #1a1a1a; }
        .btn-riwayat:hover { background: #1a1a1a; color: white; }
        .btn-scan { background: #1a1a1a; color: white; border: 2px solid #1a1a1a; }
        .btn-scan:hover { opacity: 0.8; }
        
        /* STATS CARD */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; padding: 20px; border-radius: 20px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .stat-card h4 { margin: 0; color: #9eaab6; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card h2 { margin: 10px 0 0 0; font-size: 32px; }

        /* TABLES */
        .main-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .content-card { background: white; padding: 25px; border-radius: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td { padding: 15px 10px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }
        
        .logout { color: #e74c3c; text-decoration: none; font-weight: bold; font-size: 14px; margin-left: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2 style="margin:0;">Dashboard Admin</h2>
            <p style="color:#9eaab6; margin:5px 0 0 0;">Hari ini: <b><?= date('d M Y') ?></b></p>
        </div>
        
        <div class="btn-group">
            <a href="laporan_riwayat.php" class="btn btn-riwayat">📊 Riwayat Lengkap</a>
            <a href="scan.php" class="btn btn-scan">📷 Scan QR</a>
            <a href="../logout.php" class="logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Siswa</h4>
            <h2><?= $total_siswa ?></h2>
        </div>
        <div class="stat-card">
            <h4>Sudah Absen</h4>
            <h2 style="color:#2ecc71;"><?= $hadir_count ?></h2>
        </div>
        <div class="stat-card">
            <h4>Belum Absen</h4>
            <h2 style="color:#e74c3c;"><?= $tidak_hadir_count ?></h2>
        </div>
    </div>

    <div class="main-grid">
        <div class="content-card">
            <h3 style="margin:0;">Siswa Hadir Hari Ini</h3>
            <table>
                <?php if(mysqli_num_rows($query_hadir) > 0): ?>
                    <?php while($h = mysqli_fetch_assoc($query_hadir)): ?>
                    <tr>
                        <td><b><?= $h['nama'] ?></b></td>
                        <td style="text-align:right; color:#2ecc71; font-weight:bold;"><?= $h['jam'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td style="text-align:center; color:#9eaab6;">Belum ada data hadir hari ini.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="content-card">
            <h3 style="margin:0;">Siswa Belum Scan</h3>
            <table>
                <?php if(mysqli_num_rows($query_belum) > 0): ?>
                    <?php while($th = mysqli_fetch_assoc($query_belum)): ?>
                    <tr>
                        <td><?= $th['nama'] ?></td>
                        <td style="text-align:right; color:#e74c3c; font-size:12px;">Belum Absen</td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td style="text-align:center; color:#2ecc71;">Semua siswa sudah absen!</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>