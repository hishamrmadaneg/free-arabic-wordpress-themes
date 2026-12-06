/**
 * Hisham Brand Pro — main.js (vanilla JS, no dependencies)
 * Mobile menu, portfolio filter, testimonial slider, stat counters,
 * scroll reveal, FAQ accordion, contact form validation, back-to-top, sticky header.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* Sticky header shadow */
    var header = document.getElementById('site-header');
    function onScrollHeader() {
      if (!header) { return; }
      if (window.scrollY > 10) { header.classList.add('is-sticky'); }
      else { header.classList.remove('is-sticky'); }
    }
    window.addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();

    /* Mobile menu toggle */
    var toggle = document.getElementById('menu-toggle');
    var nav = document.getElementById('primary-menu');
    if (toggle && nav) {
      toggle.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      nav.addEventListener('click', function (e) {
        if (e.target && e.target.tagName === 'A') {
          nav.classList.remove('open');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });
    }

    /* Portfolio filter */
    var filterBtns = document.querySelectorAll('.filter-btn');
    var items = document.querySelectorAll('.portfolio-item');
    if (filterBtns.length && items.length) {
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          filterBtns.forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
          var filter = btn.getAttribute('data-filter');
          items.forEach(function (item) {
            var cats = (item.getAttribute('data-category') || '').split(' ');
            if (filter === 'all' || cats.indexOf(filter) !== -1) {
              item.classList.remove('hide');
            } else {
              item.classList.add('hide');
            }
          });
        });
      });
    }

    /* Testimonial slider with autoplay */
    var slider = document.getElementById('testimonial-slider');
    if (slider) {
      var track = slider.querySelector('.testimonial-track');
      var slides = slider.querySelectorAll('.testimonial-slide');
      var dotsWrap = document.getElementById('slider-dots');
      var prevBtn = document.getElementById('slider-prev');
      var nextBtn = document.getElementById('slider-next');
      var index = 0;
      var timer = null;
      var isRtl = document.documentElement.getAttribute('dir') === 'rtl';

      if (dotsWrap) {
        slides.forEach(function (_, i) {
          var dot = document.createElement('button');
          dot.type = 'button';
          dot.setAttribute('aria-label', 'Slide ' + (i + 1));
          if (i === 0) { dot.classList.add('active'); }
          dot.addEventListener('click', function () { goTo(i); restart(); });
          dotsWrap.appendChild(dot);
        });
      }
      var dots = dotsWrap ? dotsWrap.querySelectorAll('button') : [];

      function goTo(i) {
        index = (i + slides.length) % slides.length;
        var dir = isRtl ? 1 : -1;
        track.style.transform = 'translateX(' + (dir * index * 100) + '%)';
        dots.forEach(function (d, j) { d.classList.toggle('active', j === index); });
      }
      function restart() {
        if (timer) { clearInterval(timer); }
        timer = setInterval(function () { goTo(index + 1); }, 6000);
      }
      if (prevBtn) { prevBtn.addEventListener('click', function () { goTo(index - 1); restart(); }); }
      if (nextBtn) { nextBtn.addEventListener('click', function () { goTo(index + 1); restart(); }); }
      slider.addEventListener('mouseenter', function () { if (timer) { clearInterval(timer); } });
      slider.addEventListener('mouseleave', restart);
      if (slides.length > 1) { restart(); }
    }

    /* Animated stat counters on scroll */
    var counters = document.querySelectorAll('.counter');
    if (counters.length && 'IntersectionObserver' in window) {
      var counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) { return; }
          var el = entry.target;
          counterObserver.unobserve(el);
          var target = parseInt(el.getAttribute('data-target'), 10) || 0;
          var start = null;
          var duration = 1400;
          function step(ts) {
            if (!start) { start = ts; }
            var progress = Math.min((ts - start) / duration, 1);
            el.textContent = Math.round(target * progress);
            if (progress < 1) { requestAnimationFrame(step); }
          }
          requestAnimationFrame(step);
        });
      }, { threshold: 0.5 });
      counters.forEach(function (c) { counterObserver.observe(c); });
    } else {
      counters.forEach(function (c) { c.textContent = c.getAttribute('data-target') || '0'; });
    }

    /* Scroll reveal */
    var revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length && 'IntersectionObserver' in window) {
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

    /* FAQ accordion */
    document.querySelectorAll('.faq-item').forEach(function (item) {
      var q = item.querySelector('.faq-question');
      if (!q) { return; }
      q.addEventListener('click', function () {
        var wasOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(function (o) { o.classList.remove('open'); });
        if (!wasOpen) { item.classList.add('open'); }
      });
    });

    /* Contact form validation with success state */
    var form = document.getElementById('contact-form');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var valid = true;
        var name = document.getElementById('cf-name');
        var email = document.getElementById('cf-email');
        var message = document.getElementById('cf-message');
        function setValid(field, ok) {
          if (!field) { return; }
          field.classList.toggle('field-error', !ok);
          var msg = form.querySelector('.field-msg[data-for="' + field.id + '"]');
          if (msg) { msg.style.display = ok ? 'none' : 'block'; }
          if (!ok) { valid = false; }
        }
        setValid(name, !!(name && name.value.trim().length >= 2));
        setValid(email, !!(email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())));
        setValid(message, !!(message && message.value.trim().length >= 5));
        if (!valid) { return; }
        var success = document.getElementById('form-success');
        if (success) { success.classList.add('show'); }
        form.reset();
        if (success) { success.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
      });
    }

    /* Back to top */
    var backBtn = document.getElementById('back-to-top');
    if (backBtn) {
      window.addEventListener('scroll', function () {
        if (window.scrollY > 400) { backBtn.classList.add('show'); }
        else { backBtn.classList.remove('show'); }
      }, { passive: true });
      backBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

  });
})();
