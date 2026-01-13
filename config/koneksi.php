<?php
$conn = mysqli_connect("localhost", "root", "", "db_absensi");
if (!$conn) { die("Koneksi Gagal: " . mysqli_connect_error()); }
date_default_timezone_set('Asia/Jakarta');
?>