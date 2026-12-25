<?php
require_once __DIR__ . '/config/bootstrap.php';

if (is_logged_in()) {
    redirect('/account/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || mb_strlen($name) < 2) {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }
    if (!$errors && find_user_by_email($email)) {
        $errors[] = 'An account with that email already exists.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db()->prepare('INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)')
            ->execute([$name, $email, $phone, $hash, 'client']);
        $userId = (int) db()->lastInsertId();

        $code = create_otp($userId, 'verify_email');
        send_otp_email($email, $code, 'verify_email');

        $_SESSION['otp_user_id'] = $userId;
        $_SESSION['otp_purpose'] = 'verify_email';
        $_SESSION['otp_dev_code'] = OTP_DEV_MODE ? $code : null;
        $_SESSION['otp_redirect_after'] = '/account/index.php';

        redirect('/verify-otp.php');
    }

    set_old(['name' => $name, 'email' => $email, 'phone' => $phone]);
}

$pageTitle = 'Create Account | Blaze & Bun';
$pageDescription = 'Create a Blaze & Bun account to order online and track your orders.';
$bodyClass = 'font_bebas';
$extraCss = ['/assets/css/app.css'];
require __DIR__ . '/includes/head.php';
?>
        <div class="auth-wrap">
            <div class="auth-card">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <h1>Create Your Account</h1>
                <p class="auth-sub">Order online, track your orders, and save your info for next time.</p>

                <?php if ($errors): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div><?= implode('<br>', array_map('e', $errors)) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="form-field">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" value="<?= old('name') ?>" required />
                    </div>
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= old('email') ?>" required />
                    </div>
                    <div class="form-field">
                        <label for="phone">Phone (optional)</label>
                        <input type="tel" id="phone" name="phone" value="<?= old('phone') ?>" />
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="8" required />
                    </div>
                    <div class="form-field">
                        <label for="confirm_password">Confirm password</label>
                        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required />
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                </form>

                <p class="auth-foot">Already have an account? <a href="/login.php">Log in</a></p>
            </div>
        </div>
<?php require __DIR__ . '/includes/foot.php'; ?>
