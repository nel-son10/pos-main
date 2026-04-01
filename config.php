<?php
// ─────────────────────────────────────────
//  Database Configuration
// ─────────────────────────────────────────
$host   = 'localhost';
$dbname = 'pos_system';
$user   = 'root';
$pass   = '';          // change to your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start session once here
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: redirect if not logged in
function requireLogin() {
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
}

// Helper: redirect if not admin
function requireAdmin() {
    requireLogin();
    if ($_SESSION['user']['role'] !== 'admin') {
        header('Location: products.php');
        exit;
    }
}
?>
