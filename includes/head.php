<?php
/**
 * Shared page head + topbar + nav + mobile nav.
 * Expects (all optional except $pageTitle): $pageTitle, $pageDescription,
 * $activeNav ('home'|'menu'|'about'|'contact'), $bodyClass.
 */
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? 'font_bebas';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title><?= e($pageTitle ?? 'Blaze & Bun') ?></title>
        <meta name="description" content="<?= e($pageDescription ?? '') ?>" />
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8D%94%3C/text%3E%3C/svg%3E" />
        <link rel="stylesheet" href="/assets/css/style.css" />
        <?php foreach ($extraCss ?? [] as $cssHref): ?>
            <link rel="stylesheet" href="<?= e($cssHref) ?>" />
        <?php endforeach; ?>
        <link rel="stylesheet" href="/assets/Fonts/FontAwesome.Pro.7.0.0/css/all.css" />
    </head>
    <body class="<?= e($bodyClass) ?>">
        <div class="topbar">
            <div class="container">
                <div class="topbar-info">
                    <a href="tel:+15552137744"><i class="fa-solid fa-phone"></i> (555) 213-7744</a>
                    <span><i class="fa-solid fa-location-dot"></i> 118 Ember Street, Austin, TX</span>
                    <span><i class="fa-solid fa-clock"></i> Open Daily · 11AM&ndash;10PM</span>
                </div>
                <div class="topbar-social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>

        <header class="site-header">
            <div class="container">
                <div class="nav-content">
                    <a href="/index.php" class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</a>
                    <nav class="nav-items" aria-label="Primary">
                        <a href="/index.php" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Home</a>
                        <a href="/menu.php" class="<?= $activeNav === 'menu' ? 'active' : '' ?>">Menu</a>
                        <a href="/about.php" class="<?= $activeNav === 'about' ? 'active' : '' ?>">About</a>
                        <a href="/contact.php" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">Contact</a>
                        <?php if ($user): ?>
                            <a href="/<?= $user['role'] === 'admin' ? 'admin/index.php' : 'account/index.php' ?>" class="<?= $activeNav === 'account' ? 'active' : '' ?>"><?= $user['role'] === 'admin' ? 'Admin' : 'My Account' ?></a>
                        <?php else: ?>
                            <a href="/login.php" class="<?= $activeNav === 'login' ? 'active' : '' ?>">Login</a>
                        <?php endif; ?>
                    </nav>
                    <div class="nav-actions">
                        <button type="button" class="nav-icon-btn" data-cart-open aria-label="Open cart">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span class="cart-count" data-cart-count>0</span>
                        </button>
                        <a href="/menu.php" class="btn btn-primary btn-sm">Order Online</a>
                        <button type="button" class="nav-toggle" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
                    </div>
                </div>
            </div>
        </header>

        <div class="mobile-nav-backdrop"></div>
        <nav class="mobile-nav" aria-label="Mobile">
            <div class="mobile-nav-top">
                <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                <button type="button" class="mobile-nav-close" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <a href="/index.php" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Home</a>
            <a href="/menu.php" class="<?= $activeNav === 'menu' ? 'active' : '' ?>">Menu</a>
            <a href="/about.php" class="<?= $activeNav === 'about' ? 'active' : '' ?>">About</a>
            <a href="/contact.php" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">Contact</a>
            <?php if ($user): ?>
                <a href="/<?= $user['role'] === 'admin' ? 'admin/index.php' : 'account/index.php' ?>"><?= $user['role'] === 'admin' ? 'Admin' : 'My Account' ?></a>
                <a href="/logout.php">Log Out</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Create Account</a>
            <?php endif; ?>
            <div class="mobile-nav-foot">
                <p><i class="fa-solid fa-phone"></i>&nbsp; (555) 213-7744<br />118 Ember Street, Austin, TX</p>
                <a href="/menu.php" class="btn btn-primary btn-block">Order Online</a>
                <div class="mobile-nav-social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </nav>
