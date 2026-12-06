/**
 * Misho Store Pro — main.js (vanilla JS, no dependencies)
 * Mobile menu, hero slider (autoplay + arrows + dots), live shop search filter,
 * cart count update, FAQ/accordion, back-to-top, sticky header shadow.
 */
(function () {
    'use strict';

    var cfg = (typeof window.mishoStorePro !== 'undefined') ? window.mishoStorePro : {};

    /* ---------- Mobile menu toggle ---------- */
    var toggle = document.getElementById('menu-toggle');
    var nav = document.getElementById('primary-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        // Close the menu after tapping a link (mobile).
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ---------- Sticky header shadow + back-to-top ---------- */
    var header = document.getElementById('site-header');
    var backTop = document.getElementById('back-to-top');
    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        if (header) {
            header.classList.toggle('is-stuck', y > 10);
        }
        if (backTop) {
            backTop.classList.toggle('is-visible', y > 600);
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    if (backTop) {
        backTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ---------- Hero slider: autoplay 6s + arrows + dots ---------- */
    var slider = document.getElementById('hero-slider');
    if (slider) {
        var slides = slider.querySelectorAll('.hero-slide');
        var dots = slider.querySelectorAll('.hero-dot');
        var prev = document.getElementById('hero-prev');
        var next = document.getElementById('hero-next');
        var current = 0;
        var delay = parseInt(slider.getAttribute('data-autoplay'), 10) || 6000;
        var timer = null;

        function show(index) {
            if (!slides.length) { return; }
            current = (index + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === current);
            });
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === current);
                dot.setAttribute('aria-selected', i === current ? 'true' : 'false');
            });
        }
        function startAutoplay() {
            stopAutoplay();
            if (slides.length > 1) {
                timer = window.setInterval(function () { show(current + 1); }, delay);
            }
        }
        function stopAutoplay() {
            if (timer) { window.clearInterval(timer); timer = null; }
        }
        if (prev) { prev.addEventListener('click', function () { show(current - 1); startAutoplay(); }); }
        if (next) { next.addEventListener('click', function () { show(current + 1); startAutoplay(); }); }
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                show(parseInt(dot.getAttribute('data-slide'), 10) || 0);
                startAutoplay();
            });
        });
        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);
        // Pause autoplay when the tab is hidden.
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) { stopAutoplay(); } else { startAutoplay(); }
        });
        startAutoplay();
    }

    /* ---------- Live product search filter on shop grid ---------- */
    var filterInput = document.getElementById('shop-live-filter');
    if (filterInput) {
        var grid = document.querySelector('ul.products, .products-grid');
        var noResults = document.getElementById('shop-no-results');
        filterInput.addEventListener('input', function () {
            var q = filterInput.value.trim().toLowerCase();
            var visible = 0;
            if (grid) {
                grid.querySelectorAll('li.product, .product-card').forEach(function (card) {
                    var text = (card.textContent || '').toLowerCase();
                    var match = !q || text.indexOf(q) !== -1;
                    card.style.display = match ? '' : 'none';
                    if (match) { visible += 1; }
                });
            }
            if (noResults) {
                noResults.style.display = visible === 0 ? '' : 'none';
                if (visible === 0) {
                    noResults.textContent = cfg.noResults || 'لا توجد منتجات مطابقة لبحثك.';
                }
            }
        });
    }

    /* ---------- Cart count update (after AJAX add-to-cart) ---------- */
    document.body.addEventListener('added_to_cart', function (event, fragments) {
        var countEl = document.querySelector('.cart-count');
        if (countEl && fragments && fragments['span.cart-count']) {
            var tmp = document.createElement('div');
            tmp.innerHTML = fragments['span.cart-count'];
            var fresh = tmp.querySelector('.cart-count');
            if (fresh) { countEl.textContent = fresh.textContent; }
        }
        if (cfg.addedToCart) {
            var note = document.createElement('div');
            note.className = 'cod-note';
            note.textContent = cfg.addedToCart;
            note.style.cssText = 'position:fixed;bottom:90px;inset-inline-start:22px;z-index:300;box-shadow:0 8px 24px rgba(0,0,0,.2)';
            document.body.appendChild(note);
            window.setTimeout(function () { note.remove(); }, 2600);
        }
    });

    /* ---------- FAQ / accordion (any .faq-item on the page) ---------- */
    document.querySelectorAll('.faq-item').forEach(function (item) {
        var btn = item.querySelector('.faq-question');
        var answer = item.querySelector('.faq-answer');
        if (!btn || !answer) { return; }
        btn.setAttribute('aria-expanded', 'false');
        answer.hidden = true;
        btn.addEventListener('click', function () {
            var open = item.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            answer.hidden = !open;
        });
    });

    /* ---------- Newsletter (AJAX, falls back to normal submit) ---------- */
    var form = document.getElementById('newsletter-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            var msg = document.getElementById('newsletter-msg');
            var email = form.querySelector('input[type="email"]');
            var nonce = form.querySelector('input[name="misho_newsletter_nonce"]');
            if (!email || !email.value || !window.fetch || !cfg.ajaxUrl) { return; }
            e.preventDefault();
            var data = new FormData();
            data.append('action', 'misho_newsletter');
            data.append('email', email.value);
            data.append('nonce', nonce ? nonce.value : '');
            fetch(cfg.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (msg) {
                        msg.textContent = (res && res.data && res.data.message) ? res.data.message : '';
                    }
                    if (res && res.success) { form.reset(); }
                })
                .catch(function () {
                    if (msg) { msg.textContent = 'حدث خطأ — حاول مرة أخرى.'; }
                });
        });
    }
})();
