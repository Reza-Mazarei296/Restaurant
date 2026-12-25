<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$item = null;
if ($id) {
    $stmt = db()->prepare('SELECT * FROM menu_items WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash_set('success', 'Item not found.');
        redirect('/admin/menu.php');
    }
}

$categories = db()->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();

// Images already present in assets/images, so the admin can pick a real photo
// instead of needing an upload pipeline.
$imageDir = __DIR__ . '/../assets/images';
$availableImages = [];
foreach (scandir($imageDir) as $f) {
    if (preg_match('/\.(png|jpe?g|webp)$/i', $f)) {
        $availableImages[] = 'assets/images/' . $f;
    }
}
sort($availableImages);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $image = $_POST['image'] ?? '';
    $tag = trim($_POST['tag'] ?? '');
    $rating = (float) ($_POST['rating'] ?? 4.5);
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

    if ($name === '') $errors[] = 'Name is required.';
    if ($price <= 0) $errors[] = 'Price must be greater than zero.';
    if (!in_array($image, $availableImages, true)) $errors[] = 'Please choose a valid image.';
    if (!array_filter($categories, fn($c) => (int) $c['id'] === $categoryId)) $errors[] = 'Please choose a category.';

    if (!$errors) {
        if ($item) {
            db()->prepare('UPDATE menu_items SET category_id=?, name=?, description=?, price=?, image=?, tag=?, rating=?, is_available=?, is_featured=? WHERE id=?')
                ->execute([$categoryId, $name, $description, $price, $image, $tag ?: null, $rating, $isAvailable, $isFeatured, $item['id']]);
            flash_set('success', 'Menu item updated.');
        } else {
            db()->prepare('INSERT INTO menu_items (category_id, name, description, price, image, tag, rating, is_available, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 999)')
                ->execute([$categoryId, $name, $description, $price, $image, $tag ?: null, $rating, $isAvailable, $isFeatured]);
            flash_set('success', 'Menu item added.');
        }
        redirect('/admin/menu.php');
    }
}

$v = fn($field, $default = '') => e((string) ($_POST[$field] ?? $item[$field] ?? $default));

$pageTitle = $item ? 'Edit Menu Item' : 'Add Menu Item';
$dashHeading = $item ? 'Edit Menu Item' : 'Add Menu Item';
$dashActive = 'menu';
require __DIR__ . '/../includes/dash-head.php';
?>
                <?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>

                <div class="dash-panel">
                    <form method="post" class="dash-form">
                        <?= csrf_field() ?>
                        <div class="form-grid">
                            <div class="form-field full">
                                <label for="name">Item name</label>
                                <input type="text" id="name" name="name" value="<?= $v('name') ?>" required />
                            </div>
                            <div class="form-field full">
                                <label for="description">Description</label>
                                <textarea id="description" name="description"><?= $v('description') ?></textarea>
                            </div>
                            <div class="form-field">
                                <label for="category_id">Category</label>
                                <select id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int) $cat['id'] ?>" <?= (isset($_POST['category_id']) ? (int) $_POST['category_id'] : ($item['category_id'] ?? 0)) === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-field">
                                <label for="price">Price ($)</label>
                                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= $v('price', '0.00') ?>" required />
                            </div>
                            <div class="form-field">
                                <label for="tag">Tag (optional)</label>
                                <select id="tag" name="tag">
                                    <?php foreach (['' => 'None', 'Best Seller' => 'Best Seller', 'New' => 'New', 'Spicy' => 'Spicy', 'Veg' => 'Veg'] as $val => $label): ?>
                                        <option value="<?= e($val) ?>" <?= ($_POST['tag'] ?? $item['tag'] ?? '') === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-field">
                                <label for="rating">Rating (0&ndash;5)</label>
                                <input type="number" id="rating" name="rating" step="0.1" min="0" max="5" value="<?= $v('rating', '4.5') ?>" />
                            </div>
                            <div class="form-field full">
                                <label for="image">Image</label>
                                <select id="image" name="image" required>
                                    <?php foreach ($availableImages as $img): ?>
                                        <option value="<?= e($img) ?>" <?= ($_POST['image'] ?? $item['image'] ?? '') === $img ? 'selected' : '' ?>><?= e(basename($img)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-field">
                                <label><input type="checkbox" name="is_available" value="1" <?= (isset($_POST['is_available']) || (!isset($_POST['name']) && ($item['is_available'] ?? 1))) ? 'checked' : '' ?> style="width:auto;margin-right:8px;"> Available on menu</label>
                            </div>
                            <div class="form-field">
                                <label><input type="checkbox" name="is_featured" value="1" <?= (isset($_POST['is_featured']) || (!isset($_POST['name']) && ($item['is_featured'] ?? 0))) ? 'checked' : '' ?> style="width:auto;margin-right:8px;"> Feature on homepage</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><?= $item ? 'Save Changes' : 'Add Item' ?></button>
                        <a href="/admin/menu.php" class="btn btn-outline-dark">Cancel</a>
                    </form>
                </div>
<?php require __DIR__ . '/../includes/dash-foot.php'; ?>
