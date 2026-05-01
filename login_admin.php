<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Debugging: Cek apakah input masuk ke PHP
    // echo "Mencoba login dengan: " . $email . " dan " . $password; 

    // Query sederhana tanpa hash dulu untuk tes
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'";
    $result = mysqli_query($conn, $query);

    // Cek apakah ada data yang cocok
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = $data['role'];
        
        header("Location: dashboard_admin.php");
        exit();
    } else {
        // Jika gagal, tampilkan pesan error yang lebih detail
        echo "<script>alert('Gagal! Data tidak ditemukan di database. Pastikan email, password, dan role Admin sudah benar.');</script>";
    }
}
?>

<form method="POST">
    <h2>Login Admin</h2>
    <input type="email" name="email" placeholder="Email Admin" required><br><br>
    <input type="password" name="password" placeholder="Password Admin" required><br><br>
    <button type="submit" name="login">Login</button>
</form>