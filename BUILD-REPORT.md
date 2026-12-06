# BUILD REPORT — 5 Professional Arabic WordPress Themes

Built: 6 Dec 2026, local only. **GitHub was NOT touched** (no repo, no push, no sign-in). These 5 themes are a SEPARATE project from the 10 HTML templates in `~/workspace/github/arabic-templates/` and are NOT part of the scheduled GitHub publish for the HTML templates.

Location: `~/workspace/github/wordpress-themes/` — 95 files total, ~1.3 MB.

## Per-theme summary

### 1. misho-store-pro — متجر إلكتروني (WooCommerce)
- 19 files, 244 KB — PHP 1,592 lines / CSS 338 / JS 180
- Palette: navy #2D1B69 + purple #5B2EE5/#7C3AED + orange #FF6B1A; fonts Cairo/Tajawal. Built from `~/workspace/misho-store/misho-store-standard-settings.md`.
- Files: style.css, rtl.css, functions.php (742 lines), header, footer, front-page, index, single, page, archive, search, 404, sidebar, comments, woocommerce/archive-product.php (minimal override), assets/js/main.js, demo-content.xml (21 items: 8 products with EGP prices, 3 offers, 4 posts), screenshot.png, README.md.
- Depth: Offers CPT + taxonomy + meta (discount %, expiry, featured) with expiry-aware helper; WooCommerce support (4 cols, 12/page, related); real % sale badge; COD note + flat 50 EGP shipping on cart/checkout; Customizer (colors, hero, announcement, footer, social, 6 section toggles); Theme Options page + one-click demo installer (guarded, runs once, sets WooCommerce page IDs); Dashboard widget (product/order counts); newsletter AJAX; cart-fragment refresh; hero slider autoplay 6s; live shop search filter.
- Screenshot: navy→purple gradient, "ميشو ستور برو / متجر إلكتروني / الدفع عند الاستلام وشحن ثابت 50 جنيه / Misho Store Pro - WooCommerce" — visually verified clean.

### 2. ward-store — متجر أزياء وتجميل (WooCommerce)
- 18 files, 244 KB — PHP 1,669 lines / CSS 848 / JS 197
- Palette: rose #BE123C/#E11D48 + gold #C9A227 + cream #FFF7ED; fonts Almarai + IBM Plex Sans Arabic. Editorial fashion layout, distinct from theme 1.
- Files: style.css, rtl.css, functions.php, header, footer, front-page, index, single, page, archive, search, 404, sidebar, comments, searchform.php, assets/js/main.js, demo-content.xml (21 items: 8 products 650–1450 EGP + SKUs + sale prices, 3 collections, 4 posts, 2 menus), screenshot.png.
- Depth: Collections (تشكيلات) CPT + Season taxonomy + meta (featured, color, season note); "جديد" (30 days) / "الأكثر مبيعاً" (10+ sales) badges; elegant "خصم N%" badge; COD note; free-shipping threshold setting; live-search AJAX endpoint; Customizer (color, hero, announcement, footer, social, 5 section toggles); Theme Options page + one-click installer (guarded); Dashboard widget (product/order counts); lookbook season filter; Instagram-style strip (CSS placeholders).
- Screenshot: rose→gold gradient with drawn gold/rose flower, "متجر ورد / أزياء وتجميل / فساتين، عطور، عناية بالبشرة" — visually verified clean.

