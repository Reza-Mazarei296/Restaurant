<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$user = current_user();
$orderId = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $user['id']]);
$order = $stmt->fetch();

if (!$order) {
    flash_set('info', 'Order not found.');
    redirect('/account/orders.php');
}

$itemsStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

$pageTitle = 'Order #' . $orderId;
$dashHeading = 'Order #' . $orderId;
$dashActive = 'orders';
require __DIR__ . '/../includes/dash-head.php';
?>
                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>Order Details</h2>
                        <span class="badge badge-<?= e($order['status']) ?>"><?= e($order['status']) ?></span>
                    </div>
                    <p style="color:var(--text-muted);font-size:14px;margin-bottom:4px;">Placed <?= e(date('F j, Y \a\t g:ia', strtotime($order['created_at']))) ?></p>
                    <p style="color:var(--text-muted);font-size:14px;text-transform:capitalize;">Fulfillment: <?= e($order['fulfillment']) ?></p>

                    <table class="order-detail-items">
                        <thead>
                            <tr><th>Item</th><th>Qty</th><th>Unit Price</th><th style="text-align:right;">Total</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td>
                                        <?= e($it['name']) ?>
                                        <?php if ($it['note']): ?><br><small style="color:var(--text-muted);"><?= e($it['note']) ?></small><?php endif; ?>
                                    </td>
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

                <a href="/account/orders.php" class="text-link"><i class="fa-solid fa-arrow-left"></i> Back to My Orders</a>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
