<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

requireLogin();
$userId = currentUserId();

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editingTransaction = null;

if ($editId > 0) {
    $stmtEdit = $pdo->prepare('SELECT * FROM transactions WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmtEdit->execute([
        ':id' => $editId,
        ':user_id' => $userId,
    ]);
    $editingTransaction = $stmtEdit->fetch();
}

$stmt = $pdo->prepare(
    'SELECT * FROM transactions
     WHERE user_id = :user_id
     ORDER BY transaction_date DESC, created_at DESC'
);
$stmt->execute([':user_id' => $userId]);
$transactions = $stmt->fetchAll();

$totals = [
    'income' => 0.0,
    'expense' => 0.0,
];

foreach ($transactions as $transaction) {
    $amount = (float) $transaction['amount'];
    if ($transaction['type'] === 'income') {
        $totals['income'] += $amount;
    } else {
        $totals['expense'] += $amount;
    }
}

$balance = $totals['income'] - $totals['expense'];
$flash = $_GET['msg'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Budget Tracker</h1>
    <p>Track every rupee. Keep your spending intentional.</p>
    <p class="welcome-line">Signed in as <strong><?= htmlspecialchars(currentUserName(), ENT_QUOTES, 'UTF-8') ?></strong></p>
    <a class="btn ghost" href="logout.php">Logout</a>
</section>

<?php if ($flash !== ''): ?>
    <div class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="cards">
    <article class="card income">
        <h2>Total Income</h2>
        <p>Rs. <?= number_format($totals['income'], 2) ?></p>
    </article>
    <article class="card expense">
        <h2>Total Expenses</h2>
        <p>Rs. <?= number_format($totals['expense'], 2) ?></p>
    </article>
    <article class="card balance <?= $balance >= 0 ? 'positive' : 'negative' ?>">
        <h2>Remaining Balance</h2>
        <p>Rs. <?= number_format($balance, 2) ?></p>
    </article>
</section>

<section class="panel">
    <h2><?= $editingTransaction ? 'Edit Transaction' : 'Add Transaction' ?></h2>
    <form id="transactionForm" method="post" action="<?= $editingTransaction ? 'update.php' : 'insert.php' ?>">
        <?php if ($editingTransaction): ?>
            <input type="hidden" name="id" value="<?= (int) $editingTransaction['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <label>
                Type
                <select name="type" required>
                    <option value="income" <?= $editingTransaction && $editingTransaction['type'] === 'income' ? 'selected' : '' ?>>Income</option>
                    <option value="expense" <?= $editingTransaction && $editingTransaction['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
                </select>
            </label>

            <label>
                Category
                <input
                    type="text"
                    name="category"
                    maxlength="60"
                    required
                    value="<?= htmlspecialchars($editingTransaction['category'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Salary, Food, Rent"
                >
            </label>

            <label>
                Amount
                <input
                    type="number"
                    name="amount"
                    step="0.01"
                    min="0.01"
                    required
                    value="<?= htmlspecialchars((string) ($editingTransaction['amount'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="0.00"
                >
            </label>

            <label>
                Date
                <input
                    type="date"
                    name="transaction_date"
                    required
                    value="<?= htmlspecialchars($editingTransaction['transaction_date'] ?? date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>"
                >
            </label>

            <label class="wide">
                Description (Optional)
                <textarea name="description" rows="3" maxlength="255" placeholder="Notes about this transaction"><?= htmlspecialchars($editingTransaction['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn primary"><?= $editingTransaction ? 'Update' : 'Add' ?> Transaction</button>
            <?php if ($editingTransaction): ?>
                <a href="index.php" class="btn ghost">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="panel">
    <h2>Transaction History</h2>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Type</th>
                <th>Category</th>
                <th>Amount (Rs.)</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($transactions) === 0): ?>
                <tr><td colspan="7" class="empty">No records yet.</td></tr>
            <?php else: ?>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><?= (int) $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['transaction_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="pill <?= $t['type'] === 'income' ? 'income' : 'expense' ?>"><?= htmlspecialchars(ucfirst($t['type']), ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars($t['category'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format((float) $t['amount'], 2) ?></td>
                        <td><?= htmlspecialchars((string) $t['description'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="actions">
                            <a class="btn small" href="index.php?edit=<?= (int) $t['id'] ?>">Edit</a>
                            <a
                                class="btn small danger"
                                href="delete.php?id=<?= (int) $t['id'] ?>"
                                data-confirm="Delete transaction #<?= (int) $t['id'] ?>?"
                            >Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
