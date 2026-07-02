<?php
function getCartCount(PDO $pdo, $userId) {
    $stmt = $pdo->prepare('SELECT SUM(quantity) AS total FROM cart WHERE user_id = :user_id');
    $stmt->execute(['user_id' => $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int) ($result['total'] ?? 0);
}

function getCategoryName(PDO $pdo, $categoryId) {
    $stmt = $pdo->prepare('SELECT name FROM categories WHERE id = :id');
    $stmt->execute(['id' => $categoryId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['name'] ?? 'Uncategorized';
}
