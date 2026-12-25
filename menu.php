<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/config/constants.php';

$pageTitle = 'Menu | Blaze & Bun';
$pageDescription = 'Browse the full Blaze & Bun menu: smash burgers, hot dogs, sausage bites, fries, shakes and a build-your-own burger bar. Add items to your cart and order online.';
$activeNav = 'menu';
$bodyClass = 'font_bebas page-has-banner';

$categories = db()->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
$itemsStmt = db()->prepare('SELECT * FROM menu_items WHERE category_id = ? AND is_available = 1 ORDER BY sort_order');

$byoOptions = db()->query('SELECT * FROM byo_options ORDER BY group_name, sort_order')->fetchAll();
$byoGroups = [];
foreach ($byoOptions as $opt) {
    $byoGroups[$opt['group_name']]['label'] = $opt['group_label'];
    $byoGroups[$opt['group_name']]['options'][] = $opt;
}
$groupOrder = ['bun', 'patty', 'cheese', 'topping', 'sauce'];

require __DIR__ . '/includes/head.php';
?>

        <section class="page-banner" style="background-image:url('assets/images/special-03.jpg')">
            <div class="container">
                <div class="breadcrumb"><a href="/index.php">Home</a> <i class="fa-solid fa-chevron-right" style="font-size:9px;"></i> Menu</div>
                <h1>Our Menu</h1>
                <p>Flame-grilled burgers, loaded dogs, crispy sides and thick shakes &mdash; made to order, every time.</p>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="filter-tabs reveal">
                    <button type="button" class="active" data-filter="all">All</button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" data-filter="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($categories as $cat): ?>
                    <?php $itemsStmt->execute([$cat['id']]); $items = $itemsStmt->fetchAll(); ?>
                    <div data-menu-group="<?= e($cat['slug']) ?>" id="<?= e($cat['slug']) ?>">
                        <div class="menu-section-title"><h3><?= e($cat['name']) ?></h3></div>
                        <div class="menu-grid">
                            <?php foreach ($items as $item): ?>
                                <?php $photo = is_photo_image($item['image']); ?>
                                <div class="menu-card reveal">
                                    <div class="menu-card-media<?= $photo ? ' menu-card-media--photo' : '' ?>">
                                        <?php if ($item['tag']): ?>
                                            <span class="menu-card-tag <?= e(tag_class($item['tag'])) ?>"><?= e($item['tag']) ?></span>
                                        <?php endif; ?>
                                        <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>" />
                                    </div>
                                    <div class="menu-card-body">
                                        <div class="menu-card-head"><h4><?= e($item['name']) ?></h4><span class="price"><?= money((float) $item['price']) ?></span></div>
                                        <p><?= e($item['description']) ?></p>
                                        <div class="menu-card-foot">
                                            <span class="stars"><?= star_markup((float) $item['rating']) ?></span>
                                            <button type="button" class="add-to-cart" data-id="<?= (int) $item['id'] ?>" data-name="<?= e($item['name']) ?>" data-price="<?= e((string) $item['price']) ?>" data-img="<?= e($item['image']) ?>"><i class="fa-solid fa-plus"></i> Add</button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section section--cream">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">Your burger, your rules</span>
                    <h2>Build Your Own</h2>
                    <p>Pick a bun, a patty and stack it exactly how you like it. Price updates as you go.</p>
                </div>
                <div class="byo-grid reveal" data-base-price="<?= BYO_BASE_PRICE ?>">
                    <div>
                        <?php foreach ($groupOrder as $i => $groupKey): ?>
                            <?php if (!isset($byoGroups[$groupKey])) continue; ?>
                            <div class="byo-group">
                                <h4><span class="step"><?= $i + 1 ?></span> <?= e($byoGroups[$groupKey]['label']) ?></h4>
                                <div class="byo-options">
                                    <?php foreach ($byoGroups[$groupKey]['options'] as $j => $opt): ?>
                                        <label>
                                            <input
                                                type="<?= e($opt['input_type']) ?>"
                                                name="<?= $opt['input_type'] === 'radio' ? e($groupKey) : '' ?>"
                                                data-option-id="<?= (int) $opt['id'] ?>"
                                                data-price="<?= e((string) $opt['price_delta']) ?>"
                                                data-label="<?= e($opt['label']) ?>"
                                                data-short="<?= e($opt['label']) ?>"
                                                <?= ($opt['input_type'] === 'radio' && $j === 0) ? 'checked' : '' ?>
                                            />
                                            <span><?= e($opt['label']) ?><?php if ($opt['price_delta'] > 0): ?> <small>+<?= money((float) $opt['price_delta']) ?></small><?php endif; ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="byo-summary">
                        <h4>Your Build</h4>
                        <div class="byo-summary-list"></div>
                        <div class="byo-total"><span>Total</span><strong><?= money(BYO_BASE_PRICE) ?></strong></div>
                        <button type="button" class="btn btn-primary btn-block byo-add"><i class="fa-solid fa-cart-plus"></i> Add to Cart</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="section--tight">
            <div class="container">
                <div class="newsletter reveal">
                    <div>
                        <h3>Get the Blaze Drop</h3>
                        <p>New menu items, secret specials and the occasional free shake. No spam.</p>
                    </div>
                    <div>
                        <form class="newsletter-form">
                            <label class="sr-only" for="newsletter-email">Email address</label>
                            <input type="email" id="newsletter-email" placeholder="you@email.com" required />
                            <button type="submit">Sign Up</button>
                        </form>
                        <div class="newsletter-success"><i class="fa-solid fa-check"></i> You're on the list!</div>
                    </div>
                </div>
            </div>
        </section>

<?php require __DIR__ . '/includes/foot.php'; ?>
