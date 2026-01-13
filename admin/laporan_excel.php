<?php
session_start();
include '../config/koneksi.php';

// Proteksi: Hanya admin yang bisa download laporan
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// 1. Perintah untuk memberi tahu browser bahwa ini adalah file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Absensi_SMKIPYAKIN.xls");

// 2. Ambil data absensi (digabung dengan tabel users untuk mendapatkan nama siswa)
$query = mysqli_query($conn, "SELECT absensi.*, users.nama 
                              FROM absensi 
                              JOIN users ON absensi.nisn = users.nisn 
                              ORDER BY absensi.tanggal DESC, absensi.jam DESC");
?>

<center>
    <h2>LAPORAN KEHADIRAN SISWA</h2>
    <h3>SMK IP YAKIN JAKARTA</h3>
</center>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Tanggal</th>
            <th>NISN</th>
            <th>Nama Siswa</th>
            <th>Jam Masuk</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        if(mysqli_num_rows($query) > 0) {
            while($data = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td style="text-align: center;"><?php echo $no++; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($data['tanggal'])); ?></td>
                    <td>'<?php echo $data['nisn']; ?></td> <td><?php echo $data['nama']; ?></td>
                    <td style="text-align: center;"><?php echo $data['jam']; ?></td>
                    <td style="text-align: center;"><?php echo $data['status']; ?></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='6' style='text-align: center;'>Tidak ada data absensi.</td></tr>";
        }
        ?>
    </tbody>
</table>