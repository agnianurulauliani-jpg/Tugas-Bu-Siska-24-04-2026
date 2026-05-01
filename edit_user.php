<?php
include 'koneksi.php';
session_start();

if ($_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $email = $_POST['email'];
    $role  = $_POST['role'];

    $query = "UPDATE users SET email='$email', role='$role' WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='dashboard_admin.php';</script>";
    }
}
?>

<h2>Edit User</h2>
<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $row['email']; ?>" required><br><br>
    
    <label>Role:</label><br>
    <select name="role">
        <option value="user" <?= $row['role'] == 'user' ? 'selected' : ''; ?>>User</option>
        <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
    </select><br><br>
    
    <button type="submit" name="update">Update Data</button>
    <a href="dashboard_admin.php">Batal</a>
</form>