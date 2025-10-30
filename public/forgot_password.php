<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/mailer.php';
session_start();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $token = md5(uniqid('', true));
        $stmt = $conn->prepare('UPDATE users SET reset_token = ? WHERE id = ?');
        $stmt->execute([$token, $row['id']]);
        $link = 'http://localhost/uts_praktikum/public/reset_password.php?token=' . $token;
        sendMailSim($email, 'Reset Password', 'Klik link reset: ' . $link);
        $msg = 'Link reset (simulated) telah dikirim.';
    } else {
        $msg = 'Email tidak ditemukan.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4 class="card-title">Lupa Password</h4>
      <?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
        <button class="btn btn-primary w-100" type="submit">Kirim Link Reset</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
