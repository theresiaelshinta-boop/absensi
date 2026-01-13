<?php
session_start();

/**
 * PROTEKSI: Pastikan hanya admin yang login yang bisa akses
 */
if (!isset($_SESSION['admin_login']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../index.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Absensi - SMK IP YAKIN</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        :root { --bg: #f4f7fa; --white: #ffffff; --primary: #1a1a1a; --accent: #3498db; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; padding: 20px; color: #2d3436; }
        .container { max-width: 500px; margin: auto; }
        
        /* HEADER DENGAN TOMBOL KEMBALI */
        .header-scan { 
            display: flex; 
            align-items: center; 
            background: white;
            padding: 15px 20px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            margin-bottom: 20px;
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
            padding: 10px 15px;
            border-radius: 12px;
            transition: 0.3s;
        }
        .btn-back:hover { background: #e2e6ea; }

        .scan-card { 
            background: white; 
            padding: 25px; 
            border-radius: 25px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
            text-align: center;
        }

        /* CUSTOM STYLE UNTUK ELEMENT SCANNER */
        #reader { 
            width: 100%; 
            border-radius: 20px; 
            overflow: hidden; 
            border: none !important; 
            background: #fafafa;
        }

        /* Merubah Tampilan Tombol Start/Stop Scan */
        #reader button {
            background-color: var(--primary) !important;
            color: white !important;
            border: none !important;
            padding: 12px 20px !important;
            border-radius: 12px !important;
            font-weight: bold !important;
            cursor: pointer !important;
            margin: 10px 5px !important;
            transition: all 0.3s ease !important;
            font-size: 14px !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1) !important;
        }

        #reader button:hover {
            background-color: #333 !important;
            transform: translateY(-2px) !important;
        }

        #reader select {
            padding: 10px !important;
            border-radius: 10px !important;
            border: 1px solid #eee !important;
            margin-bottom: 10px !important;
            outline: none !important;
        }

        #result { 
            margin-top: 25px; 
            font-weight: bold; 
            padding: 15px; 
            border-radius: 15px; 
            background: #f8f9fa; 
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-scan">
        <a href="dashboard.php" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali
        </a>
        <h3 style="margin:0 auto 0 15px;">Kamera Scan</h3>
    </div>

    <div class="scan-card">
        <h2 style="margin: 0 0 5px 0; font-size: 20px;">Scanner QR</h2>
        <p style="color: #9eaab6; font-size: 13px; margin-bottom: 20px;">Arahkan kode QR siswa ke kamera</p>
        
        <div id="reader"></div>
        
        <div id="result">
            <span style="color: #9eaab6;">Menunggu Scan...</span>
        </div>
    </div>
</div>

<audio id="beepAudio">
    <source src="https://assets.mixkit.co/active_storage/sfx/2358/2358-preview.mp3" type="audio/mpeg">
</audio>

<script>
    const beep = document.getElementById("beepAudio");

    function onScanSuccess(decodedText) {
        // Bunyi Bip saat sukses deteksi
        beep.play();

        document.getElementById('result').innerHTML = "<span style='color:var(--accent);'>⌛ Memproses NISN: " + decodedText + "...</span>";

        // Tetap menggunakan kode fetch sebelumnya
        fetch('proses_absen.php?nisn=' + decodedText)
        .then(response => response.text())
        .then(data => {
            document.getElementById('result').innerHTML = data;
            
            setTimeout(() => {
                document.getElementById('result').innerHTML = "<span style='color: #9eaab6;'>Menunggu Scan Berikutnya...</span>";
            }, 4000);
        })
        .catch(err => {
            document.getElementById('result').innerHTML = "<span style='color:red;'>❌ Gagal terhubung ke server</span>";
        });
    }

    let config = { 
        fps: 10, 
        qrbox: { width: 250, height: 250 },
        aspectRatio: 1.0 
    };

    let scanner = new Html5QrcodeScanner("reader", config, false);
    scanner.render(onScanSuccess);
</script>

</body>
</html>