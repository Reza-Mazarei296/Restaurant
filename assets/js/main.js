/* =========================================================
   BLAZE & BUN — site interactivity
   Vanilla JS, no build step. Cart persists via localStorage.
   ========================================================= */
(function () {
    'use strict';

    var CART_KEY = 'blazeBunCart';

    /* ---------------- helpers ---------------- */
    function qs(sel, ctx) { return (ctx || document).querySelector(sel); }
    function qsa(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }
    function money(n) { return '$' + n.toFixed(2); }

    function readCart() {
        try {
            var raw = localStorage.getItem(CART_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function writeCart(cart) {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        } catch (e) { /* storage unavailable, ignore */ }
        renderCart();
    }

    function cartCount(cart) {
        return cart.reduce(function (sum, item) { return sum + item.qty; }, 0);
    }

    function cartSubtotal(cart) {
        return cart.reduce(function (sum, item) { return sum + item.qty * item.price; }, 0);
    }

    /* ---------------- sticky header ---------------- */
    function initStickyHeader() {
        var header = qs('.site-header');
        if (!header) return;
        function onScroll() {
            if (window.scrollY > 24) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ---------------- mobile nav ---------------- */
    function initMobileNav() {
        var toggle = qs('.nav-toggle');
        var drawer = qs('.mobile-nav');
        var backdrop = qs('.mobile-nav-backdrop');
        var closeBtn = qs('.mobile-nav-close');
        if (!toggle || !drawer || !backdrop) return;

        function open() {
            drawer.classList.add('is-open');
            backdrop.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
        function close() {
            drawer.classList.remove('is-open');
            backdrop.classList.remove('is-open');
            document.body.style.overflow = '';
        }
        toggle.addEventListener('click', open);
        closeBtn && closeBtn.addEventListener('click', close);
        backdrop.addEventListener('click', close);
        qsa('a', drawer).forEach(function (a) { a.addEventListener('click', close); });
    }

    /* ---------------- scroll reveal ---------------- */
    function initReveal() {
        var items = qsa('.reveal');
        if (!items.length) return;
        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('in-view'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14 });
        items.forEach(function (el) { io.observe(el); });
    }

    /* ---------------- back to top ---------------- */
    function initBackToTop() {
        var btn = qs('.to-top');
        if (!btn) return;
        window.addEventListener('scroll', function () {
            btn.classList.toggle('is-visible', window.scrollY > 500);
        }, { passive: true });
        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ---------------- footer year ---------------- */
    function initYear() {
        qsa('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
    }

    /* ---------------- menu filter tabs ---------------- */
    function initMenuFilter() {
        var tabs = qs('.filter-tabs');
        if (!tabs) return;
        var buttons = qsa('button', tabs);
        var groups = qsa('[data-menu-group]');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                buttons.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                var target = btn.getAttribute('data-filter');

                groups.forEach(function (group) {
                    var match = target === 'all' || group.getAttribute('data-menu-group') === target;
                    group.style.display = match ? '' : 'none';
                });

                if (target !== 'all') {
                    var anchor = qs('[data-menu-group="' + target + '"]');
                    if (anchor) {
                        window.scrollTo({ top: anchor.getBoundingClientRect().top + window.scrollY - (parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 86) - 10, behavior: 'smooth' });
                    }
                }
            });
        });
    }

    /* ---------------- add to cart buttons ---------------- */
    function initAddToCart() {
        qsa('.add-to-cart').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var id = btn.getAttribute('data-id');
                var name = btn.getAttribute('data-name');
                var price = parseFloat(btn.getAttribute('data-price'));
                var img = btn.getAttribute('data-img');
                addToCart({ id: id, name: name, price: price, img: img, qty: 1 });

                btn.classList.add('is-added');
                var original = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
                setTimeout(function () {
                    btn.classList.remove('is-added');
                    btn.innerHTML = original;
                }, 1200);

                openCart();
            });
        });
    }

    function addToCart(product) {
        var cart = readCart();
        var existing = cart.find(function (i) { return i.id === product.id; });
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push(product);
        }
        writeCart(cart);
    }

    /* ---------------- build-your-own calculator ---------------- */
    function initBuildYourOwn() {
        var byo = qs('.byo-grid');
        if (!byo) return;

        var basePrice = parseFloat(byo.getAttribute('data-base-price') || '6.5');
        var totalEl = qs('.byo-total strong', byo);
        var listEl = qs('.byo-summary-list', byo);
        var addBtn = qs('.byo-add', byo);

        function compute() {
            var total = basePrice;
            var parts = [];

            qsa('input[type="radio"]:checked, input[type="checkbox"]:checked', byo).forEach(function (input) {
                var add = parseFloat(input.getAttribute('data-price') || '0');
                total += add;
                var label = input.getAttribute('data-label');
                if (label) {
                    parts.push('<div>' + label + (add > 0 ? ' <span>+' + money(add) + '</span>' : '') + '</div>');
                }
            });

            if (listEl) {
                listEl.innerHTML = parts.length ? parts.join('') : '<div>Choose your toppings to build your burger.</div>';
            }
            if (totalEl) {
                totalEl.textContent = money(total);
            }
            return total;
        }

        qsa('input', byo).forEach(function (input) {
            input.addEventListener('change', compute);
        });

        if (addBtn) {
            addBtn.addEventListener('click', function (e) {
                e.preventDefault();
                var total = compute();
                var selected = qsa('input[type="radio"]:checked, input[type="checkbox"]:checked', byo);
                var selectedNames = selected
                    .map(function (i) { return i.getAttribute('data-short') || i.getAttribute('data-label'); })
                    .filter(Boolean)
                    .join(', ');
                var optionIds = selected
                    .map(function (i) { return parseInt(i.getAttribute('data-option-id'), 10); })
                    .filter(function (n) { return !isNaN(n); });

                addToCart({
                    id: 'byo-' + Date.now(),
                    isByo: true,
                    optionIds: optionIds,
                    name: 'Build-Your-Own Burger',
                    price: total,
                    img: 'assets/images/category-01.png',
                    qty: 1,
                    note: selectedNames
                });
                openCart();
            });
        }

        compute();
    }

    /* ---------------- testimonial carousel ---------------- */
    function initTestimonialNav() {
        var track = qs('.testimonial-track');
        var prev = qs('[data-testimonial-prev]');
        var next = qs('[data-testimonial-next]');
        if (!track) return;
        function scrollByCard(dir) {
            var card = qs('.testimonial-card', track);
            var gap = 24;
            var amount = card ? card.offsetWidth + gap : 320;
            track.scrollBy({ left: dir * amount, behavior: 'smooth' });
        }
        prev && prev.addEventListener('click', function () { scrollByCard(-1); });
        next && next.addEventListener('click', function () { scrollByCard(1); });
    }

    /* ---------------- FAQ (native <details> handles toggle; ensure single-open feel optional) ---------------- */

    /* ---------------- contact form (demo, no backend) ---------------- */
    function initContactForm() {
        var form = qs('#contact-form');
        if (!form) return;
        var successPanel = qs('.form-success');

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            form.style.display = 'none';
            if (successPanel) successPanel.classList.add('is-visible');
        });
    }

    /* ---------------- newsletter (demo, no backend) ---------------- */
    function initNewsletter() {
        qsa('.newsletter-form').forEach(function (form) {
            var successEl = form.parentElement.querySelector('.newsletter-success');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                form.style.display = 'none';
                if (successEl) successEl.classList.add('is-visible');
            });
        });
    }

    /* ---------------- cart drawer ---------------- */
    function renderCart() {
        var cart = readCart();
        var countEls = qsa('[data-cart-count]');
        countEls.forEach(function (el) { el.textContent = cartCount(cart); });

        var body = qs('.cart-body');
        var foot = qs('.cart-foot');
        if (!body) return;

        if (!cart.length) {
            body.innerHTML = '<div class="cart-empty"><i class="fa-regular fa-burger"></i><p>Your cart is empty.<br>Add something delicious from the menu.</p></div>';
            if (foot) foot.style.display = 'none';
            return;
        }

        if (foot) foot.style.display = '';

        body.innerHTML = cart.map(function (item, idx) {
            return '' +
                '<div class="cart-line" data-idx="' + idx + '">' +
                    '<img src="' + item.img + '" alt="">' +
                    '<div class="cart-line-info">' +
                        '<strong>' + item.name + '</strong>' +
                        (item.note ? '<small>' + item.note + '</small>' : '<small>&nbsp;</small>') +
                        '<div class="cart-line-row">' +
                            '<div class="qty-control">' +
                                '<button type="button" data-qty="-1" aria-label="Decrease quantity">&minus;</button>' +
                                '<span>' + item.qty + '</span>' +
                                '<button type="button" data-qty="1" aria-label="Increase quantity">&plus;</button>' +
                            '</div>' +
                            '<span class="cart-line-price">' + money(item.price * item.qty) + '</span>' +
                        '</div>' +
                        '<button type="button" class="cart-remove" data-remove>Remove</button>' +
                    '</div>' +
                '</div>';
        }).join('');

        var subtotalEl = qs('.cart-subtotal strong');
        if (subtotalEl) subtotalEl.textContent = money(cartSubtotal(cart));
    }

    function openCart() {
        qs('.cart-drawer') && qs('.cart-drawer').classList.add('is-open');
        qs('.cart-backdrop') && qs('.cart-backdrop').classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        var drawer = qs('.cart-drawer');
        var backdrop = qs('.cart-backdrop');
        drawer && drawer.classList.remove('is-open');
        backdrop && backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
        var checkout = qs('.checkout-panel');
        var success = qs('.order-success');
        var mainBody = qs('.cart-body');
        var mainFoot = qs('.cart-foot');
        if (checkout) checkout.classList.remove('is-visible');
        if (success) success.classList.remove('is-visible');
        if (mainBody) mainBody.style.display = '';
        if (mainFoot) mainFoot.style.display = '';
    }

    function initCart() {
        renderCart();

        qsa('[data-cart-open]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                openCart();
            });
        });

        var backdrop = qs('.cart-backdrop');
        backdrop && backdrop.addEventListener('click', closeCart);
        qs('.cart-close') && qs('.cart-close').addEventListener('click', closeCart);

        var body = qs('.cart-body');
        if (body) {
            body.addEventListener('click', function (e) {
                var line = e.target.closest('.cart-line');
                if (!line) return;
                var idx = parseInt(line.getAttribute('data-idx'), 10);
                var cart = readCart();

                if (e.target.matches('[data-qty]')) {
                    var delta = parseInt(e.target.getAttribute('data-qty'), 10);
                    cart[idx].qty += delta;
                    if (cart[idx].qty <= 0) cart.splice(idx, 1);
                    writeCart(cart);
                }
                if (e.target.matches('[data-remove]')) {
                    cart.splice(idx, 1);
                    writeCart(cart);
                }
            });
        }

        var checkoutBtn = qs('[data-checkout-open]');
        var checkoutPanel = qs('.checkout-panel');
        var cartBody = qs('.cart-body');
        var cartFootMain = qs('.cart-foot-main');

        if (checkoutBtn && checkoutPanel) {
            checkoutBtn.addEventListener('click', function () {
                var cart = readCart();
                if (!cart.length) return;
                if (!window.BLAZE_USER_LOGGED_IN) {
                    window.location.href = '/login.php?next=' + encodeURIComponent(window.location.pathname);
                    return;
                }
                cartBody && (cartBody.style.display = 'none');
                cartFootMain && (cartFootMain.style.display = 'none');
                checkoutPanel.classList.add('is-visible');
            });
        }

        var checkoutBack = qs('[data-checkout-back]');
        if (checkoutBack) {
            checkoutBack.addEventListener('click', function () {
                checkoutPanel.classList.remove('is-visible');
                cartBody && (cartBody.style.display = '');
                cartFootMain && (cartFootMain.style.display = '');
            });
        }

        var checkoutForm = qs('#checkout-form');
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!checkoutForm.checkValidity()) {
                    checkoutForm.reportValidity();
                    return;
                }
                var cart = readCart();
                if (!cart.length) return;

                var submitBtn = checkoutForm.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Placing order...';

                var fulfillment = checkoutForm.querySelector('input[name="fulfillment"]:checked').value;

                fetch('/api/order-create.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ items: cart, fulfillment: fulfillment })
                })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Place Order';

                        if (!data.success) {
                            alert(data.message || 'Something went wrong placing your order.');
                            return;
                        }

                        var orderIdEl = qs('.order-id');
                        if (orderIdEl) orderIdEl.textContent = '#' + data.order_id;

                        checkoutPanel.classList.remove('is-visible');
                        var success = qs('.order-success');
                        success && success.classList.add('is-visible');

                        writeCart([]);
                    })
                    .catch(function () {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Place Order';
                        alert('Could not reach the server. Please try again.');
                    });
            });
        }

        var orderDoneBtn = qs('[data-order-done]');
        if (orderDoneBtn) {
            orderDoneBtn.addEventListener('click', closeCart);
        }
    }

    /* ---------------- init ---------------- */
    document.addEventListener('DOMContentLoaded', function () {
        initStickyHeader();
        initMobileNav();
        initReveal();
        initBackToTop();
        initYear();
        initMenuFilter();
        initAddToCart();
        initBuildYourOwn();
        initTestimonialNav();
        initContactForm();
        initNewsletter();
        initCart();
    });
})();
