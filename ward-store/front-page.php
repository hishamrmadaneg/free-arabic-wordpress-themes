<?php
/**
 * Front page — Ward Store
 * Editorial hero, categories, lookbook (CPT), best sellers,
 * new arrivals, testimonials, Instagram strip, newsletter.
 *
 * @package Ward_Store
 */

get_header();
?>

<!-- ============ HERO ============ -->
<section class="hero" id="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <span class="hero-kicker"><?php esc_html_e( 'تشكيلة الموسم الجديدة وصلت', 'ward-store' ); ?></span>
            <h1><?php echo esc_html( get_theme_mod( 'ward_hero_title', 'أناقة تليق بكِ في كل مناسبة' ) ); ?></h1>
            <p class="lead"><?php echo esc_html( get_theme_mod( 'ward_hero_text', 'تشكيلات مختارة بعناية من الأزياء النسائية والعطور والعناية بالبشرة — جودة تستحقينها وأسعار تناسبك.' ) ); ?></p>
            <div class="hero-cta">
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a class="btn" href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'ward_hero_button', 'تسوّقي الآن' ) ); ?></a>
                <?php endif; ?>
                <a class="btn btn-outline" href="#lookbook"><?php esc_html_e( 'شاهدي اللوك بوك', 'ward-store' ); ?></a>
            </div>
            <p class="hero-note"><strong><?php esc_html_e( 'الدفع عند الاستلام', 'ward-store' ); ?></strong> <?php esc_html_e( 'متاح — وشحن مجاني للطلبات فوق 1000 جنيه.', 'ward-store' ); ?></p>
            <div class="hero-slider-dots" role="tablist" aria-label="<?php esc_attr_e( 'شرائح الواجهة', 'ward-store' ); ?>">
                <button class="active" data-slide="0" aria-label="<?php esc_attr_e( 'الشريحة الأولى', 'ward-store' ); ?>"></button>
                <button data-slide="1" aria-label="<?php esc_attr_e( 'الشريحة الثانية', 'ward-store' ); ?>"></button>
                <button data-slide="2" aria-label="<?php esc_attr_e( 'الشريحة الثالثة', 'ward-store' ); ?>"></button>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card" data-hero-slide>
                <div class="hero-art">
                    <span class="art-emoji">🌹</span>
                    <h3 data-hero-title><?php esc_html_e( 'فساتين صيفية', 'ward-store' ); ?></h3>
                    <p data-hero-sub><?php esc_html_e( 'أقمشة خفيفة وألوان تفتح النفس', 'ward-store' ); ?></p>
                </div>
            </div>
            <span class="hero-badge-float"><?php esc_html_e( 'خصم حتى 40%', 'ward-store' ); ?></span>
        </div>
    </div>
</section>

<!-- ============ TRUST STRIP ============ -->
<div class="container">
    <div class="trust-strip">
        <div class="trust-item">
            <div class="icon">🚚</div>
            <h4><?php esc_html_e( 'شحن سريع', 'ward-store' ); ?></h4>
            <p><?php esc_html_e( 'توصيل خلال يومين إلى ثلاثة أيام', 'ward-store' ); ?></p>
        </div>
        <div class="trust-item">
            <div class="icon">💵</div>
            <h4><?php esc_html_e( 'الدفع عند الاستلام', 'ward-store' ); ?></h4>
            <p><?php esc_html_e( 'ادفعي عند وصول طلبك لباب البيت', 'ward-store' ); ?></p>
        </div>
        <div class="trust-item">
            <div class="icon">🔄</div>
            <h4><?php esc_html_e( 'استبدال سهل', 'ward-store' ); ?></h4>
            <p><?php esc_html_e( 'استبدال خلال 14 يوماً بدون تعقيد', 'ward-store' ); ?></p>
        </div>
        <div class="trust-item">
            <div class="icon">✨</div>
            <h4><?php esc_html_e( 'منتجات أصلية', 'ward-store' ); ?></h4>
            <p><?php esc_html_e( 'عطور وعناية أصلية 100%', 'ward-store' ); ?></p>
        </div>
    </div>
</div>

