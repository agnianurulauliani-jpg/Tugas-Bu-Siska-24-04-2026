<?php
include 'koneksi.php';
session_start();

if ($_SESSION['role'] != 'admin') { header("Location: login_admin.php"); exit(); }

$id = $_GET['id'];
// Ambil data lama untuk ditampilkan di form
$data = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id_daftar = '$id'");
$row = mysqli_fetch_assoc($data);

// Ambil daftar service untuk dropdown
$layanan = mysqli_query($conn, "SELECT * FROM service");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pendaftaran</title>
</head>
<body>
    <h2>Edit Data Pendaftaran</h2>
    <form action="update_pendaftaran.php" method="POST">
        <!-- Hidden ID agar sistem tahu data mana yang diupdate -->
        <input type="hidden" name="id_daftar" value="<?= $row['id_daftar']; ?>">

        <label>Nama Pelanggan:</label><br>
        <input type="text" name="nama" value="<?= $row['nama_pelanggan']; ?>" required><br><br>

        <label>No. HP:</label><br>
        <input type="text" name="no_hp" value="<?= $row['no_hp']; ?>" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat"><?= $row['alamat']; ?></textarea><br><br>

        <label>Jenis Service:</label><br>
        <select name="id_service">
            <?php while($s = mysqli_fetch_assoc($layanan)): ?>
                <option value="<?= $s['id_service']; ?>" <?= $s['id_service'] == $row['id_service'] ? 'selected' : ''; ?>>
                    <?= $s['nama_service']; ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Status Servis:</label><br>
        <select name="status">
            <option value="Menunggu" <?= $row['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
            <option value="Proses" <?= $row['status'] == 'Proses' ? 'selected' : ''; ?>>Proses</option>
            <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
        </select><br><br>

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="dashboard_admin.php">Batal</a>
    </form>
</body>
</html>