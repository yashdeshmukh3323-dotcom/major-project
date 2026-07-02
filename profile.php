<?php require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $stmt = $pdo->prepare('UPDATE users SET full_name = :full_name, phone = :phone, address = :address WHERE id = :id');
    $stmt->execute(['full_name' => $fullName, 'phone' => $phone, 'address' => $address, 'id' => $_SESSION['user_id']]);
    $_SESSION['success'] = 'Profile updated.';
    redirect('/profile.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Profile</h2>
<form method="post" class="card p-4">
    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled></div>
    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>"></div>
    <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control"><?php echo htmlspecialchars($user['address']); ?></textarea></div>
    <button type="submit" class="btn btn-primary">Update Profile</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>