### 3. hisham-brand-pro — موقع شخصي / بورتفوليو
- 18 files, 220 KB — PHP 1,545 lines / CSS 332 / JS 191
- Palette: teal #0F766E + charcoal #1F2937 + gold #C9A227; fonts Tajawal + IBM Plex Sans Arabic.
- Files: style.css, rtl.css, functions.php, header, footer, front-page, index, single, single-hisham_portfolio.php, page, archive, search, 404, sidebar, comments, assets/js/main.js, demo-content.xml (23 items: 6 portfolio, 4 testimonials, 3 experience, 4 posts), screenshot.png.
- Depth: Portfolio CPT + "نوع العمل" taxonomy + meta (client, URL, year); Testimonials CPT + meta (role/company, rating 1–5); Experience CPT + meta (company, role, years, current flag) as timeline; Customizer (color, logo, hero, about, footer, social, 4 section toggles); Theme Options page + one-click installer (guarded, creates pages + CPT content + menu); Dashboard widget (portfolio/testimonial/post counts); portfolio filter; testimonial slider with RTL-aware direction; animated stat counters; contact form validation.
- Demo persona is generic "أحمد محمد" (NOT Hisham's real bio — the theme is a template).
- Screenshot: charcoal→teal gradient, teal circle with "هـ" monogram, "هشام براند برو / موقع شخصي وبورتفوليو" — visually verified clean.
- Note: a duplicate `hbp_fallback_menu()` definition in header.php was caught and fixed during the build.

### 4. khidma-pro — شركة خدمات رقمية / استشارات
- 19 files, 280 KB — PHP 2,176 lines / CSS 443 / JS 252
- Palette: royal blue #1D4ED8 + emerald #059669 + #F3F4F6; fonts Cairo + IBM Plex Sans Arabic.
- Files: style.css, rtl.css, functions.php (1,083 lines), header, footer, front-page (403 lines), index, single, page, page-quote.php, archive, search, 404, sidebar, comments, assets/js/main.js, demo-content.xml (27 items: 6 services, 3 pricing plans, 4 team, 4 posts), screenshot.png, README.md.
- Depth: Services CPT + taxonomy + meta (icon, short desc, price from in EGP, featured); Pricing Plans CPT + meta (price EGP, period, features list, popular flag, CTA); Team CPT + meta (role, LinkedIn); Quote Request system — front-end form (shortcode `[khidma_quote_form]`) saves a private `quote_requests` post (nonce + sanitization + validation + admin email) with admin columns (service, budget, date, status) and status meta box; Customizer (colors, hero + 2 buttons, footer, 5 social links, 7 section toggles); Theme Options page + one-click installer (guarded); Dashboard widget (services/plans/quote counts); pricing monthly/yearly toggle (yearly = 12× monthly × 0.8); testimonial slider; FAQ accordion.
- Screenshot: blue→emerald gradient, "خدمة برو / شركة خدمات رقمية / خدمات، باقات أسعار، فريق عمل، طلب عرض سعر" — visually verified clean.
- Note: the "duplicate nonce" flag from the builder was checked — each meta-box callback outputs its own nonce field, which is correct WordPress practice; the quote callback has exactly one. No fix needed.

### 5. hajz-pro — عيادة / مركز طبي بالحجوزات
- 21 files, 256 KB — PHP 1,990 lines / CSS 384 / JS 230
- Palette: medical teal #0D9488 + mint #ECFDF5 + deep-teal dark sections; fonts Tajawal + Almarai.
- Files: style.css, rtl.css, functions.php (1,060 lines), header, footer, front-page, index, single, page, page-booking.php, archive, search, 404, sidebar, comments, searchform.php, assets/css/admin.css, assets/js/main.js, demo-content.xml (24 items: 6 services, 4 doctors, 4 posts, 6 specialty terms), screenshot.png, README.md.
- Depth: Medical Services CPT + Specialty taxonomy + meta (duration min, price EGP, featured); Doctors CPT + meta (specialty, working days, experience years); Appointments CPT (non-public) + meta (status pending/confirmed/cancelled + details table) + admin columns (patient, service, doctor, date, time, status, ref); REAL booking system — slots 9:00–21:00 every 30 min, lunch 13:00–14:00 excluded, AJAX slot loading with booked slots disabled per date+doctor, submit via admin-post.php (nonce + sanitization + validation: name ≥3, phone ≥10 digits, date not past, slot free), creates appointment with reference `HZ-XXXX`, success box shows the reference; Customizer (color, hero, working-hours, phone, footer, social, 6 section toggles); Theme Options page + one-click installer (guarded); Dashboard widget (today's appointment count + service/doctor/total stats); page-booking.php template with `?service=` preselect.
- Screenshot: teal background, white card, drawn medical cross, "حجز برو / عيادة ومركز طبي / حجز مواعيد، خدمات طبية، أطباء" — visually verified clean.

## Verification (done by coordinator, 6 Dec 2026)

- **PHP structure:** 66 PHP files — brace/paren/bracket balance check (strings/comments stripped) = 0 imbalances; every file opens with `<?php`. **No `php -l` was run — there is no PHP CLI on this machine. A real lint/activation on a WordPress install is still required before first use.**
- **XML:** all 5 `demo-content.xml` parse as well-formed WXR (21–27 items each).
- **JS:** `node --check` passed for all 5 `main.js` files.
- **style.css headers:** all 5 valid (Theme Name, Author: Hisham Ramadan, Author URI, Description, Version 1.0, License GPLv2 or later, Text Domain).
- **Screenshots:** all 5 are 1200×900 PNG, visually inspected — Arabic renders correctly (raqm shaping, Noto Naskh Arabic Bold), no tofu boxes. Earlier tofu issues (Latin lines, `•`, `|` in Noto Naskh) were fixed by the builders with DejaVu Sans for Latin and Arabic commas as separators.
- **Credits & rules:** footer line "Designed by Hisham Ramadan" → https://hisham-6wn.pages.dev present in all 5 footer.php files; full Hisham contact block (WhatsApp wa.me/201002204213, LinkedIn, email, website, both YouTube channels) present in all 5 functions.php files (Theme Options + Dashboard widget); grep scan: NO lorem ipsum, NO city/address anywhere, NO "أعدّ هذه الصفحة", NO word counts; EGP prices; generic demo names + discreet "محتوى تجريبي" note in every footer.
- **Not tested live:** no WordPress/PHP runtime exists on this machine — themes are code-complete but unactivated. The one-click installers, Customizer logic, and booking/quote flows were written carefully but not executed.

## What was NOT done

- Nothing published to GitHub or anywhere else. Local files only, per instructions.
- Per-theme README.md exists only for misho-store-pro, khidma-pro, hajz-pro (added by their builders); ward-store and hisham-brand-pro rely on the collection README.md above — installation steps are identical for all 5.
