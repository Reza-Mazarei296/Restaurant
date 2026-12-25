<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$orderId = (int) ($_GET['id'] ?? 0);
$validStatuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $status = $_POST['status'] ?? '';
    if (in_array($status, $validStatuses, true)) {
        db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, $orderId]);
        flash_set('success', 'Order status updated.');
    }
    redirect('/admin/order.php?id=' . $orderId);
}

$stmt = db()->prepare('SELECT o.*, u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone, u.address AS customer_address FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?');
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    flash_set('success', 'Order not found.');
    redirect('/admin/orders.php');
}

$itemsStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();
$success = flash_get('success');

$pageTitle = 'Order #' . $orderId;
$dashHeading = 'Order #' . $orderId;
$dashActive = 'orders';
require __DIR__ . '/../includes/dash-head.php';
?>
                <?php if ($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($success) ?></div><?php endif; ?>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>Customer</h2>
                    </div>
                    <p><strong><?= e($order['customer_name']) ?></strong></p>
                    <p style="color:var(--text-muted);font-size:14px;"><?= e($order['customer_email']) ?><?php if ($order['customer_phone']): ?> &middot; <?= e($order['customer_phone']) ?><?php endif; ?></p>
                    <?php if ($order['customer_address']): ?><p style="color:var(--text-muted);font-size:14px;"><?= e($order['customer_address']) ?></p><?php endif; ?>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>Order Items</h2>
                        <span style="color:var(--text-muted);font-size:13px;text-transform:capitalize;"><?= e($order['fulfillment']) ?> &middot; placed <?= e(date('M j, Y g:ia', strtotime($order['created_at']))) ?></span>
                    </div>
                    <table class="order-detail-items">
                        <thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th style="text-align:right;">Total</th></tr></thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td><?= e($it['name']) ?><?php if ($it['note']): ?><br><small style="color:var(--text-muted);"><?= e($it['note']) ?></small><?php endif; ?></td>
                                    <td><?= (int) $it['qty'] ?></td>
                                    <td><?= money((float) $it['unit_price']) ?></td>
                                    <td style="text-align:right;"><?= money((float) $it['unit_price'] * (int) $it['qty']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="display:flex;justify-content:flex-end;margin-top:16px;font-family:var(--font-display);font-size:22px;">
                        Subtotal&nbsp;<span style="color:var(--red);margin-left:10px;"><?= money((float) $order['subtotal']) ?></span>
                    </div>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head"><h2>Update Status</h2></div>
                    <form method="post" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                        <?= csrf_field() ?>
                        <select name="status" class="status-select">
                            <?php foreach ($validStatuses as $s): ?>
                                <option value="<?= e($s) ?>" <?= $order['status'] === $s ? 'selected' : '' ?> style="text-transform:capitalize;"><?= e(ucfirst($s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </form>
                </div>

                <a href="/admin/orders.php" class="text-link"><i class="fa-solid fa-arrow-left"></i> Back to Orders</a>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
