<?php
include 'koneksi.php';

$email = "admin@bengkel.com";
$password_plain = "admin123"; // Gantilah ini dengan password mau kamu
$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
$role = "admin";

$query = "INSERT INTO users (email, password, role) VALUES ('$email', '$password_hashed', '$role')";

if (mysqli_query($conn, $query)) {
    echo "Akun Admin Berhasil Dibuat!<br>";
    echo "Email: $email<br>";
    echo "Password: $password_plain";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>