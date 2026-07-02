<?php require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $stmt = $pdo->prepare('DELETE FROM cart WHERE id = :id AND user_id = :user_id');
    $stmt->execute(['id' => (int) $_POST['remove_id'], 'user_id' => $_SESSION['user_id']]);
    $_SESSION['success'] = 'Item removed from cart.';
    redirect('/cart.php');
}

$stmt = $pdo->prepare('SELECT c.id AS cart_id, c.quantity, f.name, f.price FROM cart c JOIN foods f ON c.food_id = f.id WHERE c.user_id = :user_id');
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Your Cart</h2>
<?php if (empty($items)): ?>
    <div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
    <table class="table table-bordered bg-white">
        <thead><tr><th>Item</th><th>Quantity</th><th>Price</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo (int) $item['quantity']; ?></td>
                    <td>$<?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="remove_id" value="<?php echo $item['cart_id']; ?>">
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-between align-items-center">
        <h4>Total: $<?php echo formatPrice($total); ?></h4>
        <a href="/checkout.php" class="btn btn-success">Checkout</a>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>