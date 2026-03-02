<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

$error = '';
$flash = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($name === '' || mb_strlen($name) > 80) {
        $error = 'Enter a valid name.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password and confirm password do not match.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $error = 'Account already exists. Please sign in.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
            );
            $insertStmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password_hash' => $passwordHash,
            ]);

            header('Location: signin.php?msg=Account created. Please sign in.');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-panel">
    <h1>Create Account</h1>
    <p>Sign up to start tracking your budget.</p>

    <?php if ($flash !== ''): ?>
        <div class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="flash error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" class="auth-form">
        <label>
            Full Name
            <input type="text" name="name" maxlength="80" required>
        </label>
        <label>
            Email
            <input type="email" name="email" required>
        </label>
        <label>
            Password
            <input type="password" name="password" minlength="6" required>
        </label>
        <label>
            Confirm Password
            <input type="password" name="confirm_password" minlength="6" required>
        </label>
        <button type="submit" class="btn">Sign Up</button>
    </form>

    <p class="auth-link">Already registered? <a href="signin.php">Sign in</a></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
