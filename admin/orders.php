<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$statusFilter = $_GET['status'] ?? 'all';
$validStatuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];

$sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email FROM orders o JOIN users u ON u.id = o.user_id";
$params = [];
if (in_array($statusFilter, $validStatuses, true)) {
    $sql .= ' WHERE o.status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY o.id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Orders';
$dashHeading = 'Orders';
$dashActive = 'orders';
require __DIR__ . '/../includes/dash-head.php';
?>
                <div class="filter-tabs reveal" style="justify-content:flex-start;margin-bottom:24px;">
                    <a href="/admin/orders.php" class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-dark' ?>">All</a>
                    <?php foreach ($validStatuses as $s): ?>
                        <a href="/admin/orders.php?status=<?= e($s) ?>" class="btn btn-sm <?= $statusFilter === $s ? 'btn-primary' : 'btn-outline-dark' ?>" style="text-transform:capitalize;"><?= e($s) ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="dash-panel">
                    <?php if (!$orders): ?>
                        <div class="empty-state"><i class="fa-solid fa-receipt"></i><p>No orders found.</p></div>
                    <?php else: ?>
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Fulfillment</th><th>Total</th><th>Status</th><th></th></tr></thead>
                                <tbody>
                                    <?php foreach ($orders as $o): ?>
                                        <tr>
                                            <td>#<?= (int) $o['id'] ?></td>
                                            <td><?= e($o['customer_name']) ?><br><small style="color:var(--text-muted);"><?= e($o['customer_email']) ?></small></td>
                                            <td><?= e(date('M j, Y g:ia', strtotime($o['created_at']))) ?></td>
                                            <td style="text-transform:capitalize;"><?= e($o['fulfillment']) ?></td>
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
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
