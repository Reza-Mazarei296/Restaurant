<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$errors = [];
$success = flash_get('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (isset($_POST['add_category'])) {
        $name = trim($_POST['name'] ?? '');
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
        if ($name === '' || $slug === '') {
            $errors[] = 'Please enter a category name.';
        } else {
            $maxOrder = (int) db()->query('SELECT COALESCE(MAX(sort_order),0) FROM categories')->fetchColumn();
            try {
                db()->prepare('INSERT INTO categories (slug, name, sort_order) VALUES (?, ?, ?)')
                    ->execute([$slug, $name, $maxOrder + 1]);
                flash_set('success', 'Category added.');
                redirect('/admin/categories.php');
            } catch (Throwable $e) {
                $errors[] = 'A category with a similar name already exists.';
            }
        }
    }

    if (isset($_POST['rename_id'])) {
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            db()->prepare('UPDATE categories SET name = ? WHERE id = ?')->execute([$name, (int) $_POST['rename_id']]);
            flash_set('success', 'Category renamed.');
        }
        redirect('/admin/categories.php');
    }

    if (isset($_POST['delete_id'])) {
        $catId = (int) $_POST['delete_id'];
        $countStmt = db()->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id = ?');
        $countStmt->execute([$catId]);
        if ((int) $countStmt->fetchColumn() > 0) {
            $errors[] = 'Move or delete the items in this category before removing it.';
        } else {
            db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$catId]);
            flash_set('success', 'Category removed.');
            redirect('/admin/categories.php');
        }
    }
}

$categories = db()->query('
    SELECT c.*, (SELECT COUNT(*) FROM menu_items m WHERE m.category_id = c.id) AS item_count
    FROM categories c ORDER BY c.sort_order
')->fetchAll();

$pageTitle = 'Categories';
$dashHeading = 'Categories';
$dashActive = 'categories';
require __DIR__ . '/../includes/dash-head.php';
?>
                <?php if ($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= e($success) ?></div><?php endif; ?>
                <?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>

                <div class="dash-panel">
                    <div class="dash-panel-head"><h2>Add Category</h2></div>
                    <form method="post" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                        <?= csrf_field() ?>
                        <div class="form-field" style="flex:1;min-width:220px;margin-bottom:0;">
                            <label for="name">Category name</label>
                            <input type="text" id="name" name="name" placeholder="e.g. Desserts" required />
                        </div>
                        <button type="submit" name="add_category" value="1" class="btn btn-primary">Add Category</button>
                    </form>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-head"><h2>All Categories</h2></div>
                    <div class="dash-table-wrap">
                        <table class="dash-table">
                            <thead><tr><th>Name</th><th>Slug</th><th>Items</th><th></th></tr></thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td style="min-width:200px;">
                                            <form method="post" style="display:flex;gap:8px;">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="rename_id" value="<?= (int) $cat['id'] ?>">
                                                <input type="text" name="name" value="<?= e($cat['name']) ?>" style="padding:6px 10px;border:1px solid var(--line);border-radius:var(--radius-sm);">
                                                <button type="submit" class="icon-btn"><i class="fa-solid fa-floppy-disk"></i></button>
                                            </form>
                                        </td>
                                        <td><?= e($cat['slug']) ?></td>
                                        <td><?= (int) $cat['item_count'] ?></td>
                                        <td>
                                            <form method="post" onsubmit="return confirm('Remove this category?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="delete_id" value="<?= (int) $cat['id'] ?>">
                                                <button type="submit" class="icon-btn danger"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
