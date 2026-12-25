<?php
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'About Us | Blaze & Bun';
$pageDescription = "From a single food truck in 2013 to Austin's favorite flame-grilled burger joint. Meet the team behind Blaze & Bun and see what makes our kitchen different.";
$activeNav = 'about';
$bodyClass = 'font_bebas page-has-banner';

require __DIR__ . '/includes/head.php';
?>

        <section class="page-banner" style="background-image:url('assets/images/cheeseburger-bacon-fries-lygoqr48.jpg')">
            <div class="container">
                <div class="breadcrumb"><a href="/index.php">Home</a> <i class="fa-solid fa-chevron-right" style="font-size:9px;"></i> About</div>
                <h1>Our Story</h1>
                <p>From a single food truck to a neighborhood institution &mdash; here's how Blaze &amp; Bun came to be.</p>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="split">
                    <div class="split-media reveal">
                        <img src="assets/images/special-02.jpg" alt="Fresh burger ingredients prepped in the kitchen" />
                        <div class="split-badge">
                            <strong>2013</strong>
                            <span>Est. in Austin</span>
                        </div>
                    </div>
                    <div class="reveal reveal-delay-1">
                        <span class="split-eyebrow font_pac">How it started</span>
                        <h2>One Truck, One<br />Flat-Top Grill</h2>
                        <p>Blaze &amp; Bun began in 2013 as a single food truck parked outside a warehouse district in East Austin. Founder Jamie Ortiz had one rule: every patty gets smashed fresh on a screaming-hot flat-top, no exceptions, no shortcuts.</p>
                        <p>Word spread fast. Within two years the truck had a lunch line around the block, and by 2017 Blaze &amp; Bun opened its first storefront a few streets over &mdash; same grill, same recipe, just more seats.</p>
                        <p>Today we still cook the same way we did from the truck window: small batches, high heat, and a sauce recipe only three people know by heart.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--cream">
            <div class="container">
                <div class="split">
                    <div class="reveal">
                        <span class="split-eyebrow font_pac">What makes us different</span>
                        <h2>Quality You Can<br />Actually Taste</h2>
                        <p>We don't cut corners, and it shows in every bite. Here's what's non-negotiable in our kitchen, every single day.</p>
                        <ul class="check-list">
                            <li><i class="fa-solid fa-check"></i> Beef sourced from a family-run Texas ranch, ground in-house</li>
                            <li><i class="fa-solid fa-check"></i> Buns baked fresh each morning by a bakery two blocks away</li>
                            <li><i class="fa-solid fa-check"></i> Potatoes hand-cut daily, double-fried for the perfect crunch</li>
                            <li><i class="fa-solid fa-check"></i> Sauces, pickles and slaw made from scratch, weekly</li>
                            <li><i class="fa-solid fa-check"></i> Nothing sits under a heat lamp &mdash; it's cooked when you order</li>
                        </ul>
                        <a href="/menu.php" class="btn btn-primary">See the Menu</a>
                    </div>
                    <div class="split-media reverse reveal reveal-delay-1">
                        <div style="background:linear-gradient(145deg, var(--cream-dark), var(--white)); border-radius:var(--radius-lg); height:520px; display:flex; align-items:center; justify-content:center; box-shadow:var(--shadow-lg);">
                            <img src="assets/images/about-bg.png" alt="Fresh-stacked signature burger" style="width:78%; height:auto; filter:drop-shadow(0 20px 30px rgba(0,0,0,.25));" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">What we stand for</span>
                    <h2>Our Values</h2>
                </div>
                <div class="category-grid">
                    <div class="category-card reveal reveal-delay-1" style="cursor:default;">
                        <div class="category-card-img"><i class="fa-solid fa-fire" style="font-size:54px;color:var(--red);"></i></div>
                        <h3>Fire &amp; Craft</h3>
                        <span>Flame-grilled technique, never a microwave in sight.</span>
                    </div>
                    <div class="category-card reveal reveal-delay-2" style="cursor:default;">
                        <div class="category-card-img"><i class="fa-solid fa-wheat-awn" style="font-size:54px;color:var(--red);"></i></div>
                        <h3>Local &amp; Fresh</h3>
                        <span>Texas beef, local bakery buns, seasonal produce.</span>
                    </div>
                    <div class="category-card reveal reveal-delay-3" style="cursor:default;">
                        <div class="category-card-img"><i class="fa-solid fa-mortar-pestle" style="font-size:54px;color:var(--red);"></i></div>
                        <h3>Scratch Kitchen</h3>
                        <span>Every sauce, pickle and slaw made in-house, weekly.</span>
                    </div>
                    <div class="category-card reveal reveal-delay-4" style="cursor:default;">
                        <div class="category-card-img"><i class="fa-solid fa-handshake-angle" style="font-size:54px;color:var(--red);"></i></div>
                        <h3>Community First</h3>
                        <span>Sponsoring local little leagues since day one.</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--cream">
            <div class="container">
                <div class="split">
                    <div class="split-media reveal">
                        <img src="assets/images/client-03.jpg" alt="Jamie Ortiz, founder and head grillmaster" style="height:420px;object-position:top center;" />
                    </div>
                    <div class="reveal reveal-delay-1">
                        <span class="split-eyebrow font_pac">Meet the grillmaster</span>
                        <h2>Jamie Ortiz,<br />Founder</h2>
                        <p>"I grew up flipping burgers at my uncle's diner on weekends. Blaze &amp; Bun is everything I learned there, done the way I always wished someone would: fresh, fast, and without pretending to be fancy. We're not reinventing the burger &mdash; we're just refusing to phone it in."</p>
                        <div class="signature">
                            <div>
                                <strong>Jamie Ortiz</strong>
                                <span>Founder &amp; Head Grillmaster, est. 2013</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">A peek inside</span>
                    <h2>From Our Kitchen</h2>
                </div>
                <div class="gallery-grid reveal">
                    <a href="assets/images/pexels-photo-2983098.png" class="span-2 span-row-2" target="_blank" rel="noopener"><img src="assets/images/pexels-photo-2983098.png" alt="Flame-grilled signature burger" loading="lazy" /></a>
                    <a href="assets/images/special-02.jpg" target="_blank" rel="noopener"><img src="assets/images/special-02.jpg" alt="Fresh ingredients on the prep table" loading="lazy" /></a>
                    <a href="assets/images/category-04.png" target="_blank" rel="noopener"><img src="assets/images/category-04.png" alt="Hand-cut fries" loading="lazy" /></a>
                    <a href="assets/images/today-03.png" target="_blank" rel="noopener"><img src="assets/images/today-03.png" alt="Chocolate shake" loading="lazy" /></a>
                    <a href="assets/images/special-03.jpg" class="span-2" target="_blank" rel="noopener"><img src="assets/images/special-03.jpg" alt="Burger and fries on the board" loading="lazy" /></a>
                    <a href="assets/images/cheeseburger-bacon-fries-lygoqr48.jpg" target="_blank" rel="noopener"><img src="assets/images/cheeseburger-bacon-fries-lygoqr48.jpg" alt="Bacon cheeseburger close up" loading="lazy" /></a>
                </div>
            </div>
        </section>

        <section class="cta-banner" style="background-image:url('assets/images/special-03.jpg')">
            <div class="container reveal">
                <span class="eyebrow font_pac">Come say hi</span>
                <h2>We'd Love To<br />Feed You</h2>
                <div class="btn-row">
                    <a href="/menu.php" class="btn btn-primary">View Menu</a>
                    <a href="/contact.php" class="btn btn-outline">Get Directions</a>
                </div>
            </div>
        </section>

<?php require __DIR__ . '/includes/foot.php'; ?>
