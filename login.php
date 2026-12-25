<?php
require_once __DIR__ . '/config/bootstrap.php';

if (is_logged_in()) {
    $u = current_user();
    redirect($u['role'] === 'admin' ? '/admin/index.php' : '/account/index.php');
}

$next = $_GET['next'] ?? ($_POST['next'] ?? '/account/index.php');
$errors = [];
$success = flash_get('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $user = find_user_by_email($email);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'Incorrect email or password.';
    } elseif (!$user['is_active']) {
        $errors[] = 'This account has been deactivated. Please contact us for help.';
    } elseif (!$user['is_verified']) {
        $code = create_otp((int) $user['id'], 'verify_email');
        send_otp_email($user['email'], $code, 'verify_email');
        $_SESSION['otp_user_id'] = $user['id'];
        $_SESSION['otp_purpose'] = 'verify_email';
        $_SESSION['otp_dev_code'] = OTP_DEV_MODE ? $code : null;
        $_SESSION['otp_redirect_after'] = $next;
        flash_set('info', 'Please verify your email to finish logging in — we just sent a new code.');
        redirect('/verify-otp.php');
    } else {
        login_user((int) $user['id']);
        redirect($user['role'] === 'admin' ? '/admin/index.php' : $next);
    }

    set_old(['email' => $email]);
}

$info = flash_get('info');
$pageTitle = 'Log In | Blaze & Bun';
$bodyClass = 'font_bebas';
$extraCss = ['/assets/css/app.css'];
require __DIR__ . '/includes/head.php';
?>
        <div class="auth-wrap">
            <div class="auth-card">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <h1>Welcome Back</h1>
                <p class="auth-sub">Log in to order, track orders and manage your account.</p>

                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($info): ?>
                    <div class="alert alert-info"><i class="fa-solid fa-circle-info"></i> <?= e($info) ?></div>
                <?php endif; ?>
                <?php if ($errors): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div><?= implode('<br>', array_map('e', $errors)) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="next" value="<?= e($next) ?>" />
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= old('email') ?>" required />
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required />
                    </div>
                    <div class="auth-links-row">
                        <span></span>
                        <a href="/forgot-password.php">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Log In</button>
                </form>

                <p class="auth-foot">New here? <a href="/register.php">Create an account</a></p>
                <p class="auth-foot" style="margin-top:4px;font-size:12px;">Admin demo login: admin@blazeandbun.com / BlazeAdmin!2026</p>
            </div>
        </div>
<?php require __DIR__ . '/includes/foot.php'; ?>
