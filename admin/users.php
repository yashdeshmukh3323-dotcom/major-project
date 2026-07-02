<?php require_once __DIR__ . '/../config/database.php';

if (!isAdminLoggedIn()) { redirect('/admin/login.php'); }

$users = $pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/header.php';
?>
<h2 class="mb-4">Manage Users</h2>
<table class="table table-bordered bg-white">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr><td><?php echo $user['id']; ?></td><td><?php echo htmlspecialchars($user['full_name']); ?></td><td><?php echo htmlspecialchars($user['email']); ?></td><td><?php echo htmlspecialchars($user['phone']); ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/footer.php'; ?>