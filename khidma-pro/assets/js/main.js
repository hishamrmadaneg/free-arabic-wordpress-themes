/**
 * Khidma Pro — main.js (vanilla JS, no dependencies)
 * Mobile menu, pricing toggle, services filter, testimonial slider,
 * FAQ accordion, quote form validation, animated counters,
 * scroll-reveal, back-to-top, sticky header.
 */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); }
    else { document.addEventListener('DOMContentLoaded', fn); }
  }

  ready(function () {

    /* ---------- Sticky header ---------- */
    var header = document.querySelector('.site-header');
    function onScrollHeader() {
      if (!header) { return; }
      if (window.scrollY > 10) { header.classList.add('is-sticky'); }
      else { header.classList.remove('is-sticky'); }
    }
    window.addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();

    /* ---------- Mobile menu toggle ---------- */
    var menuToggle = document.querySelector('.menu-toggle');
    var mainNav = document.getElementById('primary-menu');
    if (menuToggle && mainNav) {
      menuToggle.addEventListener('click', function () {
        var open = mainNav.classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuToggle.textContent = open ? '✕ إغلاق' : '☰ القائمة';
      });
      mainNav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          mainNav.classList.remove('open');
          menuToggle.setAttribute('aria-expanded', 'false');
          menuToggle.textContent = '☰ القائمة';
        });
      });
    }

    /* ---------- Pricing monthly / yearly toggle ---------- */
    var billingToggle = document.querySelector('.toggle-switch');
    if (billingToggle) {
      billingToggle.addEventListener('click', function () {
        var yearly = billingToggle.classList.toggle('yearly');
        billingToggle.setAttribute('aria-pressed', yearly ? 'true' : 'false');
        document.querySelectorAll('.pricing-card').forEach(function (card) {
          var monthly = card.querySelector('.price-monthly');
          var yearlyEl = card.querySelector('.price-yearly');
          var period = card.querySelector('.price-period');
          if (monthly && yearlyEl) {
            monthly.style.display = yearly ? 'none' : '';
            yearlyEl.style.display = yearly ? '' : 'none';
          }
          if (period) {
            period.textContent = yearly
              ? (period.getAttribute('data-yearly') || 'سنوياً')
              : (period.getAttribute('data-monthly') || 'شهرياً');
          }
        });
        var labelMonthly = document.querySelector('.billing-label-monthly');
        var labelYearly = document.querySelector('.billing-label-yearly');
        if (labelMonthly && labelYearly) {
          labelMonthly.style.opacity = yearly ? '0.5' : '1';
          labelYearly.style.opacity = yearly ? '1' : '0.5';
        }
      });
    }

    /* ---------- Services filter ---------- */
    var filterButtons = document.querySelectorAll('.filter-btn');
    var serviceItems = document.querySelectorAll('.service-item');
    if (filterButtons.length && serviceItems.length) {
      filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          filterButtons.forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
          var filter = btn.getAttribute('data-filter') || 'all';
          serviceItems.forEach(function (item) {
            var cats = (item.getAttribute('data-cats') || '').split(' ');
            var show = filter === 'all' || cats.indexOf(filter) !== -1;
            item.classList.toggle('is-hidden', !show);
          });
        });
      });
    }

    /* ---------- Testimonial slider ---------- */
    var slides = document.querySelectorAll('.testimonial-slide');
    var dots = document.querySelectorAll('.slider-dot');
    var current = 0;
    var timer = null;
    function showSlide(index) {
      if (!slides.length) { return; }
      current = (index + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('active', i === current); });
      dots.forEach(function (d, i) { d.classList.toggle('active', i === current); });
    }
    function nextSlide() { showSlide(current + 1); }
    function startAuto() {
      stopAuto();
      if (slides.length > 1) { timer = setInterval(nextSlide, 6000); }
    }
    function stopAuto() { if (timer) { clearInterval(timer); timer = null; } }
    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { showSlide(i); startAuto(); });
    });
    var nextBtn = document.querySelector('.slider-arrow.next');
    var prevBtn = document.querySelector('.slider-arrow.prev');
    if (nextBtn) { nextBtn.addEventListener('click', function () { nextSlide(); startAuto(); }); }
    if (prevBtn) { prevBtn.addEventListener('click', function () { showSlide(current - 1); startAuto(); }); }
    var slider = document.querySelector('.testimonial-slider');
    if (slider) {
      slider.addEventListener('mouseenter', stopAuto);
      slider.addEventListener('mouseleave', startAuto);
    }
    showSlide(0);
    startAuto();

    /* ---------- FAQ accordion ---------- */
    document.querySelectorAll('.faq-question').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = btn.closest('.faq-item');
        var wasOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(function (openItem) {
          openItem.classList.remove('open');
          var q = openItem.querySelector('.faq-question');
          if (q) { q.setAttribute('aria-expanded', 'false'); }
        });
        if (!wasOpen) {
          item.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });

    /* ---------- Quote form validation ---------- */
    var forms = document.querySelectorAll('.khidma-quote-form');
    forms.forEach(function (form) {
      form.addEventListener('submit', function (e) {
        var valid = true;
        var firstInvalid = null;

        function checkField(field, test, message) {
          var wrapper = field.closest('.form-field');
          if (!wrapper) { return; }
          var errorEl = wrapper.querySelector('.field-error');
          if (!test(field.value.trim())) {
            valid = false;
            wrapper.classList.add('invalid');
            if (errorEl && message) { errorEl.textContent = message; }
            if (!firstInvalid) { firstInvalid = field; }
          } else {
            wrapper.classList.remove('invalid');
          }
        }

        var nameField = form.querySelector('[name="khidma_name"]');
        var emailField = form.querySelector('[name="khidma_email"]');
        var phoneField = form.querySelector('[name="khidma_phone"]');
        var serviceField = form.querySelector('[name="khidma_service"]');
        var messageField = form.querySelector('[name="khidma_message"]');

        if (nameField) { checkField(nameField, function (v) { return v.length >= 2; }, 'فضلاً أدخل الاسم الكامل.'); }
        if (emailField) { checkField(emailField, function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }, 'فضلاً أدخل بريداً إلكترونياً صحيحاً.'); }
        if (phoneField) { checkField(phoneField, function (v) { return v === '' || /^[0-9+\s-]{8,}$/.test(v); }, 'فضلاً أدخل رقم هاتف صحيح.'); }
        if (serviceField) { checkField(serviceField, function (v) { return v !== ''; }, 'فضلاً اختر الخدمة المطلوبة.'); }
        if (messageField) { checkField(messageField, function (v) { return v.length >= 10; }, 'فضلاً اكتب تفاصيل طلبك (10 أحرف على الأقل).'); }

        if (!valid) {
          e.preventDefault();
          if (firstInvalid) { firstInvalid.focus(); }
          return;
        }

        var notice = form.querySelector('.form-notice');
        if (notice) {
          notice.className = 'form-notice success';
          notice.textContent = 'تم استلام طلبك بنجاح، وسنتواصل معك قريباً.';
        }
      });
      /* Live clearing of errors while typing. */
      form.querySelectorAll('input, select, textarea').forEach(function (field) {
        field.addEventListener('input', function () {
          var wrapper = field.closest('.form-field');
          if (wrapper) { wrapper.classList.remove('invalid'); }
        });
      });
    });

    /* ---------- Animated counters ---------- */
    var counters = document.querySelectorAll('.counter[data-target]');
    if ('IntersectionObserver' in window && counters.length) {
      var counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) { return; }
          var el = entry.target;
          counterObserver.unobserve(el);
          var target = parseInt(el.getAttribute('data-target'), 10) || 0;
          var suffix = el.getAttribute('data-suffix') || '';
          var duration = 1600;
          var start = null;
          function step(timestamp) {
            if (!start) { start = timestamp; }
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString('en-US') + suffix;
            if (progress < 1) { window.requestAnimationFrame(step); }
          }
          window.requestAnimationFrame(step);
        });
      }, { threshold: 0.5 });
      counters.forEach(function (c) { counterObserver.observe(c); });
    } else {
      counters.forEach(function (c) {
        c.textContent = c.getAttribute('data-target') + (c.getAttribute('data-suffix') || '');
      });
    }

    /* ---------- Scroll reveal ---------- */
    var revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
      var revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      revealEls.forEach(function (el) { revealObserver.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('visible'); });
    }

    /* ---------- Back to top ---------- */
    var backBtn = document.querySelector('.back-to-top');
    if (backBtn) {
      window.addEventListener('scroll', function () {
        backBtn.classList.toggle('show', window.scrollY > 500);
      }, { passive: true });
      backBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

  });
})();
