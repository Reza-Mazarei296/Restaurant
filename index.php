<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/config/constants.php';

$pageTitle = 'Blaze & Bun | Flame-Grilled Burgers';
$pageDescription = 'Blaze & Bun is a flame-grilled burger joint serving smash burgers, hand-cut fries and thick shakes, made fresh daily. Order online for pickup or delivery.';
$activeNav = 'home';
$bodyClass = 'font_bebas';

$categories = db()->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
$featuredItems = db()->query("SELECT * FROM menu_items WHERE is_featured = 1 AND is_available = 1 ORDER BY sort_order")->fetchAll();

require __DIR__ . '/includes/head.php';
?>

        <!-- ===== hero ===== -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <span class="hero-eyebrow">Fired up fresh, every day</span>
                    <h1>GAME NIGHT.<br />WORKING LATE.<br /><em>ORDER NOW.</em></h1>
                    <p class="lede">Smash-pressed beef, toasted brioche and a sauce we won't shut up about. Blaze &amp; Bun fires up flame-grilled burgers made to order &mdash; never frozen, never rushed.</p>
                    <div class="hero-actions">
                        <a href="/menu.php" class="btn btn-primary">View Menu</a>
                        <a href="/menu.php" class="btn btn-outline">Order Online</a>
                    </div>
                    <div class="hero-meta">
                        <div>
                            <i class="fa-solid fa-stopwatch"></i>
                            <div><strong>12&ndash;15 min</strong><span>Average pickup time</span></div>
                        </div>
                        <div>
                            <i class="fa-solid fa-star"></i>
                            <div><strong>4.8 / 5</strong><span>From 1,200+ reviews</span></div>
                        </div>
                        <div>
                            <i class="fa-solid fa-beef"></i>
                            <div><strong>100%</strong><span>Fresh, never frozen</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="#categories" class="scroll-cue"><span>SCROLL</span><span class="dot-track"></span></a>
        </section>

        <div class="ticker">
            <div class="ticker-track">
                <span><i class="fa-solid fa-circle"></i> FLAME-GRILLED DAILY <i class="fa-solid fa-circle"></i> HAND-CUT FRIES <i class="fa-solid fa-circle"></i> LOCAL BAKERY BUNS <i class="fa-solid fa-circle"></i> NEVER FROZEN <i class="fa-solid fa-circle"></i> THICK SHAKES <i class="fa-solid fa-circle"></i> OPEN UNTIL 10PM</span>
                <span aria-hidden="true"><i class="fa-solid fa-circle"></i> FLAME-GRILLED DAILY <i class="fa-solid fa-circle"></i> HAND-CUT FRIES <i class="fa-solid fa-circle"></i> LOCAL BAKERY BUNS <i class="fa-solid fa-circle"></i> NEVER FROZEN <i class="fa-solid fa-circle"></i> THICK SHAKES <i class="fa-solid fa-circle"></i> OPEN UNTIL 10PM</span>
            </div>
        </div>

        <section class="section" id="categories">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">What are you craving?</span>
                    <h2>Browse the Menu</h2>
                    <p>Five stations, one grill. Pick a category and dig in.</p>
                </div>
                <div class="category-grid">
                    <?php foreach ($categories as $i => $cat): if ($i >= 4) break; ?>
                        <?php
                            $countStmt = db()->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id = ? AND is_available = 1');
                            $countStmt->execute([$cat['id']]);
                            $count = (int) $countStmt->fetchColumn();
                        ?>
                        <a href="/menu.php#<?= e($cat['slug']) ?>" class="category-card reveal reveal-delay-<?= $i + 1 ?>">
                            <div class="category-card-img"><img src="<?= e(category_icon($cat['slug'])) ?>" alt="<?= e($cat['name']) ?>" /></div>
                            <h3><?= e($cat['name']) ?></h3>
                            <span><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section section--cream">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">Hot right now</span>
                    <h2>This Week's Deals</h2>
                    <p>Limited-time combos, built to feed the crew.</p>
                </div>
                <div class="offers-grid">
                    <div class="offer-card offer-card--lg reveal" style="background-image:url('assets/images/special-03.jpg')">
                        <span class="offer-tag">Tuesday Only</span>
                        <h3>Double Trouble<br />Smash Combo</h3>
                        <p>Double smash patty, hand-cut fries and a 20oz fountain drink.</p>
                        <div class="offer-price">
                            <div><strong>$13.95</strong><del>$17.40</del></div>
                            <a href="/menu.php" class="btn btn-primary btn-sm">Order Now</a>
                        </div>
                    </div>
                    <div class="offer-stack">
                        <div class="offer-card reveal reveal-delay-1" style="background-image:url('assets/images/special-02.jpg')">
                            <span class="offer-tag">Build &amp; Save</span>
                            <h3>Build-Your-Own Bundle</h3>
                            <p>Any custom burger + side + shake</p>
                            <span class="yellow_color" style="font-family:var(--font-display);font-size:28px;">$12.99</span>
                        </div>
                        <div class="offer-card reveal reveal-delay-2" style="background-image:url('assets/images/cheeseburger-bacon-fries-lygoqr48.jpg')">
                            <span class="offer-tag">Feeds 4</span>
                            <h3>Family Feast</h3>
                            <p>4 burgers, 2 large fries, 4 drinks</p>
                            <span class="yellow_color" style="font-family:var(--font-display);font-size:28px;">$39.99</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="split">
                    <div class="split-media reveal">
                        <div style="background:linear-gradient(145deg, var(--cream-dark), var(--cream)); border-radius:var(--radius-lg); height:520px; display:flex; align-items:center; justify-content:center; box-shadow:var(--shadow-lg);">
                            <img src="assets/images/about-bg.png" alt="Blaze &amp; Bun signature burger" style="width:80%; height:auto; filter:drop-shadow(0 20px 30px rgba(0,0,0,.25));" />
                        </div>
                        <div class="split-badge">
                            <strong>12+</strong>
                            <span>Years Grilling</span>
                        </div>
                    </div>
                    <div class="reveal reveal-delay-1">
                        <span class="split-eyebrow font_pac">Our Story</span>
                        <h2>Flame-Grilled With<br />Texas Love</h2>
                        <p>What started as a single food truck outside an Austin parking lot in 2013 is now the neighborhood's favorite burger stop. The recipe hasn't changed: fresh-ground beef, a hot open flame, and buns baked daily by the bakery down the street.</p>
                        <ul class="check-list">
                            <li><i class="fa-solid fa-check"></i> Beef patties ground fresh every morning</li>
                            <li><i class="fa-solid fa-check"></i> Buns baked locally, delivered daily</li>
                            <li><i class="fa-solid fa-check"></i> Hand-cut fries, never frozen</li>
                            <li><i class="fa-solid fa-check"></i> Scratch-made sauces and dressings</li>
                        </ul>
                        <a href="/about.php" class="btn btn-primary">Our Story</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-banner">
            <div class="container reveal">
                <span class="eyebrow font_pac">Hungry already?</span>
                <h2>Order For Pickup<br />or Delivery</h2>
                <div class="btn-row">
                    <a href="/menu.php" class="btn btn-primary">Start Your Order</a>
                    <a href="/contact.php" class="btn btn-outline">Find Our Location</a>
                </div>
            </div>
        </section>

        <section class="section stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item reveal reveal-delay-1"><i class="fa-solid fa-burger"></i><strong>500+</strong><span>Burgers Served Daily</span></div>
                    <div class="stat-item reveal reveal-delay-2"><i class="fa-solid fa-calendar-days"></i><strong>12+</strong><span>Years in Austin</span></div>
                    <div class="stat-item reveal reveal-delay-3"><i class="fa-solid fa-leaf"></i><strong>100%</strong><span>Fresh, Never Frozen</span></div>
                    <div class="stat-item reveal reveal-delay-4"><i class="fa-solid fa-star"></i><strong>4.8</strong><span>Average Rating</span></div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-head-row reveal">
                    <div class="section-title">
                        <span class="eyebrow">Tasty &amp; crunchy</span>
                        <h2>Fan Favorites</h2>
                        <p>The dishes our regulars order on repeat.</p>
                    </div>
                    <a href="/menu.php" class="text-link">Full Menu <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="menu-grid">
                    <?php foreach ($featuredItems as $item): ?>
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
        </section>

        <section class="section section--cream">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">Testimonials</span>
                    <h2>Customer Feedback</h2>
                    <p>A few words from the regulars who keep us busy.</p>
                </div>
                <div class="testimonial-wrap reveal">
                    <div class="testimonial-track">
                        <div class="testimonial-card">
                            <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p>"Best smash burger in Austin, hands down. The Smokehouse Bacon Stack is my Friday night tradition."</p>
                            <div class="testimonial-person">
                                <img src="assets/images/client-01.jpg" alt="Kelly Brooks" />
                                <div><strong>Kelly Brooks</strong><span>Regular, 3 years</span></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p>"The Build-Your-Own option is dangerous &mdash; in the best way. I never order the same burger twice."</p>
                            <div class="testimonial-person">
                                <img src="assets/images/client-02.jpg" alt="Marcus Lee" />
                                <div><strong>Marcus Lee</strong><span>Verified order</span></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></div>
                            <p>"Ordered online for pickup and it was ready exactly on time, still hot. The fries alone are worth the trip."</p>
                            <div class="testimonial-person">
                                <img src="assets/images/client-03.jpg" alt="Diego Fernandez" />
                                <div><strong>Diego Fernandez</strong><span>Regular, 1 year</span></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p>"Catered our office lunch with the Family Feast bundle. Everyone was impressed, nothing but empty trays."</p>
                            <div class="testimonial-person">
                                <img src="assets/images/client-04.jpg" alt="Priya Raman" />
                                <div><strong>Priya Raman</strong><span>Catering client</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-nav">
                        <button type="button" data-testimonial-prev aria-label="Previous testimonial"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" data-testimonial-next aria-label="Next testimonial"><i class="fa-solid fa-arrow-right"></i></button>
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
