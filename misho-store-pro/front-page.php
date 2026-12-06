<?php
/**
 * Front page — Misho Store Pro
 * Order: hero slider, features bar, categories, featured products,
 * offers (CPT), accessories banner, services, why us, testimonials,
 * store description, newsletter.
 *
 * @package Misho_Store_Pro
 */

get_header();

$shop_url = get_theme_mod( 'misho_hero_button_link', '' );
if ( ! $shop_url && function_exists( 'wc_get_page_id' ) ) {
    $shop_url = get_permalink( wc_get_page_id( 'shop' ) );
}
if ( ! $shop_url ) {
    $shop_url = home_url( '/shop/' );
}
?>

<?php if ( get_theme_mod( 'misho_show_slider', true ) ) : ?>
<section class="hero" aria-label="<?php esc_attr_e( 'أحدث العروض', 'misho-store-pro' ); ?>">
    <div class="hero-slider" id="hero-slider" data-autoplay="6000">
        <?php
        $slides = array(
            array(
                'title'    => get_theme_mod( 'misho_hero_title', 'أحدث الهواتف بأفضل الأسعار' ),
                'text'     => get_theme_mod( 'misho_hero_text', 'منتجات أصلية 100% بضمان حقيقي، الدفع عند الاستلام، وشحن سريع خلال 2–3 أيام عمل.' ),
                'price'    => '49,999',
                'old'      => '54,999',
                'discount' => '9%',
                'label'    => __( 'جنيه', 'misho-store-pro' ),
            ),
            array(
                'title'    => __( 'سماعات لاسلكية بصوت نقي', 'misho-store-pro' ),
                'text'     => __( 'بطارية تدوم طوال اليوم، وعزل ضوضاء، وضمان حقيقي على كل قطعة.', 'misho-store-pro' ),
                'price'    => '1,899',
                'old'      => '2,499',
                'discount' => '24%',
                'label'    => __( 'جنيه', 'misho-store-pro' ),
            ),
            array(
                'title'    => __( 'ساعات ذكية تتبع يومك', 'misho-store-pro' ),
                'text'     => __( 'تتبع صحي ورياضي، شاشة واضحة، وبطارية قوية — بأفضل سعر في السوق.', 'misho-store-pro' ),
                'price'    => '2,499',
                'old'      => '3,199',
                'discount' => '22%',
                'label'    => __( 'جنيه', 'misho-store-pro' ),
            ),
        );
        // $shop_url is defined at the top of this template.
        foreach ( $slides as $i => $slide ) :
            ?>
            <article class="hero-slide<?php echo 0 === $i ? ' is-active' : ''; ?>">
                <div class="container">
                    <div class="hero-text">
                        <h1><?php echo esc_html( $slide['title'] ); ?></h1>
                        <p><?php echo esc_html( $slide['text'] ); ?></p>
                        <p class="hero-price">
                            <?php echo esc_html( $slide['price'] ); ?> <?php echo esc_html( $slide['label'] ); ?>
                            <del><?php echo esc_html( $slide['old'] ); ?> <?php echo esc_html( $slide['label'] ); ?></del>
                            <span class="discount-badge"><?php printf( esc_html__( 'خصم %s', 'misho-store-pro' ), esc_html( $slide['discount'] ) ); ?></span>
                        </p>
                        <a class="btn" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( get_theme_mod( 'misho_hero_button_text', 'تسوق الآن' ) ); ?></a>
                    </div>
                    <div class="hero-media" aria-hidden="true">
                        <span style="font-size:7rem;line-height:1"><?php echo 0 === $i ? '📱' : ( 1 === $i ? '🎧' : '⌚' ); ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        <button class="hero-arrow hero-prev" id="hero-prev" aria-label="<?php esc_attr_e( 'السابق', 'misho-store-pro' ); ?>">‹</button>
        <button class="hero-arrow hero-next" id="hero-next" aria-label="<?php esc_attr_e( 'التالي', 'misho-store-pro' ); ?>">›</button>
        <div class="hero-dots" id="hero-dots" role="tablist" aria-label="<?php esc_attr_e( 'شرائح العرض', 'misho-store-pro' ); ?>">
            <?php foreach ( $slides as $i => $slide ) : ?>
                <button class="hero-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr( $i ); ?>" aria-label="<?php printf( esc_attr__( 'شريحة %d', 'misho-store-pro' ), $i + 1 ); ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ( get_theme_mod( 'misho_show_features', true ) ) : ?>
