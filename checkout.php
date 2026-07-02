<?php require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $stmt = $pdo->prepare('SELECT c.id AS cart_id, c.quantity, f.id AS food_id, f.price FROM cart c JOIN foods f ON c.food_id = f.id WHERE c.user_id = :user_id');
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($items)) {
        $_SESSION['error'] = 'Your cart is empty.';
        redirect('/cart.php');
    }

    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $pdo->beginTransaction();
    $orderStmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (:user_id, :total_amount, :shipping_address)');
    $orderStmt->execute(['user_id' => $_SESSION['user_id'], 'total_amount' => $total, 'shipping_address' => $address]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (:order_id, :food_id, :quantity, :price)');
    foreach ($items as $item) {
        $itemStmt->execute(['order_id' => $orderId, 'food_id' => $item['food_id'], 'quantity' => $item['quantity'], 'price' => $item['price']]);
    }

    $deleteStmt = $pdo->prepare('DELETE FROM cart WHERE user_id = :user_id');
    $deleteStmt->execute(['user_id' => $_SESSION['user_id']]);
    $pdo->commit();

    $_SESSION['success'] = 'Order placed successfully.';
    redirect('/orders.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Checkout</h2>
<form method="post" class="card p-4">
    <div class="mb-3">
        <label class="form-label">Delivery Address</label>
        <textarea name="address" class="form-control" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Place Order</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>