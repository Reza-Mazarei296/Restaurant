<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$client = null;
if ($id) {
    $stmt = db()->prepare("SELECT * FROM users WHERE id = ? AND role = 'client'");
    $stmt->execute([$id]);
    $client = $stmt->fetch();
    if (!$client) {
        redirect('/admin/clients.php');
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';

    $existing = find_user_by_email($email);
    if ($existing && (!$client || (int) $existing['id'] !== (int) $client['id'])) {
        $errors[] = 'Another account already uses that email.';
    }
    if (!$client && strlen($newPassword) < 8) {
        $errors[] = 'Please set a password of at least 8 characters for the new client.';
    }
    if ($newPassword !== '' && strlen($newPassword) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }

    if (!$errors) {
        if ($client) {
            db()->prepare('UPDATE users SET name=?, email=?, phone=?, address=? WHERE id=?')
                ->execute([$name, $email, $phone, $address, $client['id']]);
            if ($newPassword !== '') {
                db()->prepare('UPDATE users SET password_hash=? WHERE id=?')
                    ->execute([password_hash($newPassword, PASSWORD_DEFAULT), $client['id']]);
            }
            flash_set('success', 'Client updated.');
        } else {
            db()->prepare('INSERT INTO users (name, email, phone, address, password_hash, role, is_verified) VALUES (?, ?, ?, ?, ?, ?, 1)')
                ->execute([$name, $email, $phone, $address, password_hash($newPassword, PASSWORD_DEFAULT), 'client']);
            flash_set('success', 'Client added.');
        }
        redirect('/admin/clients.php');
    }
}

$v = fn($field) => e((string) ($_POST[$field] ?? $client[$field] ?? ''));

$pageTitle = $client ? 'Edit Client' : 'Add Client';
$dashHeading = $client ? 'Edit Client' : 'Add Client';
$dashActive = 'clients';
require __DIR__ . '/../includes/dash-head.php';
?>
                <?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>

                <div class="dash-panel">
                    <form method="post" class="dash-form">
                        <?= csrf_field() ?>
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="name">Full name</label>
                                <input type="text" id="name" name="name" value="<?= $v('name') ?>" required />
                            </div>
                            <div class="form-field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="<?= $v('email') ?>" required />
                            </div>
                            <div class="form-field">
                                <label for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone" value="<?= $v('phone') ?>" />
                            </div>
                            <div class="form-field">
                                <label for="address">Address</label>
                                <input type="text" id="address" name="address" value="<?= $v('address') ?>" />
                            </div>
                            <div class="form-field full">
                                <label for="new_password"><?= $client ? 'Reset password (optional)' : 'Set password' ?></label>
                                <input type="password" id="new_password" name="new_password" minlength="8" placeholder="<?= $client ? 'Leave blank to keep current password' : '' ?>" <?= $client ? '' : 'required' ?> />
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><?= $client ? 'Save Changes' : 'Add Client' ?></button>
                        <a href="/admin/clients.php" class="btn btn-outline-dark">Cancel</a>
                    </form>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
