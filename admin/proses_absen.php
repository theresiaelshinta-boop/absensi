<?php
session_start();
include '../config/koneksi.php';

/**
 * PROTEKSI: Sangat Penting!
 * Hanya izinkan proses absen jika yang mengakses adalah Admin yang sah (punya kunci admin_login).
 */
if (!isset($_SESSION['admin_login']) || $_SESSION['role'] !== 'admin') {
    echo "<span style='color:red;'>AKSES DITOLAK: Anda harus login sebagai Admin.</span>";
    exit();
}

if (isset($_GET['nisn'])) {
    // Gunakan mysqli_real_escape_string untuk keamanan dari SQL Injection
    $nisn = mysqli_real_escape_string($conn, $_GET['nisn']);
    
    // Set zona waktu agar jam sesuai (opsional, sesuaikan dengan lokasi kamu)
    date_default_timezone_set('Asia/Jakarta');
    $tgl = date('Y-m-d');
    $jam = date('H:i:s');

    // 1. Cek apakah NISN terdaftar di tabel users
    $siswa = mysqli_query($conn, "SELECT nama FROM users WHERE nisn='$nisn' AND role='siswa'");
    
    if (mysqli_num_rows($siswa) > 0) {
        $d = mysqli_fetch_assoc($siswa);
        $nama = $d['nama'];

        // 2. Cek apakah sudah absen hari ini
        $cek = mysqli_query($conn, "SELECT * FROM absensi WHERE nisn='$nisn' AND tanggal='$tgl'");
        
        if (mysqli_num_rows($cek) == 0) {
            // 3. PROSES INSERT
            $query_insert = "INSERT INTO absensi (nisn, tanggal, jam, status) 
                            VALUES ('$nisn', '$tgl', '$jam', 'Hadir')";
            
            if (mysqli_query($conn, $query_insert)) {
                echo "<span style='color:green;'>✅ BERHASIL: $nama hadir pukul $jam</span>";
            } else {
                echo "<span style='color:red;'>❌ ERROR DATABASE: " . mysqli_error($conn) . "</span>";
            }
        } else {
            echo "<span style='color:orange;'>⚠️ INFO: $nama sudah absen hari ini</span>";
        }
    } else {
        echo "<span style='color:red;'>❌ ERROR: NISN Tidak Terdaftar</span>";
    }
}
?>