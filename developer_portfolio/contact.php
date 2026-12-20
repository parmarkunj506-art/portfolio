<?php
require_once __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php#contact'); exit; }
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '' || mb_strlen($name) > 100 || mb_strlen($email) > 150 || mb_strlen($message) > 3000) {
    header('Location: index.php?error=1#contact'); exit;
}
$stmt = $pdo->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $message]);
header('Location: index.php?sent=1#contact');
exit;
