<?php
require_once __DIR__ . '/../config/database.php';
session_start();

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    $stmt = $conn->prepare('SELECT id FROM users WHERE activation_code = ? AND status = "PENDING"');
    $stmt->execute([$code]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $stmt = $conn->prepare('UPDATE users SET status = "AKTIF", activation_code = NULL WHERE id = ?');
        $stmt->execute([$row['id']]);
        echo '<div class="alert alert-success">Akun berhasil diaktifkan. <a href="login.php">Login</a></div>';
    } else {
        echo '<div class="alert alert-warning">Kode aktivasi tidak valid atau akun sudah diaktifkan.</div>';
    }
} else {
    echo '<div class="alert alert-danger">Kode aktivasi tidak ditemukan.</div>';
}
?>