<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../public/login.php');
    exit;
}
$user = $_SESSION['user'];
include __DIR__ . '/../includes/header.php';
?>
<div class="card p-4">
  <h4>Dashboard</h4>
  <p>Selamat datang, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</p>
  <a class="btn btn-primary" href="products.php">Kelola Produk</a>
  <a class="btn btn-secondary" href="profile.php">Profil</a>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
