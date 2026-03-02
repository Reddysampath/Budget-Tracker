<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

requireLogin();
$userId = currentUserId();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php?msg=Invalid transaction ID');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM transactions WHERE id = :id AND user_id = :user_id');
$stmt->execute([
    ':id' => $id,
    ':user_id' => $userId,
]);

header('Location: index.php?msg=Transaction deleted successfully');
exit;
