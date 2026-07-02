<?php require_once __DIR__ . '/../config/database.php';

if (!isAdminLoggedIn()) { redirect('/admin/login.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO foods (category_id, name, description, price, image) VALUES (:category_id, :name, :description, :price, :image)');
    $stmt->execute([
        'category_id' => (int) $_POST['category_id'],
        'name' => trim($_POST['name']),
        'description' => trim($_POST['description']),
        'price' => (float) $_POST['price'],
        'image' => trim($_POST['image']) ?: 'default.jpg'
    ]);
    redirect('/admin/foods.php');
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$foods = $pdo->query('SELECT f.*, c.name AS category_name FROM foods f LEFT JOIN categories c ON f.category_id = c.id ORDER BY f.id DESC')->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/header.php';
?>
<h2 class="mb-4">Manage Foods</h2>
<form method="post" class="card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Food name" required></div>
        <div class="col-md-4"><input type="text" name="description" class="form-control" placeholder="Description" required></div>
        <div class="col-md-2"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required></div>
        <div class="col-md-2"><input type="text" name="image" class="form-control" placeholder="Image file"></div>
        <div class="col-md-4"><select name="category_id" class="form-select">
            <?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endforeach; ?>
        </select></div>
        <div class="col-md-2"><button class="btn btn-primary">Add Food</button></div>
    </div>
</form>
<table class="table table-bordered bg-white">
    <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th></tr></thead>
    <tbody>
        <?php foreach ($foods as $food): ?>
            <tr><td><?php echo $food['id']; ?></td><td><?php echo htmlspecialchars($food['name']); ?></td><td><?php echo htmlspecialchars($food['category_name']); ?></td><td>$<?php echo formatPrice($food['price']); ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/footer.php'; ?>