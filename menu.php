<?php require_once __DIR__ . '/config/database.php';

$search = trim($_GET['search'] ?? '');
$categoryId = $_GET['category'] ?? '';

$query = 'SELECT * FROM foods WHERE 1=1';
$params = [];
if ($search !== '') {
    $query .= ' AND name LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($categoryId !== '') {
    $query .= ' AND category_id = :category_id';
    $params['category_id'] = $categoryId;
}
$query .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catStmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Menu</h2>
<form method="get" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Search food" value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
    </div>
</form>
<div class="row">
    <?php foreach ($foods as $food): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($food['name']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($food['description']); ?></p>
                    <p class="fw-bold">$<?php echo formatPrice($food['price']); ?></p>
                    <a href="/food_details.php?id=<?php echo $food['id']; ?>" class="btn btn-outline-primary">View Details</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>