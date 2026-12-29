<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$type = $_POST['type'] ?? '';
$date = $_POST['transaction_date'] ?? '';
$category = trim($_POST['category'] ?? '');
$description = trim($_POST['description'] ?? '');
$amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT);

if (!$id || !in_array($type, ['masuk', 'keluar'], true) ||
    !$date || !$category || !$amount || $amount < 1) {
    header('Location: index.php?error=1');
    exit;
}

$stmt = $conn->prepare(
    'UPDATE transactions
     SET transaction_date = ?, category = ?, description = ?, type = ?, amount = ?
     WHERE id = ?'
);
$stmt->bind_param('ssssii', $date, $category, $description, $type, $amount, $id);

header($stmt->execute()
    ? 'Location: index.php?updated=1'
    : 'Location: index.php?error=1');