<!-- ============ CATEGORIES ============ -->
<?php if ( get_theme_mod( 'ward_show_collections', true ) ) : ?>
<section class="section" id="categories">
    <div class="container">
        <div class="section-head">
            <span class="section-kicker"><?php esc_html_e( 'تسوّقي حسب ذوقك', 'ward-store' ); ?></span>
            <h2><?php esc_html_e( 'أقسام المتجر', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'من الفساتين إلى العطور — كل ما تحتاجه إطلالتك في مكان واحد.', 'ward-store' ); ?></p>
        </div>
        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <?php
            $cats = get_terms( array(
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
                'number'     => 4,
            ) );
            ?>
            <?php if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) : ?>
                <div class="cat-grid">
                    <?php
                    $cat_icons = array( '👗', '🌸', '💄', '👜' );
                    $ci = 0;
                    foreach ( $cats as $cat ) :
                        $icon = $cat_icons[ $ci % count( $cat_icons ) ];
                        $ci++;
                    ?>
                        <article class="cat-card">
                            <div class="cat-art"><?php echo esc_html( $icon ); ?></div>
                            <div class="cat-body">
                                <h3><a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></h3>
                                <p class="cat-count"><?php echo esc_html( sprintf( _n( '%d منتج', '%d منتج', $cat->count, 'ward-store' ), $cat->count ) ); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <div class="cat-grid">
                <?php
                $fallback_cats = array(
                    array( '👗', 'فساتين', 'أحدث صيحات الفساتين الصيفية والمناسبات' ),
                    array( '🌸', 'عطور', 'عطور شرقية وفرنسية تدوم طوال اليوم' ),
                    array( '💄', 'عناية بالبشرة', 'روتين عناية يومي لبشرة نضرة ومشرقة' ),
                    array( '👜', 'إكسسوارات', 'حقائب ومجوهرات تكمل إطلالتك' ),
                );
                foreach ( $fallback_cats as $fc ) :
                ?>
                    <article class="cat-card">
                        <div class="cat-art"><?php echo esc_html( $fc[0] ); ?></div>
                        <div class="cat-body">
                            <h3><?php echo esc_html( $fc[1] ); ?></h3>
                            <p class="cat-count"><?php echo esc_html( $fc[2] ); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============ LOOKBOOK (Collections CPT) ============ -->
<?php if ( get_theme_mod( 'ward_show_lookbook', true ) ) : ?>
<section class="section lookbook" id="lookbook">
    <div class="container">
        <div class="section-head">
            <span class="section-kicker"><?php esc_html_e( 'إطلالات منسقة', 'ward-store' ); ?></span>
            <h2><?php esc_html_e( 'اللوك بوك — تشكيلات الموسم', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'تشكيلات كاملة منسقة لكِ — اختاري الموسم وشاهدي الإطلالة.', 'ward-store' ); ?></p>
        </div>

        <?php
        $seasons = get_terms( array(
            'taxonomy'   => 'season',
            'hide_empty' => false,
        ) );
        ?>
        <?php if ( ! empty( $seasons ) && ! is_wp_error( $seasons ) ) : ?>
            <div class="lookbook-filters" role="tablist">
                <button class="filter-btn active" data-filter="all"><?php esc_html_e( 'الكل', 'ward-store' ); ?></button>
                <?php foreach ( $seasons as $season ) : ?>
                    <button class="filter-btn" data-filter="<?php echo esc_attr( $season->slug ); ?>"><?php echo esc_html( $season->name ); ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php
        $lookbook = new WP_Query( array(
            'post_type'      => 'collection',
            'posts_per_page' => 6,
            'post_status'    => 'publish',
            'meta_key'       => '_ward_featured',
            'orderby'        => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ),
        ) );
        ?>
        <?php if ( $lookbook->have_posts() ) : ?>
            <div class="lookbook-grid">
                <?php
                $look_icons = array( '🌹', '🌸', '💐', '🌺', '🌷', '🪷' );
                $li = 0;
                while ( $lookbook->have_posts() ) :
                    $lookbook->the_post();
                    $color = get_post_meta( get_the_ID(), '_ward_color', true );
                    if ( ! $color ) {
                        $color = '#BE123C';
                    }
                    $note = get_post_meta( get_the_ID(), '_ward_season_note', true );
                    $terms = get_the_terms( get_the_ID(), 'season' );
                    $season_slug = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';
                    $season_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
                    $icon = $look_icons[ $li % count( $look_icons ) ];
                    $li++;
                ?>
                    <article class="lookbook-card" data-season="<?php echo esc_attr( $season_slug ); ?>">
                        <div class="lookbook-art" style="background: linear-gradient(150deg, <?php echo esc_attr( $color ); ?>, #C9A227);">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'ward-store-lookbook', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                            <?php else : ?>
                                <span class="art-emoji"><?php echo esc_html( $icon ); ?></span>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo $note ? esc_html( $note ) : esc_html( get_the_excerpt() ); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="lookbook-body">
                            <div>
                                <h3 style="margin:0;font-size:1.1rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 12 ) ); ?></p>
                            </div>
                            <?php if ( $season_name ) : ?>
                                <span class="season-tag"><?php echo esc_html( $season_name ); ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="lookbook-grid">
                <?php
                $demo_looks = array(
                    array( '🌹', 'إطلالة ورد الصيف', 'صيف', 'فساتين خفيفة بألوان وردية تفتح النفس', '#BE123C' ),
                    array( '🌸', 'أناقة المساء', 'ربيع', 'إطلالات سهرة راقية بلمسة ذهبية', '#9D174D' ),
                    array( '💐', 'دفء الشتاء', 'شتاء', 'قطع شتوية أنيقة بألوان دافئة ومريحة', '#78350F' ),
                );
                foreach ( $demo_looks as $dl ) :
                ?>
                    <article class="lookbook-card" data-season="<?php echo esc_attr( $dl[1] ); ?>">
                        <div class="lookbook-art" style="background: linear-gradient(150deg, <?php echo esc_attr( $dl[4] ); ?>, #C9A227);">
                            <span class="art-emoji"><?php echo esc_html( $dl[0] ); ?></span>
                            <h3><?php echo esc_html( $dl[1] ); ?></h3>
                            <p><?php echo esc_html( $dl[3] ); ?></p>
                        </div>
                        <div class="lookbook-body">
                            <p><?php echo esc_html( $dl[3] ); ?></p>
                            <span class="season-tag"><?php echo esc_html( $dl[1] ); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============ BEST SELLERS ============ -->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<section class="section" id="best-sellers">
    <div class="container">
        <div class="section-head">
            <span class="section-kicker"><?php esc_html_e( 'اختيارات عميلاتنا', 'ward-store' ); ?></span>
            <h2><?php esc_html_e( 'الأكثر مبيعاً', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'القطع التي أحبّتها عميلاتنا أكثر من غيرها — جرّبيها بنفسك.', 'ward-store' ); ?></p>
        </div>
        <?php echo do_shortcode( '[best_selling_products per_page="4" columns="4"]' ); ?>
    </div>
