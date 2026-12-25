<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$user = current_user();
$infoErrors = [];
$pwErrors = [];
$infoSuccess = flash_get('profile_success');
$pwSuccess = flash_get('password_success');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    csrf_verify();
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || mb_strlen($name) < 2) {
        $infoErrors[] = 'Please enter your full name.';
    }

    if (!$infoErrors) {
        db()->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?')
            ->execute([$name, $phone, $address, $user['id']]);
        flash_set('profile_success', 'Your profile has been updated.');
        redirect('/account/profile.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    csrf_verify();
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($current, $user['password_hash'])) {
        $pwErrors[] = 'Your current password is incorrect.';
    }
    if (strlen($new) < 8) {
        $pwErrors[] = 'New password must be at least 8 characters.';
    }
    if ($new !== $confirm) {
        $pwErrors[] = 'New passwords do not match.';
    }

    if (!$pwErrors) {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, $user['id']]);
        flash_set('password_success', 'Your password has been changed.');
        redirect('/account/profile.php');
    }
}

$pageTitle = 'My Profile';
$dashHeading = 'My Profile';
$dashActive = 'profile';
require __DIR__ . '/../includes/dash-head.php';
?>
                <div class="profile-avatar-row">
                    <div class="avatar-circle"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></div>
                    <div>
                        <strong style="font-family:var(--font-display);font-size:20px;"><?= e($user['name']) ?></strong><br>
                        <span style="color:var(--text-muted);font-size:14px;"><?= e($user['email']) ?></span>
                    </div>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head"><h2>Profile Information</h2></div>
                    <?php if ($infoSuccess): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($infoSuccess) ?></div><?php endif; ?>
                    <?php if ($infoErrors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= implode('<br>', array_map('e', $infoErrors)) ?></div><?php endif; ?>
                    <form method="post" class="dash-form">
                        <?= csrf_field() ?>
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="name">Full name</label>
                                <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" required />
                            </div>
                            <div class="form-field">
                                <label for="email">Email</label>
                                <input type="email" id="email" value="<?= e($user['email']) ?>" disabled />
                            </div>
                            <div class="form-field">
                                <label for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" />
                            </div>
                            <div class="form-field">
                                <label for="address">Delivery address</label>
                                <input type="text" id="address" name="address" value="<?= e($user['address'] ?? '') ?>" />
                            </div>
                        </div>
                        <button type="submit" name="update_profile" value="1" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head"><h2>Change Password</h2></div>
                    <?php if ($pwSuccess): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($pwSuccess) ?></div><?php endif; ?>
                    <?php if ($pwErrors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= implode('<br>', array_map('e', $pwErrors)) ?></div><?php endif; ?>
                    <form method="post" class="dash-form">
                        <?= csrf_field() ?>
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="current_password">Current password</label>
                                <input type="password" id="current_password" name="current_password" required />
                            </div>
                            <div></div>
                            <div class="form-field">
                                <label for="new_password">New password</label>
                                <input type="password" id="new_password" name="new_password" minlength="8" required />
                            </div>
                            <div class="form-field">
                                <label for="confirm_password">Confirm new password</label>
                                <input type="password" id="confirm_password" name="confirm_password" minlength="8" required />
                            </div>
                        </div>
                        <button type="submit" name="update_password" value="1" class="btn btn-dark">Update Password</button>
                    </form>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
