<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$user = current_user();
$stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

$pageTitle = 'My Orders';
$dashHeading = 'My Orders';
$dashActive = 'orders';
require __DIR__ . '/../includes/dash-head.php';
?>
                <div class="dash-panel">
                    <?php if (!$orders): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-burger"></i>
                            <p>No orders yet. <a href="/menu.php">Browse the menu</a> to place your first order.</p>
                        </div>
                    <?php else: ?>
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead>
                                    <tr><th>Order</th><th>Date</th><th>Items</th><th>Fulfillment</th><th>Total</th><th>Status</th><th></th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $o): ?>
                                        <?php
                                            $countStmt = db()->prepare('SELECT COALESCE(SUM(qty),0) FROM order_items WHERE order_id = ?');
                                            $countStmt->execute([$o['id']]);
                                            $itemCount = (int) $countStmt->fetchColumn();
                                        ?>
                                        <tr>
                                            <td>#<?= (int) $o['id'] ?></td>
                                            <td><?= e(date('M j, Y g:ia', strtotime($o['created_at']))) ?></td>
                                            <td><?= $itemCount ?> item<?= $itemCount === 1 ? '' : 's' ?></td>
                                            <td style="text-transform:capitalize;"><?= e($o['fulfillment']) ?></td>
                                            <td><?= money((float) $o['subtotal']) ?></td>
                                            <td><span class="badge badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                                            <td><a href="/account/order.php?id=<?= (int) $o['id'] ?>" class="icon-btn"><i class="fa-solid fa-eye"></i></a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
