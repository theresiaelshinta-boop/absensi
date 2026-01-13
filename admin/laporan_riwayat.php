<?php
session_start();
include '../config/koneksi.php';

/**
 * PROTEKSI: Hanya admin yang punya 'admin_login' yang boleh masuk
 */
if (!isset($_SESSION['admin_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Logika Filter
$bulan_pilihan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilihan = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Ambil data absensi seluruh siswa berdasarkan filter
$query_laporan = mysqli_query($conn, "SELECT absensi.*, users.nama 
    FROM absensi 
    JOIN users ON absensi.nisn = users.nisn 
    WHERE MONTH(absensi.tanggal) = '$bulan_pilihan' 
    AND YEAR(absensi.tanggal) = '$tahun_pilihan' 
    ORDER BY absensi.tanggal DESC, absensi.jam DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - SMK IP YAKIN</title>
    <style>
        :root { --bg: #f4f7fa; --white: #ffffff; --primary: #1a1a1a; --text: #2d3436; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: auto; }
        
        /* HEADER DENGAN TOMBOL KEMBALI */
        .header-admin { 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            margin-bottom: 25px;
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
            padding: 10px 18px;
            border-radius: 12px;
            transition: 0.3s;
        }
        .btn-back:hover { background: #e2e6ea; }

        .filter-card {
            background: white; padding: 20px; border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02); margin-bottom: 25px;
        }
        .filter-form { display: flex; gap: 10px; }
        select { flex: 1; padding: 12px; border-radius: 12px; border: 1px solid #eee; outline: none; }
        .btn-filter { background: var(--primary); color: white; border: none; padding: 0 25px; border-radius: 12px; cursor: pointer; font-weight: bold; }

        .table-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #fafafa; padding: 15px; text-align: left; font-size: 12px; color: #9eaab6; text-transform: uppercase; border-bottom: 1px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }
        
        .status-badge { background: #f0fff4; color: #2ecc71; padding: 5px 10px; border-radius: 8px; font-weight: bold; font-size: 11px; }
        .empty { padding: 50px; text-align: center; color: #9eaab6; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-admin">
        <a href="dashboard.php" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali
        </a>
        <h3 style="margin:0;">Laporan Riwayat</h3>
        <div style="width: 100px;"></div> </div>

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
            <button type="submit" class="btn-filter">Filter</button>
        </form>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($query_laporan) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query_laporan)): ?>
                    <tr>
                        <td><b><?= $row['nama'] ?></b></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= $row['jam'] ?> WIB</td>
                        <td><span class="status-badge"><?= $row['status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty">Tidak ada data absensi untuk periode ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>