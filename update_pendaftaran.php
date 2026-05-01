<?php
include 'koneksi.php';
session_start();

if ($_SESSION['role'] != 'admin') { header("Location: login_admin.php"); exit(); }

if (isset($_POST['update'])) {
    $id_daftar = $_POST['id_daftar'];
    $nama      = $_POST['nama'];
    $no_hp     = $_POST['no_hp'];
    $alamat    = $_POST['alamat'];
    $id_service = $_POST['id_service'];
    $status    = $_POST['status'];

    $query = "UPDATE pendaftaran SET 
                nama_pelanggan = '$nama', 
                no_hp = '$no_hp', 
                alamat = '$alamat', 
                id_service = '$id_service', 
                status = '$status' 
              WHERE id_daftar = '$id_daftar'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='dashboard_admin.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>