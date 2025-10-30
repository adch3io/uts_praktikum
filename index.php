<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: dashboard/index.php"); // Sudah login
    exit();
} else {
    header("Location: public/login.php"); // Belum login
    exit();
}
?>
