<?php
session_start();
session_unset();
session_destroy();
header("Location: register.php"); // Arahkan kembali ke halaman awal
exit();
?>