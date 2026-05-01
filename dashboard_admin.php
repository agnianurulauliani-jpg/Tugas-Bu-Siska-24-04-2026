<?php
include 'koneksi.php';
session_start();
if ($_SESSION['role'] != 'admin') { header("Location: login_admin.php"); }

// Join 3 tabel supaya admin bisa lihat Nama User, Email, dan Jenis Servisnya
$query = "SELECT pendaftaran.*, users.email, service.nama_service 
          FROM pendaftaran 
          JOIN users ON pendaftaran.id_user = users.id
          JOIN service ON pendaftaran.id_service = service.id_service";
$result = mysqli_query($conn, $query);
?>

<h2>Daftar Antrean Servis</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Servis</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['nama_pelanggan']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['nama_service']; ?></td>
        <td><strong><?= $row['status']; ?></strong></td>
        <td>
            <a href="edit_pendaftaran.php?id=<?= $row['id_daftar']; ?>">Update Status</a> | 
            <a href="hapus_pendaftaran.php?id=<?= $row['id_daftar']; ?>">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>