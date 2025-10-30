<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/mailer.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'Semua field wajib diisi.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }

    if (!$errors) {
        // check existing
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $code = md5(uniqid('', true));
            $stmt = $conn->prepare('INSERT INTO users (email, password, name, activation_code, status) VALUES (?, ?, ?, ?, "PENDING")');
            $stmt->execute([$email, $hash, $name, $code]);

            $link = 'http://localhost/uts_praktikum/public/activate.php?code=' . $code;
            sendMailSim($email, 'Aktivasi Akun', 'Klik link aktivasi berikut: ' . $link);

            echo '<div class="alert alert-success">Registrasi berhasil. Cek (simulated) email untuk aktivasi.</div>';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4 class="card-title">Register</h4>
      <?php if($errors): ?>
        <div class="alert alert-danger"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" name="name" required></div>
        <div class="mb-2"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="mb-2"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-primary w-100" type="submit">Daftar</button>
      </form>
      <div class="mt-3 text-center"><a href="login.php">Sudah punya akun? Login</a></div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
