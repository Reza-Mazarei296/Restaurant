<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$user = current_user();

$stmt = db()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
$stmt->execute([$user['id']]);
$totalOrders = (int) $stmt->fetchColumn();

$stmt = db()->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status IN ('pending','preparing','ready')");
$stmt->execute([$user['id']]);
$activeOrders = (int) $stmt->fetchColumn();

$stmt = db()->prepare('SELECT COALESCE(SUM(subtotal), 0) FROM orders WHERE user_id = ?');
$stmt->execute([$user['id']]);
$totalSpent = (float) $stmt->fetchColumn();

$stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 5');
$stmt->execute([$user['id']]);
$recentOrders = $stmt->fetchAll();

$pageTitle = 'My Account';
$dashHeading = 'My Dashboard';
$dashActive = 'dashboard';
require __DIR__ . '/../includes/dash-head.php';
?>
                <div class="dash-cards">
                    <div class="dash-card">
                        <i class="fa-solid fa-receipt"></i>
                        <strong><?= $totalOrders ?></strong>
                        <span>Total Orders</span>
                    </div>
                    <div class="dash-card">
                        <i class="fa-solid fa-fire-burner"></i>
                        <strong><?= $activeOrders ?></strong>
                        <span>Active Orders</span>
                    </div>
                    <div class="dash-card">
                        <i class="fa-solid fa-sack-dollar"></i>
                        <strong><?= money($totalSpent) ?></strong>
                        <span>Total Spent</span>
                    </div>
                    <div class="dash-card">
                        <i class="fa-solid fa-calendar-check"></i>
                        <strong><?= e(date('M Y', strtotime($user['created_at']))) ?></strong>
                        <span>Member Since</span>
                    </div>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>Recent Orders</h2>
                        <a href="/account/orders.php" class="text-link">View All <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <?php if (!$recentOrders): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-burger"></i>
                            <p>No orders yet. <a href="/menu.php">Browse the menu</a> to place your first order.</p>
                        </div>
                    <?php else: ?>
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead>
                                    <tr><th>Order</th><th>Date</th><th>Fulfillment</th><th>Total</th><th>Status</th><th></th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $o): ?>
                                        <tr>
                                            <td>#<?= (int) $o['id'] ?></td>
                                            <td><?= e(date('M j, Y g:ia', strtotime($o['created_at']))) ?></td>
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