<section class="features-bar">
    <div class="container">
        <div class="feature-item"><span class="feature-icon">💵</span><span><?php esc_html_e( 'الدفع عند الاستلام', 'misho-store-pro' ); ?></span></div>
        <div class="feature-item"><span class="feature-icon">🚚</span><span><?php esc_html_e( 'شحن سريع خلال 2–3 أيام عمل', 'misho-store-pro' ); ?></span></div>
        <div class="feature-item"><span class="feature-icon">✅</span><span><?php esc_html_e( 'منتجات أصلية 100%', 'misho-store-pro' ); ?></span></div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title"><span class="sale-word"><?php esc_html_e( 'تسوّق حسب الفئة', 'misho-store-pro' ); ?></span><?php esc_html_e( 'تصفح المتجر', 'misho-store-pro' ); ?></h2>
        <p class="section-sub"><?php esc_html_e( 'اختر الفئة التي تناسبك — هواتف، إكسسوارات، سماعات، وساعات ذكية.', 'misho-store-pro' ); ?></p>
        <div class="cat-grid">
            <?php
            $cats = array(
                array( __( 'هواتف ذكية', 'misho-store-pro' ), __( 'أحدث الهواتف بأفضل الأسعار', 'misho-store-pro' ) ),
                array( __( 'إكسسوارات', 'misho-store-pro' ), __( 'جرابات وواقيات وشواحن أصلية', 'misho-store-pro' ) ),
                array( __( 'سماعات', 'misho-store-pro' ), __( 'سماعات سلكية ولاسلكية بصوت نقي', 'misho-store-pro' ) ),
                array( __( 'ساعات ذكية', 'misho-store-pro' ), __( 'تتبع صحي ورياضي طوال اليوم', 'misho-store-pro' ) ),
            );
            foreach ( $cats as $cat ) :
                ?>
                <div class="cat-card">
                    <h3><?php echo esc_html( $cat[0] ); ?></h3>
                    <p><?php echo esc_html( $cat[1] ); ?></p>
                    <a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'تسوق الآن ←', 'misho-store-pro' ); ?></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2 class="section-title"><span class="sale-word">SALE</span><?php esc_html_e( 'منتجات مميزة', 'misho-store-pro' ); ?></h2>
        <p class="section-sub"><?php esc_html_e( 'أفضل العروض على الهواتف والإكسسوارات — السعر المخفّض واضح، والسعر القديم مشطوب.', 'misho-store-pro' ); ?></p>
        <?php if ( function_exists( 'woocommerce' ) || shortcode_exists( 'products' ) ) : ?>
            <?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
        <?php else : ?>
            <p class="no-results"><?php esc_html_e( 'فعّل إضافة WooCommerce لعرض المنتجات هنا.', 'misho-store-pro' ); ?></p>
        <?php endif; ?>
        <p style="text-align:center;margin-top:28px"><a class="btn btn-navy" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'عرض كل المنتجات', 'misho-store-pro' ); ?></a></p>
    </div>
</section>

