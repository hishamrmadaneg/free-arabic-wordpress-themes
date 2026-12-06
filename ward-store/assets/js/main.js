/**
 * Ward Store — main.js
 * Vanilla JS: mobile menu, hero slider, lookbook filter,
 * live product search, cart count, FAQ accordion,
 * back-to-top, sticky header, newsletter (demo).
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        /* ---------- Mobile menu toggle ---------- */
        var toggle = document.getElementById('menu-toggle');
        var nav = document.getElementById('main-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.textContent = open ? '✕' : '☰';
            });
            nav.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    nav.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    toggle.textContent = '☰';
                });
            });
        }

        /* ---------- Sticky header shadow ---------- */
        var header = document.getElementById('site-header');
        function onScrollHeader() {
            if (!header) return;
            header.classList.toggle('is-stuck', window.scrollY > 10);
        }
        window.addEventListener('scroll', onScrollHeader, { passive: true });
        onScrollHeader();

        /* ---------- Hero slider ---------- */
        var slides = [
            { title: 'فساتين صيفية', sub: 'أقمشة خفيفة وألوان تفتح النفس', emoji: '🌹' },
            { title: 'عطور شرقية', sub: 'ثبات يدوم طوال اليوم', emoji: '🌸' },
            { title: 'عناية بالبشرة', sub: 'روتين يومي لبشرة نضرة ومشرقة', emoji: '💄' }
        ];
        var dots = document.querySelectorAll('.hero-slider-dots button');
        var heroCard = document.querySelector('[data-hero-slide]');
        var heroTitle = document.querySelector('[data-hero-title]');
        var heroSub = document.querySelector('[data-hero-sub]');
        var heroEmoji = heroCard ? heroCard.querySelector('.art-emoji') : null;
        var currentSlide = 0;
        var slideTimer = null;

        function showSlide(i) {
            currentSlide = i;
            if (heroTitle) heroTitle.textContent = slides[i].title;
            if (heroSub) heroSub.textContent = slides[i].sub;
            if (heroEmoji) heroEmoji.textContent = slides[i].emoji;
            dots.forEach(function (dot, idx) {
                dot.classList.toggle('active', idx === i);
            });
        }
        function nextSlide() {
            showSlide((currentSlide + 1) % slides.length);
        }
        if (dots.length && heroCard) {
            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    showSlide(parseInt(dot.getAttribute('data-slide'), 10));
                    restartSlider();
                });
            });
            slideTimer = setInterval(nextSlide, 5000);
            function restartSlider() {
                clearInterval(slideTimer);
                slideTimer = setInterval(nextSlide, 5000);
            }
        }

        /* ---------- Lookbook filter by season ---------- */
        var filterBtns = document.querySelectorAll('.filter-btn');
        var lookCards = document.querySelectorAll('.lookbook-card');
        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                var filter = btn.getAttribute('data-filter');
                lookCards.forEach(function (card) {
                    var season = card.getAttribute('data-season') || '';
                    if (filter === 'all' || season === filter) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
            });
        });

        /* ---------- Live product search ---------- */
        var searchForms = document.querySelectorAll('.live-search-form');
        searchForms.forEach(function (form) {
            var input = form.querySelector('input[type="search"]');
            var box = form.querySelector('.live-search-results');
            if (!input || !box || typeof wardStore === 'undefined') return;
            var timer = null;
            input.addEventListener('input', function () {
                var q = input.value.trim();
                clearTimeout(timer);
                if (q.length < 2) {
                    box.hidden = true;
                    box.innerHTML = '';
                    return;
                }
                timer = setTimeout(function () {
                    var url = wardStore.ajaxUrl + '?action=ward_store_search&nonce=' +
                        encodeURIComponent(wardStore.nonce) + '&q=' + encodeURIComponent(q);
                    fetch(url)
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            box.innerHTML = '';
                            if (res.success && res.data && res.data.length) {
                                res.data.forEach(function (item) {
                                    var a = document.createElement('a');
                                    a.href = item.url;
                                    a.textContent = item.title;
                                    box.appendChild(a);
                                });
                                box.hidden = false;
                            } else {
                                box.hidden = true;
                            }
                        })
                        .catch(function () { box.hidden = true; });
                }, 300);
            });
            document.addEventListener('click', function (e) {
                if (!form.contains(e.target)) {
                    box.hidden = true;
                }
            });
        });

        /* ---------- Cart count (bump on add-to-cart) ---------- */
        document.body.addEventListener('added_to_cart', function () {
            var badge = document.querySelector('.cart-count');
            if (badge) {
                badge.style.transform = 'scale(1.4)';
                setTimeout(function () { badge.style.transform = ''; }, 250);
            }
        });

        /* ---------- FAQ / accordion ---------- */
        var faqItems = document.querySelectorAll('.faq-item');
        faqItems.forEach(function (item) {
            var q = item.querySelector('.faq-q');
            var a = item.querySelector('.faq-a');
            if (!q || !a) return;
            q.addEventListener('click', function () {
                var isOpen = item.classList.contains('open');
                faqItems.forEach(function (other) {
                    other.classList.remove('open');
                    var otherA = other.querySelector('.faq-a');
                    if (otherA) otherA.style.maxHeight = null;
                });
                if (!isOpen) {
                    item.classList.add('open');
                    a.style.maxHeight = a.scrollHeight + 'px';
                }
            });
        });

        /* ---------- Back to top ---------- */
        var backBtn = document.getElementById('back-to-top');
        if (backBtn) {
            window.addEventListener('scroll', function () {
                backBtn.classList.toggle('show', window.scrollY > 600);
            }, { passive: true });
            backBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        /* ---------- Newsletter (demo: no backend, friendly message) ---------- */
        var newsForm = document.getElementById('newsletter-form');
        var newsMsg = document.getElementById('newsletter-msg');
        if (newsForm && newsMsg) {
            newsForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var email = newsForm.querySelector('input[type="email"]');
                if (email && email.value) {
                    newsMsg.textContent = 'شكراً لاشتراكك! كود خصمك 10% سيصلك على بريدك قريباً.';
                    email.value = '';
                }
            });
        }

    });
})();
