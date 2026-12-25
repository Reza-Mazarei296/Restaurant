<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/constants.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_verify();
    db()->prepare('DELETE FROM menu_items WHERE id = ?')->execute([(int) $_POST['delete_id']]);
    flash_set('success', 'Menu item deleted.');
    redirect('/admin/menu.php');
}

$success = flash_get('success');
$items = db()->query('
    SELECT m.*, c.name AS category_name
    FROM menu_items m JOIN categories c ON c.id = m.category_id
    ORDER BY c.sort_order, m.sort_order
')->fetchAll();

$pageTitle = 'Menu Items';
$dashHeading = 'Menu Items';
$dashActive = 'menu';
require __DIR__ . '/../includes/dash-head.php';
?>
                <?php if ($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($success) ?></div><?php endif; ?>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <h2>All Menu Items</h2>
                        <a href="/admin/menu-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Item</a>
                    </div>
                    <div class="dash-table-wrap">
                        <table class="dash-table">
                            <thead>
                                <tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Tag</th><th>Available</th><th></th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><img src="/<?= e($item['image']) ?>" alt=""></td>
                                        <td><?= e($item['name']) ?></td>
                                        <td><?= e($item['category_name']) ?></td>
                                        <td><?= money((float) $item['price']) ?></td>
                                        <td><?= $item['tag'] ? e($item['tag']) : '&mdash;' ?></td>
                                        <td><?= $item['is_available'] ? '<span class="badge badge-completed">Yes</span>' : '<span class="badge badge-inactive">No</span>' ?></td>
                                        <td>
                                            <div class="dash-table-actions">
                                                <a href="/admin/menu-edit.php?id=<?= (int) $item['id'] ?>" class="icon-btn"><i class="fa-solid fa-pen"></i></a>
                                                <form method="post" onsubmit="return confirm('Delete this item?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="delete_id" value="<?= (int) $item['id'] ?>">
                                                    <button type="submit" class="icon-btn danger"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