<?php if ( get_theme_mod( 'misho_show_offers', true ) ) : ?>
    <?php $offers = misho_store_pro_get_active_offers( 3 ); ?>
    <?php if ( $offers->have_posts() ) : ?>
    <section class="section">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e( 'عروض اليوم', 'misho-store-pro' ); ?></h2>
            <p class="section-sub"><?php esc_html_e( 'عروض لفترة محدودة — اطلب الآن قبل انتهاء العرض.', 'misho-store-pro' ); ?></p>
            <div class="offers-grid">
                <?php
                while ( $offers->have_posts() ) :
                    $offers->the_post();
                    $discount = (int) get_post_meta( get_the_ID(), '_misho_offer_discount', true );
                    $expiry   = get_post_meta( get_the_ID(), '_misho_offer_expiry', true );
                    $featured = get_post_meta( get_the_ID(), '_misho_offer_featured', true );
                    ?>
                    <article class="offer-card<?php echo '1' === $featured ? ' offer-featured' : ''; ?>">
                        <p class="offer-discount"><?php printf( esc_html__( 'خصم %d%%', 'misho-store-pro' ), $discount ); ?></p>
                        <h3><?php the_title(); ?></h3>
                        <div><?php the_excerpt(); ?></div>
                        <?php if ( $expiry ) : ?>
                            <p class="offer-expiry"><?php printf( esc_html__( 'ينتهي في: %s', 'misho-store-pro' ), esc_html( $expiry ) ); ?></p>
                        <?php endif; ?>
                        <a class="btn" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'استفد من العرض', 'misho-store-pro' ); ?></a>
                    </article>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="accessories-banner">
            <h2><?php esc_html_e( 'قسم الإكسسوارات المميز', 'misho-store-pro' ); ?></h2>
            <p><?php esc_html_e( 'كل ما يكمل جهازك — أصلي، وبضمان، وبأسعار واضحة.', 'misho-store-pro' ); ?></p>
            <div class="chips">
                <span class="chip"><?php esc_html_e( 'جرابات', 'misho-store-pro' ); ?></span>
                <span class="chip"><?php esc_html_e( 'واقيات شاشة', 'misho-store-pro' ); ?></span>
                <span class="chip"><?php esc_html_e( 'شواحن', 'misho-store-pro' ); ?></span>
                <span class="chip"><?php esc_html_e( 'كابلات', 'misho-store-pro' ); ?></span>
                <span class="chip"><?php esc_html_e( 'سماعات', 'misho-store-pro' ); ?></span>
            </div>
            <p style="margin-top:22px"><a class="btn" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'تسوق الإكسسوارات', 'misho-store-pro' ); ?></a></p>
        </div>
    </div>
</section>

