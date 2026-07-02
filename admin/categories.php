<?php require_once __DIR__ . '/../config/database.php';

if (!isAdminLoggedIn()) { redirect('/admin/login.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
    $stmt->execute(['name' => trim($_POST['name'])]);
    redirect('/admin/categories.php');
}

$stmt = $pdo->query('SELECT * FROM categories ORDER BY id DESC');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/header.php';
?>
<h2 class="mb-4">Manage Categories</h2>
<form method="post" class="row g-2 mb-4">
    <div class="col-md-8"><input type="text" name="name" class="form-control" placeholder="Category name" required></div>
    <div class="col-md-4"><button class="btn btn-primary w-100">Add Category</button></div>
</form>
<table class="table table-bordered bg-white">
    <thead><tr><th>ID</th><th>Name</th></tr></thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr><td><?php echo $cat['id']; ?></td><td><?php echo htmlspecialchars($cat['name']); ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/footer.php'; ?>