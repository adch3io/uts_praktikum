<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../public/login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stmt = $conn->prepare('INSERT INTO products (name, description, price) VALUES (?, ?, ?)');
    $stmt->execute([$name, $desc, $price]);
    header('Location: products.php');
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stmt = $conn->prepare('UPDATE products SET name=?, description=?, price=? WHERE id=?');
    $stmt->execute([$name, $desc, $price, $id]);
    header('Location: products.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM products WHERE id=?');
    $stmt->execute([$id]);
    header('Location: products.php');
    exit;
}

// Read all
$stmt = $conn->query('SELECT * FROM products ORDER BY id DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
?>
<div class="card p-3">
  <h4>Kelola Produk</h4>

  <form method="post" class="mb-3">
    <input type="hidden" name="action" value="create">
    <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" name="name" required></div>
    <div class="mb-2"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description"></textarea></div>
    <div class="mb-2"><label class="form-label">Harga</label><input class="form-control" type="number" step="0.01" name="price" required></div>
    <button class="btn btn-success" type="submit">Tambah Produk</button>
  </form>

  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Harga</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['description']) ?></td>
        <td><?= number_format($p['price'],2,',','.') ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="?edit=<?= $p['id'] ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="?delete=<?= $p['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php if(isset($_GET['edit'])):
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([$id]);
    $e = $stmt->fetch(PDO::FETCH_ASSOC);
    if($e): ?>
      <hr>
      <h5>Edit Produk #<?= $e['id'] ?></h5>
      <form method="post">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $e['id'] ?>">
        <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" name="name" value="<?= htmlspecialchars($e['name']) ?>" required></div>
        <div class="mb-2"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description"><?= htmlspecialchars($e['description']) ?></textarea></div>
        <div class="mb-2"><label class="form-label">Harga</label><input class="form-control" type="number" step="0.01" name="price" value="<?= $e['price'] ?>" required></div>
        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
      </form>
    <?php endif; endif; ?>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
