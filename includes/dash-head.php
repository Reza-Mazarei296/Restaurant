<?php
/**
 * Shared dashboard shell (sidebar + topbar) for /account and /admin areas.
 * Expects: $pageTitle, $dashActive (slug of active nav item), $dashHeading.
 */
$user = current_user();
$isAdmin = $user && $user['role'] === 'admin';
$root = $isAdmin ? '/admin' : '/account';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title><?= e($pageTitle ?? 'Dashboard') ?> | Blaze &amp; Bun</title>
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8D%94%3C/text%3E%3C/svg%3E" />
        <link rel="stylesheet" href="/assets/css/style.css" />
        <link rel="stylesheet" href="/assets/css/app.css" />
        <link rel="stylesheet" href="/assets/Fonts/FontAwesome.Pro.7.0.0/css/all.css" />
    </head>
    <body class="font_bebas">
        <div class="dash-shell">
            <aside class="dash-sidebar" id="dash-sidebar">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <nav class="dash-nav">
                    <?php if ($isAdmin): ?>
                        <a href="/admin/index.php" class="<?= $dashActive === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                        <a href="/admin/menu.php" class="<?= $dashActive === 'menu' ? 'active' : '' ?>"><i class="fa-solid fa-burger"></i> Menu Items</a>
                        <a href="/admin/categories.php" class="<?= $dashActive === 'categories' ? 'active' : '' ?>"><i class="fa-solid fa-tags"></i> Categories</a>
                        <a href="/admin/orders.php" class="<?= $dashActive === 'orders' ? 'active' : '' ?>"><i class="fa-solid fa-receipt"></i> Orders</a>
                        <a href="/admin/clients.php" class="<?= $dashActive === 'clients' ? 'active' : '' ?>"><i class="fa-solid fa-users"></i> Clients</a>
                    <?php else: ?>
                        <a href="/account/index.php" class="<?= $dashActive === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                        <a href="/account/orders.php" class="<?= $dashActive === 'orders' ? 'active' : '' ?>"><i class="fa-solid fa-receipt"></i> My Orders</a>
                        <a href="/account/profile.php" class="<?= $dashActive === 'profile' ? 'active' : '' ?>"><i class="fa-solid fa-user"></i> My Profile</a>
                    <?php endif; ?>
                </nav>
                <div class="dash-sidebar-foot">
                    <a href="/index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a>
                    <a href="/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
                </div>
            </aside>

            <main class="dash-main">
                <div class="dash-topbar">
                    <button type="button" class="dash-mobile-toggle" id="dash-sidebar-toggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
                    <h1><?= e($dashHeading ?? $pageTitle ?? '') ?></h1>
                    <span style="color:var(--text-muted);font-size:14px;">Hi, <?= e($user['name'] ?? '') ?></span>
                </div>
