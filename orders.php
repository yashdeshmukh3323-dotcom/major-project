<?php require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC');
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">My Orders</h2>
<?php if (empty($orders)): ?>
    <div class="alert alert-info">No orders yet.</div>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <div class="card p-3 mb-3">
            <h5>Order #<?php echo $order['id']; ?></h5>
            <p>Total: $<?php echo formatPrice($order['total_amount']); ?></p>
            <p>Status: <?php echo htmlspecialchars($order['status']); ?></p>
            <p>Address: <?php echo htmlspecialchars($order['shipping_address']); ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>