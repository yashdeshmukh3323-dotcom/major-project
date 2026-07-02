<?php
session_start();

$host = 'localhost';
$dbname = 'food_ordering_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function redirect($path) {
    $base = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
    if ($base === '.' || $base === '/' || $base === '\\') {
        $base = '';
    }
    $target = $base . '/' . ltrim($path, '/');
    header('Location: ' . $target);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function formatPrice($amount) {
    return number_format((float) $amount, 2);
}
