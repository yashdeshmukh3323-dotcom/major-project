<?php require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Email already registered.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password, phone, address) VALUES (:full_name, :email, :password, :phone, :address)');
        $stmt->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password' => $hash,
            'phone' => $phone,
            'address' => $address
        ]);
        $_SESSION['success'] = 'Registration successful. Please login.';
        redirect('/login.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Register</h2>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>
<form method="post" class="card p-4">
    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control"></textarea></div>
    <button type="submit" class="btn btn-primary">Register</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>