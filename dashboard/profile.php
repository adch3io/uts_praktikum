<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../public/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

$userId = $_SESSION['user']['id'];
$msg = '';

// update profile (name/email)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name === '' || $email === '') {
        $msg = 'Nama dan email wajib diisi';
    } else {
        $stmt = $conn->prepare('UPDATE users SET name=?, email=? WHERE id=?');
        $stmt->execute([$name, $email, $userId]);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        $msg = 'Profil diperbarui';
    }
}

// change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_pass') {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare('SELECT password FROM users WHERE id=?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!password_verify($old, $row['password'])) {
        $msg = 'Password lama salah';
    } elseif ($new !== $confirm) {
        $msg = 'Konfirmasi password tidak cocok';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password=? WHERE id=?');
        $stmt->execute([$hash, $userId]);
        $msg = 'Password berhasil diubah';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card p-3">
  <h4>Profil Saya</h4>
  <?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <?php
    $stmt = $conn->prepare('SELECT email,name FROM users WHERE id=?');
    $stmt->execute([$userId]);
    $ud = $stmt->fetch(PDO::FETCH_ASSOC);
  ?>

  <form method="post" class="mb-3">
    <input type="hidden" name="action" value="update_profile">
    <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" name="name" value="<?= htmlspecialchars($ud['name']) ?>" required></div>
    <div class="mb-2"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($ud['email']) ?>" required></div>
    <button class="btn btn-primary" type="submit">Simpan</button>
  </form>

  <hr>
  <h5>Ubah Password</h5>
  <form method="post" class="mb-3">
    <input type="hidden" name="action" value="change_pass">
    <div class="mb-2"><label class="form-label">Password Lama</label><input class="form-control" type="password" name="old_password" required></div>
    <div class="mb-2"><label class="form-label">Password Baru</label><input class="form-control" type="password" name="new_password" required></div>
    <div class="mb-2"><label class="form-label">Konfirmasi Password</label><input class="form-control" type="password" name="confirm_password" required></div>
    <button class="btn btn-warning" type="submit">Ubah Password</button>
  </form>

  <hr>
  <!-- 🔘 Tombol Logout -->
  <form action="../public/logout.php" method="POST" class="text-end">
    <button type="submit" class="btn btn-danger">Logout</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
