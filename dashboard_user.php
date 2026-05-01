<?php
include 'koneksi.php';
session_start();

// Proteksi: Jika belum login atau role-nya bukan user, lempar ke login
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'user') {
    header("Location: register.php"); // Atau ke halaman login user jika ada
    exit();
}

$email_aktif = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pelanggan - Bengkel</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
        .header { border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        .btn-logout { color: white; background: #e74c3c; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h2>Selamat Datang di Bengkel Kami!</h2>
    </div>
    
    <p>Halo, <strong><?php echo $email_aktif; ?></strong></p>
    <p>Ini adalah halaman khusus pelanggan. Di sini Anda bisa melihat status servis kendaraan atau melakukan booking jadwal baru.</p>

    <div style="background: #e1f5fe; padding: 15px; border-radius: 5px; border-left: 5px solid #0288d1;">
        <h4>Informasi Akun:</h4>
        <ul>
            <li>Email: <?= $email_aktif; ?></li>
            <li>Status: Pelanggan Aktif</li>
        </ul>
    </div>

    <a href="#" style="display:block; margin-top:10px; color:#3498db;">> Lihat Riwayat Servis</a>
    <a href="#" style="display:block; margin-top:10px; color:#3498db;">> Booking Jadwal Servis</a>

    <a href="logout.php" class="btn-logout">Keluar / Logout</a>
</div>

</body>
</html>