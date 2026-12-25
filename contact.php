<?php
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Contact & FAQ | Blaze & Bun';
$pageDescription = 'Find Blaze & Bun in Austin, TX. Get our hours, phone number, directions, and answers to frequently asked questions about catering, allergens and reservations.';
$activeNav = 'contact';
$bodyClass = 'font_bebas page-has-banner';

require __DIR__ . '/includes/head.php';
?>

        <section class="page-banner" style="background-image:url('assets/images/pexels-photo-2983098.png')">
            <div class="container">
                <div class="breadcrumb"><a href="/index.php">Home</a> <i class="fa-solid fa-chevron-right" style="font-size:9px;"></i> Contact</div>
                <h1>Visit Us</h1>
                <p>Swing by, call ahead, or send us a message &mdash; we're happy to help.</p>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="contact-grid">
                    <div class="reveal">
                        <div class="info-card-list">
                            <div class="info-card">
                                <i class="fa-solid fa-location-dot"></i>
                                <div>
                                    <strong>Address</strong>
                                    <p>118 Ember Street<br />Austin, TX 78701</p>
                                </div>
                            </div>
                            <div class="info-card">
                                <i class="fa-solid fa-phone"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <p><a href="tel:+15552137744">(555) 213-7744</a></p>
                                </div>
                            </div>
                            <div class="info-card">
                                <i class="fa-solid fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p><a href="mailto:hello@blazeandbun.com">hello@blazeandbun.com</a></p>
                                </div>
                            </div>
                            <div class="info-card">
                                <i class="fa-solid fa-clock"></i>
                                <div>
                                    <strong>Hours</strong>
                                    <table class="hours-table">
                                        <tr><td>Mon&ndash;Thu</td><td>11AM&ndash;9PM</td></tr>
                                        <tr><td>Fri&ndash;Sat</td><td>11AM&ndash;10PM</td></tr>
                                        <tr><td>Sunday</td><td>12PM&ndash;8PM</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="map-card">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <h4>Find Us On The Map</h4>
                            <p>118 Ember Street, Austin, TX 78701</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=118+Ember+Street+Austin+TX+78701" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Get Directions</a>
                        </div>
                    </div>

                    <div class="contact-form-card reveal reveal-delay-1">
                        <h2 style="font-size:28px; margin-bottom:6px;">Send Us a Message</h2>
                        <p style="color:var(--text-muted); font-size:14px; margin-bottom:26px;">Questions about catering, large orders or anything else &mdash; we usually reply within one business day.</p>
                        <form id="contact-form" novalidate>
                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="c-name">Full name</label>
                                    <input type="text" id="c-name" required />
                                </div>
                                <div class="form-field">
                                    <label for="c-email">Email</label>
                                    <input type="email" id="c-email" required />
                                </div>
                                <div class="form-field">
                                    <label for="c-phone">Phone</label>
                                    <input type="tel" id="c-phone" />
                                </div>
                                <div class="form-field">
                                    <label for="c-subject">Subject</label>
                                    <select id="c-subject">
                                        <option>General Question</option>
                                        <option>Catering &amp; Large Orders</option>
                                        <option>Feedback</option>
                                        <option>Careers</option>
                                    </select>
                                </div>
                                <div class="form-field full">
                                    <label for="c-message">Message</label>
                                    <textarea id="c-message" required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                            <p class="form-note">This form is a front-end demo &mdash; connect it to an email service or backend to start receiving real messages.</p>
                        </form>
                        <div class="form-success">
                            <i class="fa-solid fa-circle-check"></i>
                            <h3>Message Sent!</h3>
                            <p>Thanks for reaching out &mdash; we'll get back to you soon.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--cream" id="faq">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">Good to know</span>
                    <h2>Frequently Asked Questions</h2>
                </div>
                <div class="faq-list reveal">
                    <details class="faq-item">
                        <summary class="faq-q">Do you take reservations?<i class="fa-solid fa-plus"></i></summary>
                        <div class="faq-a">We're a walk-in counter-service spot, so no reservations needed. For parties of 8 or more, give us a call ahead and we'll get a table ready.</div>
                    </details>
                    <details class="faq-item">
                        <summary class="faq-q">Can you accommodate allergies or dietary restrictions?<i class="fa-solid fa-plus"></i></summary>
                        <div class="faq-a">Yes. We offer a plant-based patty and lettuce-wrap buns, and our kitchen can adjust most items. Please tell your order-taker about any allergies &mdash; our fryer is shared, so we can't guarantee a gluten-free or nut-free environment.</div>
                    </details>
                    <details class="faq-item">
                        <summary class="faq-q">Do you offer catering?<i class="fa-solid fa-plus"></i></summary>
                        <div class="faq-a">Absolutely &mdash; our Family Feast bundle scales for offices and parties. Reach out through the contact form with your headcount and date and we'll send over options.</div>
                    </details>
                    <details class="faq-item">
                        <summary class="faq-q">Is there parking?<i class="fa-solid fa-plus"></i></summary>
                        <div class="faq-a">There's a small lot behind the building plus metered street parking along Ember Street. It fills up fast on weekend nights, so arrive a few minutes early.</div>
                    </details>
                    <details class="faq-item">
                        <summary class="faq-q">Do you sell gift cards?<i class="fa-solid fa-plus"></i></summary>
                        <div class="faq-a">We do, in-store only for now. Stop by the counter and ask &mdash; any amount works and they never expire.</div>
                    </details>
                    <details class="faq-item">
                        <summary class="faq-q">How does online ordering work?<i class="fa-solid fa-plus"></i></summary>
                        <div class="faq-a">Create a free account, add items to your cart from the Menu page, choose pickup or delivery at checkout, and place your order. You can track status anytime from My Account &rarr; Orders. Note that payment is not yet wired to a real processor &mdash; that's the one remaining integration before this could take real money.</div>
                    </details>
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
