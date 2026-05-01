<?php
include 'koneksi.php';
session_start();

// Cek apakah yang akses adalah admin
if ($_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit();
}

$id = $_GET['id'];

$query = "DELETE FROM users WHERE id = '$id'";
if (mysqli_query($conn, $query)) {
    echo "<script>alert('User berhasil dihapus!'); window.location='dashboard_admin.php';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($conn);
}
?>