<?php require_once __DIR__ . '/../config/database.php';

if (!isAdminLoggedIn()) { redirect('/admin/login.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $stmt = $pdo->prepare('UPDATE orders SET status = :status WHERE id = :id');
    $stmt->execute(['status' => trim($_POST['status']), 'id' => (int) $_POST['order_id']]);
    redirect('/admin/orders.php');
}

$orders = $pdo->query('SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/header.php';
?>
<h2 class="mb-4">Manage Orders</h2>
<?php foreach ($orders as $order): ?>
    <div class="card p-3 mb-3">
        <h5>Order #<?php echo $order['id']; ?> by <?php echo htmlspecialchars($order['full_name']); ?></h5>
        <p>Total: $<?php echo formatPrice($order['total_amount']); ?></p>
        <form method="post" class="row g-2">
            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
            <div class="col-md-8">
                <select name="status" class="form-select">
                    <option value="Pending" <?php echo $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Preparing" <?php echo $order['status'] === 'Preparing' ? 'selected' : ''; ?>>Preparing</option>
                    <option value="Delivered" <?php echo $order['status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                </select>
            </div>
            <div class="col-md-4"><button class="btn btn-primary w-100">Update</button></div>
        </form>
    </div>
<?php endforeach; ?>
<?php require_once __DIR__ . '/footer.php'; ?>