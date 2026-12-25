<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$totalOrders = (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$pendingOrders = (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$totalClients = (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
$totalRevenue = (float) db()->query("SELECT COALESCE(SUM(subtotal),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$menuItemCount = (int) db()->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();

$recentOrders = db()->query("
    SELECT o.*, u.name AS customer_name, u.email AS customer_email
    FROM orders o JOIN users u ON u.id = o.user_id
    ORDER BY o.id DESC LIMIT 8
")->fetchAll();

$pageTitle = 'Admin Dashboard';
$dashHeading = 'Dashboard';
$dashActive = 'dashboard';
require __DIR__ . '/../includes/dash-head.php';
?>
                <div class="dash-cards">
                    <div class="dash-card">
                        <i class="fa-solid fa-sack-dollar"></i>
                        <strong><?= money($totalRevenue) ?></strong>
                        <span>Total Revenue</span>
                    </div>
                    <div class="dash-card">
                        <i class="fa-solid fa-receipt"></i>
                        <strong><?= $totalOrders ?></strong>
                        <span>Total Orders</span>
                    </div>
                    <div class="dash-card">
                        <i class="fa-solid fa-hourglass-half"></i>
                        <strong><?= $pendingOrders ?></strong>
                        <span>Pending Orders</span>
                    </div>
                    <div class="dash-card">
                        <i class="fa-solid fa-users"></i>
                        <strong><?= $totalClients ?></strong>
                        <span>Registered Clients</span>
                    </div>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>Recent Orders</h2>
                        <a href="/admin/orders.php" class="text-link">View All <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <?php if (!$recentOrders): ?>
                        <div class="empty-state"><i class="fa-solid fa-receipt"></i><p>No orders yet.</p></div>
                    <?php else: ?>
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead>
                                    <tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $o): ?>
                                        <tr>
                                            <td>#<?= (int) $o['id'] ?></td>
                                            <td><?= e($o['customer_name']) ?></td>
                                            <td><?= e(date('M j, g:ia', strtotime($o['created_at']))) ?></td>
                                            <td><?= money((float) $o['subtotal']) ?></td>
                                            <td><span class="badge badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                                            <td><a href="/admin/order.php?id=<?= (int) $o['id'] ?>" class="icon-btn"><i class="fa-solid fa-eye"></i></a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head"><h2>Catalog</h2></div>
                    <p style="color:var(--text-muted);"><?= $menuItemCount ?> menu items published. <a href="/admin/menu.php" class="text-link">Manage menu <i class="fa-solid fa-arrow-right"></i></a></p>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
