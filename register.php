<?php
include 'koneksi.php';
session_start();

// Ambil data dari tabel service untuk dropdown
$layanan = mysqli_query($conn, "SELECT * FROM service");

if (isset($_POST['daftar'])) {
    $email = $_POST['email'];
    $password = $_POST['password']; // Jika pakai simple mode, tidak perlu hash
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_hp'];
    $id_service = $_POST['id_service'];

    // 1. Simpan ke tabel users dulu
    $query_user = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', 'user')";
    if (mysqli_query($conn, $query_user)) {
        $id_user_baru = mysqli_insert_id($conn); // Ambil ID yang baru saja dibuat

        // 2. Simpan ke tabel pendaftaran
        $query_daftar = "INSERT INTO pendaftaran (id_user, nama_pelanggan, alamat, no_hp, id_service) 
                         VALUES ('$id_user_baru', '$nama', '$alamat', '$hp', '$id_service')";
        
        if (mysqli_query($conn, $query_daftar)) {
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'user';
            echo "<script>alert('Pendaftaran Berhasil!'); window.location='dashboard_user.php';</script>";
        }
    }
}
?>

<form method="POST">
    <h3>Daftar Akun & Servis</h3>
    <input type="email" name="email" placeholder="Email untuk Login" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <hr>
    <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
    <textarea name="alamat" placeholder="Alamat"></textarea><br>
    <input type="text" name="no_hp" placeholder="No. HP" required><br>
    
    <label>Pilih Jenis Servis:</label><br>
    <select name="id_service">
        <?php while($s = mysqli_fetch_assoc($layanan)): ?>
            <option value="<?= $s['id_service']; ?>"><?= $s['nama_service']; ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <button type="submit" name="daftar">Daftar Sekarang</button>
</form>