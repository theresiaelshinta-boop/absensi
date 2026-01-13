<?php
session_start();
include '../config/koneksi.php';

// 1. Proteksi: Wajib punya kunci siswa_login
if (!isset($_SESSION['siswa_login']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit();
}

$nisn_login = $_SESSION['nisn'];

// 2. Logika Filter (Bulan dan Tahun)
$bulan_pilihan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilihan = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// 3. Ambil data absensi berdasarkan filter
$query_riwayat = mysqli_query($conn, "SELECT * FROM absensi 
    WHERE nisn='$nisn_login' 
    AND MONTH(tanggal) = '$bulan_pilihan' 
    AND YEAR(tanggal) = '$tahun_pilihan' 
    ORDER BY tanggal DESC, jam DESC");

$total_hadir = mysqli_num_rows($query_riwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi - SMK IP YAKIN</title>
    <style>
        :root { --bg: #f4f7fa; --white: #ffffff; --primary: #1a1a1a; --text: #2d3436; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: auto; }
        
        /* HEADER DENGAN TOMBOL KEMBALI */
        .header { 
            display: flex; 
            align-items: center; 
            margin-bottom: 25px; 
            background: white;
            padding: 15px 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }
        .btn-back { 
            text-decoration: none; 
            color: var(--primary); 
            font-weight: bold; 
            font-size: 14px; 
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0f2f5;
            padding: 8px 15px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-back:hover { background: #e2e6ea; }
        
        .filter-card {
            background: var(--white); padding: 20px; border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.02); margin-bottom: 20px;
        }
        .filter-form { display: flex; gap: 10px; }
        select { flex: 1; padding: 12px; border-radius: 12px; border: 1px solid #eee; outline: none; background: #fff; }
        .btn-filter { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 12px; cursor: pointer; font-weight: bold; }

        .history-card { background: var(--white); border-radius: 25px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #fafafa; padding: 15px; text-align: left; font-size: 12px; color: #9eaab6; text-transform: uppercase; border-bottom: 1px solid #eee; }
        td { padding: 20px 15px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }
        
        .tgl { font-weight: bold; display: block; margin-bottom: 4px; }
        .jam { color: #9eaab6; font-size: 12px; display: block; }
        .status { float: right; background: #f0fff4; color: #2ecc71; padding: 6px 12px; border-radius: 10px; font-weight: bold; font-size: 11px; border: 1px solid #c6f6d5; }
        
        .empty-state { padding: 50px 20px; text-align: center; color: #9eaab6; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <a href="profile.php" class="btn-back">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
        <h3 style="margin:0 auto 0 15px; font-size: 18px;">Riwayat Absensi</h3>
    </div>

    <div class="filter-card">
        <form method="GET" class="filter-form">
            <select name="bulan">
                <?php
                for($m=1; $m<=12; $m++) {
                    $selected = ($m == $bulan_pilihan) ? 'selected' : '';
                    echo "<option value='$m' $selected>".date('F', mktime(0,0,0,$m,1))."</option>";
                }
                ?>
            </select>
            <select name="tahun">
                <?php
                for($y=date('Y'); $y>=2024; $y--) {
                    $selected = ($y == $tahun_pilihan) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn-filter">Cek</button>
        </form>
    </div>

    <div class="history-card">
        <table>
            <thead>
                <tr>
                    <th>Waktu Kehadiran</th>
                    <th style="text-align:right;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($total_hadir > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query_riwayat)): ?>
                    <tr>
                        <td>
                            <span class="tgl"><?php echo date('d F Y', strtotime($row['tanggal'])); ?></span>
                            <span class="jam"><?php echo $row['jam']; ?> WIB</span>
                        </td>
                        <td>
                            <span class="status"><?php echo $row['status']; ?></span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" class="empty-state">
                            <div style="font-size: 40px; margin-bottom: 10px;">📅</div>
                            Tidak ada data absen untuk periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>