</section>

<!-- ============ NEW ARRIVALS ============ -->
<section class="section" id="new-arrivals" style="background:#fff;">
    <div class="container">
        <div class="section-head">
            <span class="section-kicker"><?php esc_html_e( 'وصل حديثاً', 'ward-store' ); ?></span>
            <h2><?php esc_html_e( 'أحدث المنتجات', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'كل جديد متجر ورد — قبل نفاد الكمية.', 'ward-store' ); ?></p>
        </div>
        <?php echo do_shortcode( '[recent_products per_page="4" columns="4"]' ); ?>
    </div>
</section>
<?php endif; ?>

<!-- ============ TESTIMONIALS ============ -->
<?php if ( get_theme_mod( 'ward_show_testimonials', true ) ) : ?>
<section class="section" id="testimonials">
    <div class="container">
        <div class="section-head">
            <span class="section-kicker"><?php esc_html_e( 'قالوا عنا', 'ward-store' ); ?></span>
            <h2><?php esc_html_e( 'آراء عميلاتنا', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'تجربة حقيقية من عميلات جرّبن منتجاتنا وأحببنها.', 'ward-store' ); ?></p>
        </div>
        <div class="testi-grid">
            <article class="testi-card">
                <div class="stars">★★★★★</div>
                <blockquote>«الفستان وصلني بجودة أحلى من الصور، والمقاس مظبوط تماماً. أول مرة أطلب أونلاين وأكون مبسوطة كده.»</blockquote>
                <div class="who"><span class="avatar">س</span><div><strong>سارة أحمد</strong><span><?php esc_html_e( 'عميلة — فستان صيفي', 'ward-store' ); ?></span></div></div>
            </article>
            <article class="testi-card">
                <div class="stars">★★★★★</div>
                <blockquote>«العطر ثابت طول اليوم وريحته تحفة. التغليف كان شيك جداً ووصلني هدية جاهزة من غير ما أطلب.»</blockquote>
                <div class="who"><span class="avatar">م</span><div><strong>منى خالد</strong><span><?php esc_html_e( 'عميلة — عطر شرقي', 'ward-store' ); ?></span></div></div>
            </article>
            <article class="testi-card">
                <div class="stars">★★★★★</div>
                <blockquote>«طلبت سيروم العناية ولاحظت فرق في بشرتي من أول أسبوع. الدفع عند الاستلام ريحني جداً.»</blockquote>
                <div class="who"><span class="avatar">هـ</span><div><strong>هدى محمد</strong><span><?php esc_html_e( 'عميلة — عناية بالبشرة', 'ward-store' ); ?></span></div></div>
            </article>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ INSTAGRAM STRIP ============ -->
