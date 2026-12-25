<?php $user = $user ?? current_user(); ?>
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <span class="nav-brand"><i class="fa-solid fa-fire"></i> BLAZE <span class="amp">&amp;</span> BUN</span>
                        <p>Flame-grilled burgers, hand-cut fries and thick shakes made fresh daily in Austin, TX.</p>
                        <div class="footer-social">
                            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                        </div>
                    </div>
                    <div class="footer-col">
                        <h5>Explore</h5>
                        <ul>
                            <li><a href="/index.php">Home</a></li>
                            <li><a href="/menu.php">Menu</a></li>
                            <li><a href="/about.php">About Us</a></li>
                            <li><a href="/contact.php">Contact</a></li>
                            <li><a href="/contact.php#faq">FAQ</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h5>Contact</h5>
                        <ul>
                            <li><a href="tel:+15552137744"><i class="fa-solid fa-phone"></i>&nbsp; (555) 213-7744</a></li>
                            <li><a href="mailto:hello@blazeandbun.com"><i class="fa-solid fa-envelope"></i>&nbsp; hello@blazeandbun.com</a></li>
                            <li><a href="/contact.php"><i class="fa-solid fa-location-dot"></i>&nbsp; 118 Ember Street, Austin, TX</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h5>Hours</h5>
                        <table class="hours-table">
                            <tr><td>Mon&ndash;Thu</td><td>11AM&ndash;9PM</td></tr>
                            <tr><td>Fri&ndash;Sat</td><td>11AM&ndash;10PM</td></tr>
                            <tr><td>Sunday</td><td>12PM&ndash;8PM</td></tr>
                        </table>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>&copy; <span data-year>2026</span> Blaze &amp; Bun. All rights reserved.</span>
                    <div class="footer-legal-links">
                        <a href="#">Privacy</a>
                        <a href="#">Terms</a>
                    </div>
                </div>
            </div>
        </footer>

        <button type="button" class="to-top" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

        <div class="cart-backdrop"></div>
        <aside class="cart-drawer" aria-label="Shopping cart">
            <div class="cart-head">
                <h3>Your Order</h3>
                <button type="button" class="cart-close" aria-label="Close cart"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="cart-body"></div>
            <div class="cart-foot">
                <div class="cart-foot-main">
                    <div class="cart-subtotal">Subtotal <strong>$0.00</strong></div>
                    <button type="button" class="btn btn-primary btn-block" data-checkout-open>Checkout</button>
                    <p class="cart-disclaimer">Orders are real &mdash; but this is a demo kitchen, nothing is actually prepared.</p>
                </div>
                <div class="checkout-panel">
                    <form id="checkout-form">
                        <div class="checkout-radio-row">
                            <label><input type="radio" name="fulfillment" value="pickup" checked /><span>Pickup</span></label>
                            <label><input type="radio" name="fulfillment" value="delivery" /><span>Delivery</span></label>
                        </div>
                        <button type="button" class="text-link" data-checkout-back style="margin-bottom:14px;"><i class="fa-solid fa-arrow-left"></i> Back to cart</button>
                        <button type="submit" class="btn btn-primary btn-block">Place Order</button>
                    </form>
                </div>
                <div class="order-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <h4>Order Received!</h4>
                    <p>Track it anytime from My Account &rarr; Orders.</p>
                    <div class="order-id">#0000</div>
                    <button type="button" class="btn btn-dark btn-block" data-order-done>Done</button>
                </div>
            </div>
        </aside>

        <script>
            window.BLAZE_USER_LOGGED_IN = <?= $user ? 'true' : 'false' ?>;
        </script>
        <script src="/assets/js/main.js"></script>
    </body>
</html>
