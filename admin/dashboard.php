<?php require_once __DIR__ . '/../config/database.php';

if (!isAdminLoggedIn()) {
    redirect('/admin/login.php');
}

$counts = [
    'users' => $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'orders' => $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'foods' => $pdo->query('SELECT COUNT(*) FROM foods')->fetchColumn(),
    'categories' => $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
];

require_once __DIR__ . '/header.php';
?>
<h2 class="mb-4">Admin Dashboard</h2>
<div class="row">
    <div class="col-md-3 mb-3"><div class="card p-3"><h5>Users</h5><h3><?php echo $counts['users']; ?></h3></div></div>
    <div class="col-md-3 mb-3"><div class="card p-3"><h5>Orders</h5><h3><?php echo $counts['orders']; ?></h3></div></div>
    <div class="col-md-3 mb-3"><div class="card p-3"><h5>Foods</h5><h3><?php echo $counts['foods']; ?></h3></div></div>
    <div class="col-md-3 mb-3"><div class="card p-3"><h5>Categories</h5><h3><?php echo $counts['categories']; ?></h3></div></div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>