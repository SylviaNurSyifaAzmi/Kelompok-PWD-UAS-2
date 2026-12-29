<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$type = $_POST['type'] ?? '';
$date = $_POST['transaction_date'] ?? '';
$category = trim($_POST['category'] ?? '');
$description = trim($_POST['description'] ?? '');
$amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT);

if (!in_array($type, ['masuk', 'keluar'], true) ||
    !$date || !$category || !$amount || $amount < 1) {
    header('Location: index.php?error=1');
    exit;
}

$stmt = $conn->prepare(
    'INSERT INTO transactions
    (transaction_date, category, description, type, amount)
    VALUES (?, ?, ?, ?, ?)'
);
$stmt->bind_param('ssssi', $date, $category, $description, $type, $amount);

header($stmt->execute()
    ? 'Location: index.php?success=1'
    : 'Location: index.php?error=1');
