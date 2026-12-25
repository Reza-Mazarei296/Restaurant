<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$me = current_user();
$errors = [];
$success = flash_get('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $targetId = (int) ($_POST['client_id'] ?? 0);

    if (isset($_POST['toggle_active'])) {
        if ($targetId === (int) $me['id']) {
            $errors[] = "You can't deactivate your own account.";
        } else {
            db()->prepare('UPDATE users SET is_active = 1 - is_active WHERE id = ?')->execute([$targetId]);
            flash_set('success', 'Client status updated.');
            redirect('/admin/clients.php');
        }
    }

    if (isset($_POST['delete_id'])) {
        $targetId = (int) $_POST['delete_id'];
        if ($targetId === (int) $me['id']) {
            $errors[] = "You can't delete your own account.";
        } else {
            $countStmt = db()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
            $countStmt->execute([$targetId]);
            if ((int) $countStmt->fetchColumn() > 0) {
                $errors[] = 'This client has order history. Deactivate the account instead of deleting it.';
            } else {
                db()->prepare('DELETE FROM users WHERE id = ? AND role = ?')->execute([$targetId, 'client']);
                flash_set('success', 'Client deleted.');
                redirect('/admin/clients.php');
            }
        }
    }
}

$clients = db()->query("
    SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count
    FROM users u WHERE u.role = 'client' ORDER BY u.created_at DESC
")->fetchAll();

$pageTitle = 'Clients';
$dashHeading = 'Clients';
$dashActive = 'clients';
require __DIR__ . '/../includes/dash-head.php';
?>
                <?php if ($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($success) ?></div><?php endif; ?>
                <?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>All Clients</h2>
                        <a href="/admin/client-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Client</a>
                    </div>
                    <?php if (!$clients): ?>
                        <div class="empty-state"><i class="fa-solid fa-users"></i><p>No clients yet.</p></div>
                    <?php else: ?>
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead><tr><th>Name</th><th>Email</th><th>Orders</th><th>Status</th><th>Joined</th><th></th></tr></thead>
                                <tbody>
                                    <?php foreach ($clients as $c): ?>
                                        <tr>
                                            <td><?= e($c['name']) ?></td>
                                            <td><?= e($c['email']) ?></td>
                                            <td><?= (int) $c['order_count'] ?></td>
                                            <td><?= $c['is_active'] ? '<span class="badge badge-client">Active</span>' : '<span class="badge badge-inactive">Inactive</span>' ?></td>
                                            <td><?= e(date('M j, Y', strtotime($c['created_at']))) ?></td>
                                            <td>
                                                <div class="dash-table-actions">
                                                    <a href="/admin/client-edit.php?id=<?= (int) $c['id'] ?>" class="icon-btn"><i class="fa-solid fa-pen"></i></a>
                                                    <form method="post">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="client_id" value="<?= (int) $c['id'] ?>">
                                                        <button type="submit" name="toggle_active" value="1" class="icon-btn"><i class="fa-solid fa-power-off"></i></button>
                                                    </form>
                                                    <form method="post" onsubmit="return confirm('Delete this client permanently?');">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="delete_id" value="<?= (int) $c['id'] ?>">
                                                        <button type="submit" class="icon-btn danger"><i class="fa-solid fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
