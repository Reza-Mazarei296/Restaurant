<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/constants.php';

header('Content-Type: application/json');

function json_fail(string $message, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_fail('Invalid request method.', 405);
}

$user = current_user();
if (!$user) {
    json_fail('Please log in to place an order.', 401);
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload) || empty($payload['items']) || !is_array($payload['items'])) {
    json_fail('Your cart is empty.');
}

$fulfillment = in_array($payload['fulfillment'] ?? '', ['pickup', 'delivery'], true) ? $payload['fulfillment'] : 'pickup';

$menuStmt = db()->prepare('SELECT * FROM menu_items WHERE id = ? AND is_available = 1');
$byoStmt = db()->prepare('SELECT * FROM byo_options WHERE id = ?');

$orderItems = [];
$subtotal = 0.0;

foreach ($payload['items'] as $line) {
    $qty = max(1, min(20, (int) ($line['qty'] ?? 1)));

    if (!empty($line['isByo'])) {
        $unitPrice = BYO_BASE_PRICE;
        $labels = [];
        foreach ((array) ($line['optionIds'] ?? []) as $optId) {
            $byoStmt->execute([(int) $optId]);
            $opt = $byoStmt->fetch();
            if ($opt) {
                $unitPrice += (float) $opt['price_delta'];
                $labels[] = $opt['label'];
            }
        }
        $orderItems[] = [
            'menu_item_id' => null,
            'name' => 'Build-Your-Own Burger',
            'unit_price' => $unitPrice,
            'qty' => $qty,
            'note' => implode(', ', $labels),
        ];
        $subtotal += $unitPrice * $qty;
        continue;
    }

    $menuStmt->execute([(int) ($line['id'] ?? 0)]);
    $item = $menuStmt->fetch();
    if (!$item) {
        continue; // silently skip unknown/removed items
    }
    $orderItems[] = [
        'menu_item_id' => (int) $item['id'],
        'name' => $item['name'],
        'unit_price' => (float) $item['price'],
        'qty' => $qty,
        'note' => null,
    ];
    $subtotal += (float) $item['price'] * $qty;
}

if (empty($orderItems)) {
    json_fail('None of the items in your cart could be found.');
}

$pdo = db();
$pdo->beginTransaction();
try {
    $pdo->prepare('INSERT INTO orders (user_id, status, fulfillment, subtotal) VALUES (?, ?, ?, ?)')
        ->execute([$user['id'], 'pending', $fulfillment, round($subtotal, 2)]);
    $orderId = (int) $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, name, unit_price, qty, note) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($orderItems as $oi) {
        $itemStmt->execute([$orderId, $oi['menu_item_id'], $oi['name'], $oi['unit_price'], $oi['qty'], $oi['note']]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    json_fail('Could not save your order. Please try again.', 500);
}

echo json_encode(['success' => true, 'order_id' => $orderId]);
