<?php require_once __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM foods WHERE id = :id');
$stmt->execute(['id' => $id]);
$food = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$food) {
    redirect('/menu.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $stmt = $pdo->prepare('INSERT INTO cart (user_id, food_id, quantity) VALUES (:user_id, :food_id, :quantity)');
    $stmt->execute(['user_id' => $_SESSION['user_id'], 'food_id' => $id, 'quantity' => 1]);
    $_SESSION['success'] = 'Item added to cart.';
    redirect('/cart.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<h2><?php echo htmlspecialchars($food['name']); ?></h2>
<p><?php echo htmlspecialchars($food['description']); ?></p>
<p class="fw-bold">Price: $<?php echo formatPrice($food['price']); ?></p>
<?php if (isLoggedIn()): ?>
    <form method="post">
        <button class="btn btn-success">Add to Cart</button>
    </form>
<?php else: ?>
    <a href="/login.php" class="btn btn-primary">Login to Order</a>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>