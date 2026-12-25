<?php
require_once __DIR__ . '/config/bootstrap.php';

if (empty($_SESSION['reset_verified_user_id'])) {
    redirect('/forgot-password.php');
}
$userId = (int) $_SESSION['reset_verified_user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, $userId]);
        unset($_SESSION['reset_verified_user_id']);
        flash_set('success', 'Your password has been reset. Please log in.');
        redirect('/login.php');
    }
}

$pageTitle = 'Reset Password | Blaze & Bun';
$bodyClass = 'font_bebas';
$extraCss = ['/assets/css/app.css'];
require __DIR__ . '/includes/head.php';
?>
        <div class="auth-wrap">
            <div class="auth-card">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <h1>Choose a New Password</h1>
                <p class="auth-sub">Your code has been verified &mdash; set a new password below.</p>

                <?php if ($errors): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div><?= implode('<br>', array_map('e', $errors)) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="form-field">
                        <label for="password">New password</label>
                        <input type="password" id="password" name="password" minlength="8" required />
                    </div>
                    <div class="form-field">
                        <label for="confirm_password">Confirm new password</label>
                        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required />
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                </form>
            </div>
        </div>
<?php require __DIR__ . '/includes/foot.php'; ?>