<?php if ( get_theme_mod( 'misho_show_services', true ) ) : ?>
<section class="section section-alt">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'خدماتنا', 'misho-store-pro' ); ?></h2>
        <p class="section-sub"><?php esc_html_e( 'نهتم بكل تفصيلة — من اختيار المنتج حتى وصوله إلى بابك.', 'misho-store-pro' ); ?></p>
        <div class="services-grid">
            <?php
            $services = array(
                array( '🎧', __( 'إكسسوارات أصلية', 'misho-store-pro' ), __( 'إكسسوارات أصلية بجودة مضمونة لكل الأجهزة.', 'misho-store-pro' ) ),
                array( '🛡️', __( 'منتجات أصلية بضمان', 'misho-store-pro' ), __( 'كل منتج أصلي 100% ويأتي بضمان حقيقي.', 'misho-store-pro' ) ),
                array( '💵', __( 'الدفع عند الاستلام', 'misho-store-pro' ), __( 'ادفع فقط عندما يصلك طلبك — بدون بطاقة بنكية.', 'misho-store-pro' ) ),
                array( '🚚', __( 'شحن سريع', 'misho-store-pro' ), __( 'التوصيل خلال 2–3 أيام عمل بسعر ثابت 50 جنيه.', 'misho-store-pro' ) ),
                array( '🔄', __( 'إرجاع واستبدال سهل', 'misho-store-pro' ), __( 'إذا وصلك المنتج به عيب، نستبدله لك بسهولة.', 'misho-store-pro' ) ),
                array( '💬', __( 'دعم عملاء', 'misho-store-pro' ), __( 'فريقنا يرد على استفساراتك ويساعدك في الاختيار.', 'misho-store-pro' ) ),
            );
            foreach ( $services as $service ) :
                ?>
                <div class="service-card">
                    <div class="service-icon"><?php echo esc_html( $service[0] ); ?></div>
                    <h3><?php echo esc_html( $service[1] ); ?></h3>
                    <p><?php echo esc_html( $service[2] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'لماذا ميشو ستور؟', 'misho-store-pro' ); ?></h2>
        <div class="why-grid">
            <?php
            $whys = array(
                array( __( 'أفضل الأسعار', 'misho-store-pro' ), __( 'أسعار منافسة وخصومات حقيقية على مدار العام.', 'misho-store-pro' ) ),
                array( __( 'أصلي 100%', 'misho-store-pro' ), __( 'لا نبيع إلا المنتجات الأصلية المضمونة.', 'misho-store-pro' ) ),
                array( __( 'الدفع عند الاستلام', 'misho-store-pro' ), __( 'اطلب براحتك وادفع عند الاستلام.', 'misho-store-pro' ) ),
                array( __( 'شحن سريع', 'misho-store-pro' ), __( 'طلبك يصلك خلال 2–3 أيام عمل.', 'misho-store-pro' ) ),
            );
            foreach ( $whys as $why ) :
                ?>
                <div class="why-card">
                    <h3><?php echo esc_html( $why[0] ); ?></h3>
                    <p><?php echo esc_html( $why[1] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ( get_theme_mod( 'misho_show_testimonials', true ) ) : ?>
<section class="section section-alt">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'آراء عملائنا', 'misho-store-pro' ); ?></h2>
        <p class="section-sub"><?php esc_html_e( 'تجارب حقيقية لعملاء طلبوا من المتجر.', 'misho-store-pro' ); ?></p>
        <div class="testimonials-grid">
            <?php
            $testimonials = array(
                array( __( 'طلبت هاتفًا ووصلني خلال يومين، والتغليف ممتاز، والمنتج أصلي كما هو موصوف. تجربة مريحة من أول الطلب حتى الدفع عند الاستلام.', 'misho-store-pro' ), __( 'أحمد محمد', 'misho-store-pro' ) ),
                array( __( 'الأسعار واضحة بدون مفاجآت، والشحن 50 جنيه فقط. خدمة العملاء ردت عليّ بسرعة وساعدتني أختار السماعة المناسبة.', 'misho-store-pro' ), __( 'سارة علي', 'misho-store-pro' ) ),
                array( __( 'جرّبت الإكسسوارات أكثر من مرة — جودة ممتازة وسعر مناسب. أنصح بالمتجر لأي شخص يبحث عن منتج أصلي بسعر عادل.', 'misho-store-pro' ), __( 'محمود حسن', 'misho-store-pro' ) ),
            );
            foreach ( $testimonials as $t ) :
                ?>
                <article class="testimonial-card">
                    <div class="stars" aria-label="<?php esc_attr_e( 'تقييم 5 من 5', 'misho-store-pro' ); ?>">★★★★★</div>
                    <blockquote><?php echo esc_html( $t[0] ); ?></blockquote>
                    <cite>— <?php echo esc_html( $t[1] ); ?></cite>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'عن ميشو ستور', 'misho-store-pro' ); ?></h2>
        <p class="store-desc"><?php esc_html_e( 'ميشو ستور متجر إلكتروني يوفر أحدث الهواتف الذكية والإكسسوارات الأصلية — سماعات، شواحن، جرابات، واقيات شاشة، وساعات ذكية — بأفضل الأسعار وبضمان حقيقي. نؤمن أن التسوق الإلكتروني يجب أن يكون سهلًا وآمنًا: تطلب بضغطة واحدة، وتدفع عند الاستلام، ويصلك طلبك خلال 2–3 أيام عمل بسعر شحن ثابت 50 جنيه. كل منتج نعرضه أصلي 100%، وكل سعر نعرضه واضح بدون رسوم خفية.', 'misho-store-pro' ); ?></p>
    </div>
</section>

<?php if ( get_theme_mod( 'misho_show_newsletter', true ) ) : ?>
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="newsletter">
            <h2><?php esc_html_e( 'اشترك ليصلك جديد العروض', 'misho-store-pro' ); ?></h2>
            <p><?php esc_html_e( 'أحدث التخفيضات والمنتجات الجديدة — مرة واحدة في الأسبوع، وبدون إزعاج.', 'misho-store-pro' ); ?></p>
            <form class="newsletter-form" id="newsletter-form" method="post">
                <?php wp_nonce_field( 'misho_newsletter', 'misho_newsletter_nonce' ); ?>
                <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'البريد الإلكتروني', 'misho-store-pro' ); ?></label>
                <input type="email" id="newsletter-email" name="email" required placeholder="<?php esc_attr_e( 'بريدك الإلكتروني', 'misho-store-pro' ); ?>">
                <button type="submit" class="btn"><?php esc_html_e( 'اشترك الآن', 'misho-store-pro' ); ?></button>
            </form>
            <p class="newsletter-msg" id="newsletter-msg" role="status"></p>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
