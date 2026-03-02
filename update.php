<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

requireLogin();
$userId = currentUserId();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?msg=Invalid request');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$type = $_POST['type'] ?? '';
$category = trim((string) ($_POST['category'] ?? ''));
$amount = (float) ($_POST['amount'] ?? 0);
$date = $_POST['transaction_date'] ?? '';
$description = trim((string) ($_POST['description'] ?? ''));

if ($id <= 0) {
    header('Location: index.php?msg=Invalid transaction ID');
    exit;
}

if (!in_array($type, ['income', 'expense'], true)) {
    header('Location: index.php?msg=Invalid transaction type');
    exit;
}

if ($category === '' || mb_strlen($category) > 60) {
    header('Location: index.php?msg=Invalid category');
    exit;
}

if ($amount <= 0) {
    header('Location: index.php?msg=Amount must be greater than zero');
    exit;
}

$validDate = DateTime::createFromFormat('Y-m-d', $date);
if (!$validDate || $validDate->format('Y-m-d') !== $date) {
    header('Location: index.php?msg=Invalid date format');
    exit;
}

if (mb_strlen($description) > 255) {
    header('Location: index.php?msg=Description is too long');
    exit;
}

$stmt = $pdo->prepare(
    'UPDATE transactions
     SET type = :type, category = :category, amount = :amount, transaction_date = :transaction_date, description = :description
     WHERE id = :id AND user_id = :user_id'
);

$stmt->execute([
    ':id' => $id,
    ':user_id' => $userId,
    ':type' => $type,
    ':category' => $category,
    ':amount' => $amount,
    ':transaction_date' => $date,
    ':description' => $description !== '' ? $description : null,
]);

header('Location: index.php?msg=Transaction updated successfully');
exit;
