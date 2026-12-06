/**
 * Hajz Pro — main.js (vanilla JS)
 * قائمة الجوال، نموذج الحجز، الأسئلة الشائعة، سلايدر الآراء، العودة للأعلى، الهيدر الثابت.
 */
(function () {
  'use strict';

  var hajz = window.hajzPro || {};
  var i18n = hajz.i18n || {};

  function $(sel, ctx) { return (ctx || document).querySelector(sel); }
  function $all(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

  document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Sticky header + back-to-top ---------- */
    var header = $('.site-header');
    var backTop = $('#back-to-top');
    function onScroll() {
      var y = window.scrollY || window.pageYOffset;
      if (header) { header.classList.toggle('is-sticky', y > 10); }
      if (backTop) { backTop.classList.toggle('show', y > 500); }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    if (backTop) {
      backTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    /* ---------- Mobile menu ---------- */
    var toggle = $('#menu-toggle');
    var nav = $('#site-navigation');
    if (toggle && nav) {
      toggle.addEventListener('click', function () {
        var open = nav.classList.toggle('toggled');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      $all('a', nav).forEach(function (a) {
        a.addEventListener('click', function () {
          nav.classList.remove('toggled');
          toggle.setAttribute('aria-expanded', 'false');
        });
      });
    }

    /* ---------- FAQ accordion ---------- */
    $all('.faq-item').forEach(function (item) {
      var btn = $('.faq-question', item);
      var answer = $('.faq-answer', item);
      if (!btn || !answer) { return; }
      btn.addEventListener('click', function () {
        var isOpen = item.classList.contains('open');
        $all('.faq-item.open').forEach(function (other) {
          other.classList.remove('open');
          var a = $('.faq-answer', other);
          if (a) { a.style.maxHeight = null; }
        });
        if (!isOpen) {
          item.classList.add('open');
          answer.style.maxHeight = answer.scrollHeight + 'px';
        }
      });
    });

    /* ---------- Testimonial slider ---------- */
    var slider = $('#testimonial-slider');
    if (slider) {
      var slides = $all('.testimonial', slider);
      var dots = $all('.slider-dot', slider);
      var current = 0;
      var timer = null;
      function show(i) {
        if (!slides.length) { return; }
        current = (i + slides.length) % slides.length;
        slides.forEach(function (s, idx) { s.classList.toggle('active', idx === current); });
        dots.forEach(function (d, idx) { d.classList.toggle('active', idx === current); });
      }
      function restart() {
        if (timer) { clearInterval(timer); }
        timer = setInterval(function () { show(current + 1); }, 6000);
      }
      dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
          show(parseInt(dot.getAttribute('data-slide'), 10) || 0);
          restart();
        });
      });
      $all('.slider-arrow', slider).forEach(function (arrow) {
        arrow.addEventListener('click', function () {
          show(current + (arrow.getAttribute('data-slide') === 'next' ? 1 : -1));
          restart();
        });
      });
      slider.addEventListener('mouseenter', function () { if (timer) { clearInterval(timer); } });
      slider.addEventListener('mouseleave', restart);
      restart();
    }

    /* ---------- Booking form ---------- */
    var forms = $all('.booking-form');
    forms.forEach(function (form) {
      var dateInput = $('#hajz_date', form);
      var doctorSelect = $('#hajz_doctor', form);
      var serviceSelect = $('#hajz_service', form);
      var slotsWrap = $('#hajz-time-slots', form);
      var timeInput = $('#hajz_time', form);

      if (dateInput && hajz.today) {
        dateInput.min = hajz.today;
        if (!dateInput.value) { dateInput.value = hajz.today; }
      }

      // فلترة الأطباء حسب تخصص الخدمة المختارة.
      function filterDoctors() {
        if (!serviceSelect || !doctorSelect) { return; }
        var opt = serviceSelect.options[serviceSelect.selectedIndex];
        var spec = opt ? opt.getAttribute('data-specialty') : '';
        var hasVisible = false;
        $all('option', doctorSelect).forEach(function (o) {
          if (!o.value) { return; }
          var show = !spec || spec === '0' || o.getAttribute('data-specialty') === spec || o.getAttribute('data-specialty') === '0';
          o.style.display = show ? '' : 'none';
          o.disabled = !show;
          if (show) { hasVisible = true; }
        });
        if (!hasVisible) {
          $all('option', doctorSelect).forEach(function (o) { o.style.display = ''; o.disabled = false; });
        }
      }
      if (serviceSelect) {
        serviceSelect.addEventListener('change', function () { filterDoctors(); loadSlots(); });
        filterDoctors();
      }

      function renderSlots(allSlots, booked) {
        if (!slotsWrap) { return; }
        slotsWrap.innerHTML = '';
        timeInput.value = '';
        if (!allSlots || !allSlots.length) {
          slotsWrap.innerHTML = '<p class="slots-hint">' + (i18n.noSlots || 'لا توجد مواعيد متاحة.') + '</p>';
          return;
        }
        var available = 0;
        allSlots.forEach(function (t) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'time-slot';
          btn.textContent = t;
          btn.setAttribute('data-time', t);
          if (booked && booked.indexOf(t) !== -1) {
            btn.disabled = true;
            btn.classList.add('booked');
            btn.title = 'محجوز';
          } else {
            available++;
            btn.addEventListener('click', function () {
              $all('.time-slot', slotsWrap).forEach(function (b) { b.classList.remove('selected'); });
              btn.classList.add('selected');
              timeInput.value = t;
              setError('hajz_time', '');
            });
          }
          slotsWrap.appendChild(btn);
        });
        if (!available) {
          slotsWrap.innerHTML = '<p class="slots-hint">' + (i18n.noSlots || 'لا توجد مواعيد متاحة.') + '</p>';
        }
      }

      function loadSlots() {
        if (!slotsWrap || !dateInput || !doctorSelect) { return; }
        var date = dateInput.value;
        var doctor = doctorSelect.value;
        if (!date || !doctor) {
          slotsWrap.innerHTML = '<p class="slots-hint">' + (i18n.chooseDateDoctor || 'اختر التاريخ والطبيب أولاً.') + '</p>';
          return;
        }
        slotsWrap.innerHTML = '<p class="slots-hint">' + (i18n.loading || 'جارٍ التحميل…') + '</p>';
        var body = new URLSearchParams();
        body.append('action', 'hajz_get_slots');
        body.append('nonce', hajz.nonce || '');
        body.append('date', date);
        body.append('doctor', doctor);
        fetch(hajz.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res && res.success && res.data) {
              renderSlots(res.data.slots, res.data.booked);
            } else {
              slotsWrap.innerHTML = '<p class="slots-hint">' + (i18n.noSlots || 'لا توجد مواعيد متاحة.') + '</p>';
            }
          })
          .catch(function () {
            slotsWrap.innerHTML = '<p class="slots-hint">' + (i18n.noSlots || 'لا توجد مواعيد متاحة.') + '</p>';
          });
      }

      if (dateInput) { dateInput.addEventListener('change', loadSlots); }
      if (doctorSelect) { doctorSelect.addEventListener('change', loadSlots); }
      loadSlots();

      function setError(field, msg) {
        var el = form.querySelector('[data-error-for="' + field + '"]');
        if (el) {
          el.textContent = msg;
          el.classList.toggle('show', !!msg);
        }
      }

      form.addEventListener('submit', function (e) {
        var ok = true;
        var name = $('#hajz_patient', form);
        var phone = $('#hajz_phone', form);
        if (!name || name.value.trim().length < 3) { setError('hajz_patient', 'يرجى إدخال الاسم الكامل.'); ok = false; } else { setError('hajz_patient', ''); }
        var digits = phone ? phone.value.replace(/\D/g, '') : '';
        if (!phone || digits.length < 10) { setError('hajz_phone', i18n.badPhone || 'يرجى إدخال رقم هاتف صحيح.'); ok = false; } else { setError('hajz_phone', ''); }
        if (!dateInput || !dateInput.value) { setError('hajz_date', 'يرجى اختيار التاريخ.'); ok = false; } else { setError('hajz_date', ''); }
        if (!timeInput || !timeInput.value) { setError('hajz_time', i18n.chooseSlot || 'يرجى اختيار وقت الموعد.'); ok = false; } else { setError('hajz_time', ''); }
        if (!serviceSelect || !serviceSelect.value || !doctorSelect || !doctorSelect.value) { ok = false; }
        if (!ok) {
          e.preventDefault();
          var firstErr = form.querySelector('.field-error.show');
          if (firstErr) { firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        }
      });
    });
  });
})();
