<?php
session_start(); // Memulai sesi

// Menghancurkan semua sesi
session_destroy();

// Alihkan ke halaman utama atau login
header("Location: adminlogin.php");
exit;
?>
