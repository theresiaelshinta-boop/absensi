<?php
session_start();
include '../config/koneksi.php';

/**
 * PROTEKSI: Pastikan hanya siswa yang login yang bisa akses
 */
if (!isset($_SESSION['siswa_login']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit();
}

$nisn_login = $_SESSION['nisn'];

// Ambil data siswa
$query_siswa = mysqli_query($conn, "SELECT * FROM users WHERE nisn='$nisn_login'");
$data_siswa = mysqli_fetch_assoc($query_siswa);

// Ambil 3 riwayat terakhir
$query_absen = mysqli_query($conn, "SELECT * FROM absensi WHERE nisn='$nisn_login' ORDER BY tanggal DESC, jam DESC LIMIT 3");

// Hitung total hadir
$total_hadir_query = mysqli_query($conn, "SELECT * FROM absensi WHERE nisn='$nisn_login'");
$total_hadir = mysqli_num_rows($total_hadir_query);

$qrcode_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . $nisn_login;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa - SMK IP YAKIN</title>
    <style>
        :root { --bg: #f4f7fa; --white: #ffffff; --primary: #1a1a1a; --text: #2d3436; --accent: #3498db; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; padding: 20px; color: var(--text); }
        .container { max-width: 450px; margin: auto; }
        
        /* Card Utama */
        .card { background: var(--white); padding: 30px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 20px; text-align: center; }
        .qr-box { background: white; padding: 12px; border: 1px solid #f0f0f0; display: inline-block; border-radius: 20px; margin: 15px 0; }
        .qr-box img { width: 160px; height: 160px; }
        
        /* Riwayat Section */
        .history-card { background: white; padding: 20px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .flex-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        
        .btn-view-all { 
            background: #f0f4f8; color: var(--accent); padding: 8px 14px; 
            border-radius: 10px; text-decoration: none; font-size: 12px; font-weight: bold; 
        }

        /* List Riwayat Berupa Link */
        .history-list { display: flex; flex-direction: column; gap: 5px; }
        .history-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 15px; 
            text-decoration: none; 
            color: inherit; 
            border-radius: 15px;
            transition: 0.2s;
            border-bottom: 1px solid #f8f9fa;
        }
        .history-item:hover { background: #f8f9fa; }
        .history-item:last-child { border-bottom: none; }

        .badge { background: #e6fffa; color: #38b2ac; padding: 5px 12px; border-radius: 10px; font-weight: bold; font-size: 11px; }
        
        .btn-logout { display: block; text-align: center; margin-top: 25px; color: #fab1a0; text-decoration: none; font-size: 13px; font-weight: 500; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <p style="font-size: 11px; color: #9eaab6; margin: 0; letter-spacing: 1px;">KARTU DIGITAL SISWA</p>
        <div class="qr-box">
            <img src="<?= $qrcode_url ?>" alt="QR Code">
        </div>
        <h2 style="margin: 5px 0; font-size: 20px;"><?= $data_siswa['nama'] ?></h2>
        <p style="color: #9eaab6; margin: 0; font-size: 14px;">NISN: <?= $data_siswa['nisn'] ?></p>
        
        <div style="margin-top: 20px; background: #f0fff4; color: #2ecc71; padding: 8px 20px; border-radius: 50px; display: inline-block; font-size: 12px; font-weight: bold;">
            ✅ <?= $total_hadir ?> Hari Hadir
        </div>
    </div>

    <div class="history-card">
        <div class="flex-header">
            <h4 style="margin:0; font-size: 16px;">Riwayat Terakhir</h4>
            <a href="riwayat.php" class="btn-view-all">Lihat Semua</a>
        </div>
        
        <div class="history-list">
            <?php if(mysqli_num_rows($query_absen) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query_absen)): ?>
                <a href="riwayat.php?bulan=<?= date('m', strtotime($row['tanggal'])) ?>&tahun=<?= date('Y', strtotime($row['tanggal'])) ?>" class="history-item">
                    <div>
                        <b style="font-size: 14px; display: block;"><?= date('d M Y', strtotime($row['tanggal'])) ?></b>
                        <small style="color:#9eaab6"><?= $row['jam'] ?> WIB</small>
                    </div>
                    <span class="badge"><?= $row['status'] ?></span>
                </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; color: #9eaab6; padding: 30px 0; font-size: 14px;">Belum ada riwayat absen.</div>
            <?php endif; ?>
        </div>
    </div>

    <a href="../logout.php" class="btn-logout" onclick="return confirm('Keluar dari akun?')">Log Out dari Aplikasi</a>
</div>

</body>
</html>