<?php if ( get_theme_mod( 'ward_show_instagram', true ) ) : ?>
<section class="section insta-strip" id="instagram">
    <div class="container">
        <div class="section-head">
            <span class="section-kicker">@ward.store</span>
            <h2><?php esc_html_e( 'تابعينا على إنستغرام', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'إطلالات يومية، نصائح عناية، وعروض حصرية للمتابعات.', 'ward-store' ); ?></p>
        </div>
        <div class="insta-grid">
            <div class="insta-item">👗</div>
            <div class="insta-item">🌹</div>
            <div class="insta-item">💄</div>
            <div class="insta-item">👜</div>
            <div class="insta-item">🌸</div>
            <div class="insta-item">✨</div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ NEWSLETTER ============ -->
<?php if ( get_theme_mod( 'ward_show_newsletter', true ) ) : ?>
<section class="section">
    <div class="container">
        <div class="newsletter">
            <h2><?php esc_html_e( 'اشتركي في نشرتنا واحصلي على خصم 10%', 'ward-store' ); ?></h2>
            <p><?php esc_html_e( 'أحدث التشكيلات والعروض تصلك أول بأول — بدون إزعاج.', 'ward-store' ); ?></p>
            <form class="newsletter-form" id="newsletter-form" method="post" action="#">
                <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'بريدك الإلكتروني', 'ward-store' ); ?></label>
                <input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e( 'بريدك الإلكتروني', 'ward-store' ); ?>" required />
                <button type="submit" class="btn btn-gold"><?php esc_html_e( 'اشتركي الآن', 'ward-store' ); ?></button>
            </form>
            <p class="newsletter-msg" id="newsletter-msg" aria-live="polite"></p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ FAQ ============ -->
<section class="section" id="faq" style="padding-top:0;">
    <div class="container" style="max-width:820px;">
        <div class="section-head">
            <span class="section-kicker"><?php esc_html_e( 'عندك سؤال؟', 'ward-store' ); ?></span>
            <h2><?php esc_html_e( 'الأسئلة الشائعة', 'ward-store' ); ?></h2>
        </div>
        <div class="faq-item">
            <button class="faq-q" type="button"><?php esc_html_e( 'هل الدفع عند الاستلام متاح؟', 'ward-store' ); ?> <span class="faq-icon">▾</span></button>
            <div class="faq-a"><p><?php esc_html_e( 'نعم، يمكنك الدفع نقداً عند وصول طلبك، بدون أي رسوم إضافية.', 'ward-store' ); ?></p></div>
        </div>
        <div class="faq-item">
            <button class="faq-q" type="button"><?php esc_html_e( 'كم يستغرق التوصيل؟', 'ward-store' ); ?> <span class="faq-icon">▾</span></button>
            <div class="faq-a"><p><?php esc_html_e( 'عادة من يومين إلى ثلاثة أيام عمل، والشحن مجاني للطلبات فوق 1000 جنيه.', 'ward-store' ); ?></p></div>
        </div>
        <div class="faq-item">
            <button class="faq-q" type="button"><?php esc_html_e( 'هل يمكنني استبدال المنتج؟', 'ward-store' ); ?> <span class="faq-icon">▾</span></button>
            <div class="faq-a"><p><?php esc_html_e( 'نعم، الاستبدال متاح خلال 14 يوماً بشرط أن يكون المنتج بحالته الأصلية.', 'ward-store' ); ?></p></div>
        </div>
        <div class="faq-item">
            <button class="faq-q" type="button"><?php esc_html_e( 'هل المنتجات أصلية؟', 'ward-store' ); ?> <span class="faq-icon">▾</span></button>
            <div class="faq-a"><p><?php esc_html_e( 'جميع العطور ومنتجات العناية لدينا أصلية 100% ومن مصادر موثوقة.', 'ward-store' ); ?></p></div>
        </div>
    </div>
</section>

<?php
get_footer();
