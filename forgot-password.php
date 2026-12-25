<?php
require_once __DIR__ . '/config/bootstrap.php';

$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $user = find_user_by_email($email);

    if ($user) {
        $code = create_otp((int) $user['id'], 'reset_password');
        send_otp_email($user['email'], $code, 'reset_password');
        $_SESSION['otp_user_id'] = $user['id'];
        $_SESSION['otp_purpose'] = 'reset_password';
        $_SESSION['otp_dev_code'] = OTP_DEV_MODE ? $code : null;
    }
    // Always behave the same whether or not the email exists, so we don't
    // leak which addresses have accounts.
    $sent = true;
}

$pageTitle = 'Forgot Password | Blaze & Bun';
$bodyClass = 'font_bebas';
$extraCss = ['/assets/css/app.css'];
require __DIR__ . '/includes/head.php';
?>
        <div class="auth-wrap">
            <div class="auth-card">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <h1>Reset Your Password</h1>
                <p class="auth-sub">Enter your account email and we'll send you a reset code.</p>

                <?php if ($sent): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> If that email has an account, a reset code is on its way.</div>
                    <?php if (OTP_DEV_MODE && !empty($_SESSION['otp_dev_code'])): ?>
                        <div class="otp-dev-box">
                            <i class="fa-solid fa-flask"></i> <strong>DEV MODE</strong> &mdash; your reset code: <strong><?= e($_SESSION['otp_dev_code']) ?></strong>
                        </div>
                    <?php endif; ?>
                    <a href="/verify-otp.php" class="btn btn-primary btn-block">Enter Reset Code</a>
                <?php else: ?>
                    <form method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="form-field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required />
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Send Reset Code</button>
                    </form>
                <?php endif; ?>

                <p class="auth-foot">Remembered it? <a href="/login.php">Back to login</a></p>
            </div>
        </div>
<?php require __DIR__ . '/includes/foot.php'; ?>
