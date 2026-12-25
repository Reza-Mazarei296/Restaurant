<?php
require_once __DIR__ . '/config/bootstrap.php';

if (empty($_SESSION['otp_user_id']) || empty($_SESSION['otp_purpose'])) {
    redirect('/login.php');
}

$userId = (int) $_SESSION['otp_user_id'];
$purpose = $_SESSION['otp_purpose'];
$errors = [];
$resent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (isset($_POST['resend'])) {
        $stmt = db()->prepare('SELECT email FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $email = $stmt->fetchColumn();
        $code = create_otp($userId, $purpose);
        send_otp_email($email, $code, $purpose);
        $_SESSION['otp_dev_code'] = OTP_DEV_MODE ? $code : null;
        $resent = true;
    } else {
        $code = trim($_POST['code'] ?? '');
        if (verify_otp($userId, $purpose, $code)) {
            if ($purpose === 'verify_email') {
                db()->prepare('UPDATE users SET is_verified = 1 WHERE id = ?')->execute([$userId]);
                login_user($userId);
                unset($_SESSION['otp_user_id'], $_SESSION['otp_purpose'], $_SESSION['otp_dev_code']);
                $target = $_SESSION['otp_redirect_after'] ?? '/account/index.php';
                unset($_SESSION['otp_redirect_after']);
                flash_set('success', 'Your email is verified — welcome to Blaze & Bun!');
                redirect($target);
            } elseif ($purpose === 'reset_password') {
                $_SESSION['reset_verified_user_id'] = $userId;
                unset($_SESSION['otp_user_id'], $_SESSION['otp_purpose'], $_SESSION['otp_dev_code']);
                redirect('/reset-password.php');
            }
        } else {
            $errors[] = 'That code is invalid or has expired. Please try again or request a new one.';
        }
    }
}

$pageTitle = 'Verify Your Email | Blaze & Bun';
$bodyClass = 'font_bebas';
$extraCss = ['/assets/css/app.css'];
require __DIR__ . '/includes/head.php';
?>
        <div class="auth-wrap">
            <div class="auth-card">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <h1>Enter Your Code</h1>
                <p class="auth-sub">We sent a 6-digit verification code to your email.</p>

                <?php if (OTP_DEV_MODE && !empty($_SESSION['otp_dev_code'])): ?>
                    <div class="otp-dev-box">
                        <i class="fa-solid fa-flask"></i> <strong>DEV MODE</strong> &mdash; real email sending isn't wired up yet, so here's your code: <strong><?= e($_SESSION['otp_dev_code']) ?></strong>
                    </div>
                <?php endif; ?>

                <?php if ($resent): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> A new code has been sent.</div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div><?= implode('<br>', array_map('e', $errors)) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="form-field">
                        <label for="code">Verification code</label>
                        <input type="text" id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required />
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Verify</button>
                </form>
                <form method="post" style="margin-top:12px;">
                    <?= csrf_field() ?>
                    <button type="submit" name="resend" value="1" class="btn btn-outline-dark btn-block">Resend Code</button>
                </form>
            </div>
        </div>
<?php require __DIR__ . '/includes/foot.php'; ?>
