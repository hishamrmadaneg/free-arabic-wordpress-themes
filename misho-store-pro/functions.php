<?php
/**
 * Misho Store Pro — functions.php
 * Theme setup, assets, WooCommerce support, Customizer, Theme Options page,
 * demo-content installer, dashboard widget, Offers CPT, hooks & filters.
 *
 * @package Misho_Store_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MISHO_STORE_PRO_VERSION', '1.0' );
define( 'MISHO_STORE_PRO_DIR', get_template_directory() );
define( 'MISHO_STORE_PRO_URI', get_template_directory_uri() );

/* ============================================================
   1. Theme setup
   ============================================================ */
function misho_store_pro_setup() {
    load_theme_textdomain( 'misho-store-pro', MISHO_STORE_PRO_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'automatic-feed-links' );

    register_nav_menus( array(
        'primary' => __( 'القائمة الرئيسية', 'misho-store-pro' ),
        'footer'  => __( 'قائمة الفوتر', 'misho-store-pro' ),
    ) );

    add_image_size( 'misho-product', 600, 600, true );
    add_image_size( 'misho-hero', 900, 700, true );
}
add_action( 'after_setup_theme', 'misho_store_pro_setup' );

/* ============================================================
   2. Widget areas: sidebar + 3 footer areas
   ============================================================ */
function misho_store_pro_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'الشريط الجانبي', 'misho-store-pro' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'يظهر بجانب المدونة وصفحات الأرشيف.', 'misho-store-pro' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
    for ( $i = 1; $i <= 3; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( __( 'فوتر %d', 'misho-store-pro' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => sprintf( __( 'عمود الفوتر رقم %d.', 'misho-store-pro' ), $i ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'misho_store_pro_widgets_init' );

/* ============================================================
   3. Enqueue styles & scripts (Cairo + Tajawal from Google Fonts)
   ============================================================ */
function misho_store_pro_enqueue_assets() {
    wp_enqueue_style(
        'misho-store-pro-fonts',
        'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'misho-store-pro-style',
        get_stylesheet_uri(),
        array( 'misho-store-pro-fonts' ),
        MISHO_STORE_PRO_VERSION
    );
    wp_enqueue_script(
        'misho-store-pro-main',
        MISHO_STORE_PRO_URI . '/assets/js/main.js',
        array(),
        MISHO_STORE_PRO_VERSION,
        true
    );
    wp_localize_script( 'misho-store-pro-main', 'mishoStorePro', array(
        'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
        'cartUrl'      => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
        'searchLabel'  => __( 'ابحث عن منتج…', 'misho-store-pro' ),
        'noResults'    => __( 'لا توجد منتجات مطابقة لبحثك.', 'misho-store-pro' ),
        'addedToCart'  => __( 'تمت الإضافة إلى السلة', 'misho-store-pro' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'misho_store_pro_enqueue_assets' );

/* ============================================================
   4. WooCommerce support + tweaks
   ============================================================ */
function misho_store_pro_woocommerce_setup() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'misho_store_pro_woocommerce_setup' );

/* Product grid: 4 columns, 12 products per page. */
add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 12; } );

/* Related products: 4 products, 4 columns. */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
} );

/* Upsells: 4 products. */
add_filter( 'woocommerce_upsell_display_args', function ( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
} );

/* Sale badge: show real discount percentage, e.g. "خصم 9%". */
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
    if ( ! $product->is_on_sale() ) {
        return '';
    }
    if ( $product->is_type( 'variable' ) ) {
        $percentages = array();
        foreach ( $product->get_available_variations() as $variation ) {
            if ( ! empty( $variation['display_regular_price'] ) && ! empty( $variation['display_price'] ) && $variation['display_regular_price'] > $variation['display_price'] ) {
                $percentages[] = round( 100 - ( $variation['display_price'] / $variation['display_regular_price'] * 100 ) );
            }
        }
        $percent = $percentages ? max( $percentages ) : 0;
    } else {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_sale_price();
        $percent = ( $regular > 0 && $sale > 0 && $regular > $sale ) ? round( 100 - ( $sale / $regular * 100 ) ) : 0;
    }
    if ( $percent > 0 ) {
        return '<span class="onsale">' . sprintf( esc_html__( 'خصم %d%%', 'misho-store-pro' ), $percent ) . '</span>';
    }
    return '<span class="onsale">' . esc_html__( 'خصم', 'misho-store-pro' ) . '</span>';
}, 10, 3 );

/* Custom "خصم" badge on the single product image (extra hook, same % logic). */
function misho_store_pro_single_discount_badge() {
    global $product;
    if ( ! $product || ! $product->is_on_sale() ) {
        return;
    }
    $regular = (float) $product->get_regular_price();
    $sale    = (float) $product->get_sale_price();
    if ( $regular > 0 && $sale > 0 && $regular > $sale ) {
        $percent = round( 100 - ( $sale / $regular * 100 ) );
        echo '<span class="discount-badge">' . sprintf( esc_html__( 'خصم %d%%', 'misho-store-pro' ), $percent ) . '</span>';
    }
}
add_action( 'woocommerce_before_single_product_summary', 'misho_store_pro_single_discount_badge', 5 );

/* COD note + flat shipping note on cart and checkout. */
function misho_store_pro_cod_note() {
    echo '<div class="cod-note">' . esc_html__( 'الدفع عند الاستلام متاح — ادفع فقط عندما يصلك طلبك.', 'misho-store-pro' ) . '</div>';
    echo '<p class="shipping-note">' . esc_html__( 'الشحن بسعر ثابت 50 جنيه، والتوصيل خلال 2–3 أيام عمل.', 'misho-store-pro' ) . '</p>';
}
add_action( 'woocommerce_before_cart', 'misho_store_pro_cod_note' );
add_action( 'woocommerce_before_checkout_form', 'misho_store_pro_cod_note' );

/* Checkout: make the phone field required and add an order note placeholder for COD. */
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
    $fields['billing']['billing_phone']['required']    = true;
    $fields['billing']['billing_phone']['placeholder'] = __( 'رقم الهاتف للتواصل عند التوصيل', 'misho-store-pro' );
    $fields['order']['order_comments']['placeholder']  = __( 'أي ملاحظات عن التوصيل أو الدفع عند الاستلام؟', 'misho-store-pro' );
    return $fields;
} );

/* Add a "الدفع عند الاستلام" hint on the checkout payment section. */
add_action( 'woocommerce_review_order_before_payment', function () {
    echo '<p class="shipping-note">' . esc_html__( 'الدفع عند الاستلام: لا تحتاج بطاقة بنكية — ادفع نقدًا عند استلام طلبك.', 'misho-store-pro' ) . '</p>';
} );

/* Hide the "Powered by" / generator clutter is handled in header.php; keep shop tidy. */
add_filter( 'woocommerce_product_loop_title_classes', function () { return 'woocommerce-loop-product__title'; } );

/* ============================================================
   5. Custom Post Type: عروض (Offers) + taxonomy تصنيف العرض
   ============================================================ */
function misho_store_pro_register_offer_cpt() {
    register_post_type( 'offer', array(
        'labels' => array(
            'name'               => __( 'عروض', 'misho-store-pro' ),
            'singular_name'      => __( 'عرض', 'misho-store-pro' ),
            'add_new'            => __( 'أضف عرضًا', 'misho-store-pro' ),
            'add_new_item'       => __( 'أضف عرضًا جديدًا', 'misho-store-pro' ),
            'edit_item'          => __( 'تعديل العرض', 'misho-store-pro' ),
            'new_item'           => __( 'عرض جديد', 'misho-store-pro' ),
            'view_item'          => __( 'عرض العرض', 'misho-store-pro' ),
            'search_items'       => __( 'بحث في العروض', 'misho-store-pro' ),
            'not_found'          => __( 'لا توجد عروض بعد.', 'misho-store-pro' ),
            'all_items'          => __( 'كل العروض', 'misho-store-pro' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-tag',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'offers' ),
    ) );

    register_taxonomy( 'offer_category', 'offer', array(
        'labels' => array(
            'name'          => __( 'تصنيف العرض', 'misho-store-pro' ),
            'singular_name' => __( 'تصنيف العرض', 'misho-store-pro' ),
            'add_new_item'  => __( 'أضف تصنيفًا جديدًا', 'misho-store-pro' ),
            'edit_item'     => __( 'تعديل التصنيف', 'misho-store-pro' ),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'offer-category' ),
    ) );
}
add_action( 'init', 'misho_store_pro_register_offer_cpt' );

/* Meta box: discount %, expiry date, featured flag. */
function misho_store_pro_offer_meta_box() {
    add_meta_box(
        'misho_offer_details',
        __( 'تفاصيل العرض', 'misho-store-pro' ),
        'misho_store_pro_offer_meta_box_html',
        'offer',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'misho_store_pro_offer_meta_box' );

function misho_store_pro_offer_meta_box_html( $post ) {
    wp_nonce_field( 'misho_offer_meta_save', 'misho_offer_meta_nonce' );
    $discount = get_post_meta( $post->ID, '_misho_offer_discount', true );
    $expiry   = get_post_meta( $post->ID, '_misho_offer_expiry', true );
    $featured = get_post_meta( $post->ID, '_misho_offer_featured', true );
    ?>
    <p>
        <label for="misho_offer_discount"><strong><?php esc_html_e( 'نسبة الخصم %', 'misho-store-pro' ); ?></strong></label><br>
        <input type="number" id="misho_offer_discount" name="misho_offer_discount" value="<?php echo esc_attr( $discount ); ?>" min="1" max="90" step="1" style="width:100%">
    </p>
    <p>
        <label for="misho_offer_expiry"><strong><?php esc_html_e( 'تاريخ انتهاء العرض', 'misho-store-pro' ); ?></strong></label><br>
        <input type="date" id="misho_offer_expiry" name="misho_offer_expiry" value="<?php echo esc_attr( $expiry ); ?>" style="width:100%">
    </p>
    <p>
        <label>
            <input type="checkbox" name="misho_offer_featured" value="1" <?php checked( $featured, '1' ); ?>>
            <?php esc_html_e( 'عرض مميز — يظهر أولًا في الصفحة الرئيسية', 'misho-store-pro' ); ?>
        </label>
    </p>
    <?php
}

function misho_store_pro_save_offer_meta( $post_id ) {
    if ( ! isset( $_POST['misho_offer_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['misho_offer_meta_nonce'] ) ), 'misho_offer_meta_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( isset( $_POST['misho_offer_discount'] ) ) {
        update_post_meta( $post_id, '_misho_offer_discount', absint( $_POST['misho_offer_discount'] ) );
    }
    if ( isset( $_POST['misho_offer_expiry'] ) ) {
        update_post_meta( $post_id, '_misho_offer_expiry', sanitize_text_field( wp_unslash( $_POST['misho_offer_expiry'] ) ) );
    }
    update_post_meta( $post_id, '_misho_offer_featured', isset( $_POST['misho_offer_featured'] ) ? '1' : '0' );
}
add_action( 'save_post_offer', 'misho_store_pro_save_offer_meta' );

/* Helper: active offers for the front page (not expired, featured first). */
function misho_store_pro_get_active_offers( $count = 3 ) {
    $today = current_time( 'Y-m-d' );
    $query = new WP_Query( array(
        'post_type'      => 'offer',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'meta_query'     => array(
            'relation' => 'OR',
            array(
                'key'     => '_misho_offer_expiry',
                'value'   => $today,
                'compare' => '>=',
                'type'    => 'DATE',
            ),
            array(
                'key'     => '_misho_offer_expiry',
                'compare' => 'NOT EXISTS',
            ),
        ),
        'orderby'  => 'meta_value_num',
        'meta_key' => '_misho_offer_featured',
        'order'    => 'DESC',
    ) );
    return $query;
}

/* ============================================================
   6. Customizer — real settings
   ============================================================ */
function misho_store_pro_customize_register( $wp_customize ) {

    /* --- Identity / colours --- */
    $wp_customize->add_setting( 'misho_primary_color', array(
        'default'           => '#2D1B69',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'misho_primary_color', array(
        'label'    => __( 'اللون الرئيسي (نيلي)', 'misho-store-pro' ),
        'section'  => 'colors',
        'settings' => 'misho_primary_color',
    ) ) );

    $wp_customize->add_setting( 'misho_accent_color', array(
        'default'           => '#FF6B1A',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'misho_accent_color', array(
        'label'    => __( 'لون الأزرار والأسعار (برتقالي)', 'misho-store-pro' ),
        'section'  => 'colors',
        'settings' => 'misho_accent_color',
    ) ) );

    /* --- Announcement bar --- */
    $wp_customize->add_section( 'misho_announcement', array(
        'title'    => __( 'الشريط العلوي', 'misho-store-pro' ),
        'priority' => 30,
    ) );
    $wp_customize->add_setting( 'misho_announcement_text', array(
        'default'           => 'الدفع عند الاستلام • شحن سريع • منتجات أصلية 100%',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'misho_announcement_text', array(
        'label'   => __( 'نص الشريط العلوي', 'misho-store-pro' ),
        'section' => 'misho_announcement',
        'type'    => 'text',
    ) );

    /* --- Hero --- */
    $wp_customize->add_section( 'misho_hero', array(
        'title'    => __( 'قسم البطل (Hero)', 'misho-store-pro' ),
        'priority' => 31,
    ) );
    $wp_customize->add_setting( 'misho_hero_title', array(
        'default'           => 'أحدث الهواتف بأفضل الأسعار',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'misho_hero_title', array(
        'label'   => __( 'عنوان البطل', 'misho-store-pro' ),
        'section' => 'misho_hero',
        'type'    => 'text',
    ) );
    $wp_customize->add_setting( 'misho_hero_text', array(
        'default'           => 'منتجات أصلية 100% بضمان حقيقي، الدفع عند الاستلام، وشحن سريع خلال 2–3 أيام عمل.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'misho_hero_text', array(
        'label'   => __( 'النص الفرعي للبطل', 'misho-store-pro' ),
        'section' => 'misho_hero',
        'type'    => 'textarea',
    ) );
    $wp_customize->add_setting( 'misho_hero_button_text', array(
        'default'           => 'تسوق الآن',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'misho_hero_button_text', array(
        'label'   => __( 'نص زر البطل', 'misho-store-pro' ),
        'section' => 'misho_hero',
        'type'    => 'text',
    ) );
    $wp_customize->add_setting( 'misho_hero_button_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'misho_hero_button_link', array(
        'label'       => __( 'رابط زر البطل (صفحة المتجر)', 'misho-store-pro' ),
        'section'     => 'misho_hero',
        'type'        => 'url',
        'description' => __( 'اتركه فارغًا ليربط تلقائيًا بصفحة المتجر.', 'misho-store-pro' ),
    ) );

    /* --- Social links --- */
    $wp_customize->add_section( 'misho_social', array(
        'title'    => __( 'روابط التواصل', 'misho-store-pro' ),
        'priority' => 32,
    ) );
    $socials = array(
        'misho_whatsapp'  => array( 'https://wa.me/201002204213', __( 'واتساب', 'misho-store-pro' ) ),
        'misho_linkedin'  => array( 'https://linkedin.com/in/hishamrmadan', __( 'لينكدإن', 'misho-store-pro' ) ),
        'misho_youtube'   => array( 'https://www.youtube.com/@leshkedha', __( 'يوتيوب', 'misho-store-pro' ) ),
        'misho_youtube_2' => array( 'https://www.youtube.com/@AlQissaAlKamilaTV', __( 'يوتيوب — القناة الثانية', 'misho-store-pro' ) ),
    );
    foreach ( $socials as $id => $data ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $data[0],
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $data[1],
            'section' => 'misho_social',
            'type'    => 'url',
        ) );
    }

    /* --- Footer text --- */
    $wp_customize->add_setting( 'misho_footer_text', array(
        'default'           => 'ميشو ستور — متجر إلكتروني يوفر أحدث الهواتف والإكسسوارات الأصلية بأفضل الأسعار، مع الدفع عند الاستلام وشحن سريع.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'misho_footer_text', array(
        'label'   => __( 'نص نبذة الفوتر', 'misho-store-pro' ),
        'section' => 'misho_social',
        'type'    => 'textarea',
    ) );

    /* --- Show / hide sections --- */
    $wp_customize->add_section( 'misho_sections', array(
        'title'    => __( 'إظهار وإخفاء الأقسام', 'misho-store-pro' ),
        'priority' => 33,
    ) );
    $toggles = array(
        'misho_show_slider'       => __( 'إظهار السلايدر الرئيسي', 'misho-store-pro' ),
        'misho_show_features'     => __( 'إظهار شريط المميزات', 'misho-store-pro' ),
        'misho_show_offers'       => __( 'إظهار قسم العروض', 'misho-store-pro' ),
        'misho_show_services'     => __( 'إظهار قسم خدماتنا', 'misho-store-pro' ),
        'misho_show_testimonials' => __( 'إظهار قسم آراء عملائنا', 'misho-store-pro' ),
        'misho_show_newsletter'   => __( 'إظهار النشرة البريدية', 'misho-store-pro' ),
    );
    foreach ( $toggles as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => true,
            'sanitize_callback' => 'misho_store_pro_sanitize_checkbox',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'misho_sections',
            'type'    => 'checkbox',
        ) );
    }
}
add_action( 'customize_register', 'misho_store_pro_customize_register' );

function misho_store_pro_sanitize_checkbox( $value ) {
    return (bool) $value;
}

/* Apply the chosen primary/accent colours as CSS variables. */
function misho_store_pro_customizer_css() {
    $primary = get_theme_mod( 'misho_primary_color', '#2D1B69' );
    $accent  = get_theme_mod( 'misho_accent_color', '#FF6B1A' );
    echo '<style>:root{--navy:' . esc_attr( $primary ) . ';--orange:' . esc_attr( $accent ) . ';}</style>' . "\n";
}
add_action( 'wp_head', 'misho_store_pro_customizer_css' );

/* ============================================================
   7. Theme Options admin page (under Appearance)
   ============================================================ */
function misho_store_pro_options_page() {
    add_theme_page(
        __( 'خيارات ميشو ستور برو', 'misho-store-pro' ),
        __( 'خيارات المتجر', 'misho-store-pro' ),
        'manage_options',
        'misho-store-pro-options',
        'misho_store_pro_options_page_html'
    );
}
add_action( 'admin_menu', 'misho_store_pro_options_page' );

function misho_store_pro_options_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $installed = get_option( 'misho_store_pro_demo_installed', false );
    ?>
    <div class="wrap" dir="rtl" style="text-align:right">
        <h1><?php esc_html_e( 'خيارات ميشو ستور برو', 'misho-store-pro' ); ?></h1>
        <p><?php esc_html_e( 'من هنا تضبط أهم إعدادات المتجر، وتستورد المحتوى التجريبي بضغطة واحدة.', 'misho-store-pro' ); ?></p>

        <h2><?php esc_html_e( 'المحتوى التجريبي', 'misho-store-pro' ); ?></h2>
        <?php if ( $installed ) : ?>
            <p><strong><?php esc_html_e( 'تم تثبيت المحتوى التجريبي من قبل.', 'misho-store-pro' ); ?></strong></p>
        <?php else : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <?php wp_nonce_field( 'misho_demo_install' ); ?>
                <input type="hidden" name="action" value="misho_install_demo">
                <p><?php esc_html_e( 'ينشئ الصفحات الأساسية (الرئيسية، المتجر، السلة، إتمام الشراء، تواصل معنا) ومنتجات وعروضًا تجريبية. يعمل مرة واحدة فقط.', 'misho-store-pro' ); ?></p>
                <p><input type="submit" class="button button-primary" value="<?php esc_attr_e( 'تثبيت المحتوى التجريبي الآن', 'misho-store-pro' ); ?>"></p>
            </form>
        <?php endif; ?>

        <h2><?php esc_html_e( 'طريقة الاستيراد اليدوي (ملف XML)', 'misho-store-pro' ); ?></h2>
        <ol>
            <li><?php esc_html_e( 'من لوحة التحكم: أدوات ← استيراد ← WordPress ← تشغيل المستورد.', 'misho-store-pro' ); ?></li>
            <li><?php esc_html_e( 'اختر ملف demo-content.xml المرفق مع القالب (مجلد القالب الرئيسي).', 'misho-store-pro' ); ?></li>
            <li><?php esc_html_e( 'فعّل خيار استيراد المرفقات، ثم اضغط "تنفيذ".', 'misho-store-pro' ); ?></li>
            <li><?php esc_html_e( 'بعد الاستيراد: المظهر ← تخصيص — اضبط الشريط العلوي والبطل وروابط التواصل، ثم المظهر ← القوائم — عيّن القائمة الرئيسية.', 'misho-store-pro' ); ?></li>
            <li><?php esc_html_e( 'تأكد أن WooCommerce مفعّل، وأن العملة جنيه مصري (EGP)، وأن الدفع عند الاستلام مفعّل.', 'misho-store-pro' ); ?></li>
        </ol>

        <h2><?php esc_html_e( 'إعدادات سريعة', 'misho-store-pro' ); ?></h2>
        <p>
            <a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'فتح المخصّص (الألوان والبطل والتواصل)', 'misho-store-pro' ); ?></a>
            <a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'إدارة القوائم', 'misho-store-pro' ); ?></a>
            <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=general' ) ); ?>"><?php esc_html_e( 'إعدادات WooCommerce', 'misho-store-pro' ); ?></a>
        </p>

        <h2><?php esc_html_e( 'تواصل مع المطوّر', 'misho-store-pro' ); ?></h2>
        <table class="form-table">
            <tr><th><?php esc_html_e( 'واتساب', 'misho-store-pro' ); ?></th><td><a href="https://wa.me/201002204213" target="_blank" rel="noopener">https://wa.me/201002204213</a></td></tr>
            <tr><th><?php esc_html_e( 'لينكدإن', 'misho-store-pro' ); ?></th><td><a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">https://linkedin.com/in/hishamrmadan</a></td></tr>
            <tr><th><?php esc_html_e( 'البريد الإلكتروني', 'misho-store-pro' ); ?></th><td><a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></td></tr>
            <tr><th><?php esc_html_e( 'الموقع', 'misho-store-pro' ); ?></th><td><a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">https://hisham-6wn.pages.dev</a></td></tr>
            <tr><th><?php esc_html_e( 'يوتيوب', 'misho-store-pro' ); ?></th><td><a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">https://www.youtube.com/@leshkedha</a><br><a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">https://www.youtube.com/@AlQissaAlKamilaTV</a></td></tr>
        </table>
    </div>
    <?php
}

/* One-click demo installer — guarded so it runs only once. */
function misho_store_pro_install_demo() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'misho_demo_install' ) ) {
        wp_die( esc_html__( 'غير مصرّح.', 'misho-store-pro' ) );
    }
    if ( get_option( 'misho_store_pro_demo_installed', false ) ) {
        wp_safe_redirect( admin_url( 'themes.php?page=misho-store-pro-options&demo=already' ) );
        exit;
    }

    $pages = array(
        'home'     => array( 'title' => __( 'الرئيسية', 'misho-store-pro' ), 'content' => __( 'مرحبًا بك في ميشو ستور — أحدث الهواتف والإكسسوارات الأصلية بأفضل الأسعار، مع الدفع عند الاستلام.', 'misho-store-pro' ) ),
        'shop'     => array( 'title' => __( 'المتجر', 'misho-store-pro' ), 'content' => '[products limit="12" columns="4"]' ),
        'cart'     => array( 'title' => __( 'السلة', 'misho-store-pro' ), 'content' => '[woocommerce_cart]' ),
        'checkout' => array( 'title' => __( 'إتمام الشراء', 'misho-store-pro' ), 'content' => '[woocommerce_checkout]' ),
        'contact'  => array( 'title' => __( 'تواصل معنا', 'misho-store-pro' ), 'content' => __( 'راسلنا في أي وقت — نرد خلال يوم عمل واحد. الدفع عند الاستلام، والشحن بسعر ثابت 50 جنيه خلال 2–3 أيام عمل.', 'misho-store-pro' ) ),
    );
    $created = array();
    foreach ( $pages as $slug => $page ) {
        $existing = get_page_by_path( $slug );
        if ( $existing ) {
            $created[ $slug ] = $existing->ID;
            continue;
        }
        $created[ $slug ] = wp_insert_post( array(
            'post_title'   => $page['title'],
            'post_name'    => $slug,
            'post_content' => $page['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ) );
    }

    /* Front page + blog page. */
    if ( ! empty( $created['home'] ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $created['home'] );
    }
    /* WooCommerce page IDs (only if WooCommerce is active). */
    if ( class_exists( 'WooCommerce' ) ) {
        if ( ! empty( $created['shop'] ) ) {
            update_option( 'woocommerce_shop_page_id', $created['shop'] );
        }
        if ( ! empty( $created['cart'] ) ) {
            update_option( 'woocommerce_cart_page_id', $created['cart'] );
        }
        if ( ! empty( $created['checkout'] ) ) {
            update_option( 'woocommerce_checkout_page_id', $created['checkout'] );
        }
    }

    /* Sample offers (CPT). */
    $offers = array(
        array( 'title' => __( 'خصم على الهواتف الذكية', 'misho-store-pro' ), 'discount' => 15, 'featured' => '1' ),
        array( 'title' => __( 'عرض الإكسسوارات', 'misho-store-pro' ), 'discount' => 20, 'featured' => '0' ),
        array( 'title' => __( 'تخفيضات نهاية الأسبوع', 'misho-store-pro' ), 'discount' => 10, 'featured' => '0' ),
    );
    foreach ( $offers as $offer ) {
        $id = wp_insert_post( array(
            'post_title'   => $offer['title'],
            'post_content' => __( 'عرض لفترة محدودة — الكمية محدودة، والدفع عند الاستلام متاح.', 'misho-store-pro' ),
            'post_status'  => 'publish',
            'post_type'    => 'offer',
        ) );
        if ( $id ) {
            update_post_meta( $id, '_misho_offer_discount', $offer['discount'] );
            update_post_meta( $id, '_misho_offer_expiry', gmdate( 'Y-m-d', strtotime( '+30 days' ) ) );
            update_post_meta( $id, '_misho_offer_featured', $offer['featured'] );
        }
    }

    /* Primary menu (Home / Shop / Cart / Checkout / Contact). */
    $menu_name = __( 'القائمة الرئيسية', 'misho-store-pro' );
    $menu = wp_get_nav_menu_object( $menu_name );
    if ( ! $menu ) {
        $menu_id = wp_create_nav_menu( $menu_name );
        if ( $menu_id && ! is_wp_error( $menu_id ) ) {
            $order = 1;
            foreach ( array( 'home', 'shop', 'cart', 'checkout', 'contact' ) as $slug ) {
                if ( empty( $created[ $slug ] ) ) {
                    continue;
                }
                wp_update_nav_menu_item( $menu_id, 0, array(
                    'menu-item-object-id' => $created[ $slug ],
                    'menu-item-object'    => 'page',
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $order++,
                ) );
            }
            $locations = get_theme_mod( 'nav_menu_locations' );
            $locations['primary'] = $menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }
    }

    update_option( 'misho_store_pro_demo_installed', true );
    wp_safe_redirect( admin_url( 'themes.php?page=misho-store-pro-options&demo=done' ) );
    exit;
}
add_action( 'admin_post_misho_install_demo', 'misho_store_pro_install_demo' );

/* ============================================================
   8. Admin dashboard widget — welcome + quick stats
   ============================================================ */
function misho_store_pro_dashboard_widget() {
    wp_add_dashboard_widget(
        'misho_store_pro_dashboard',
        __( 'ميشو ستور برو — مرحبًا بك', 'misho-store-pro' ),
        'misho_store_pro_dashboard_widget_html'
    );
}
add_action( 'wp_dashboard_setup', 'misho_store_pro_dashboard_widget' );

function misho_store_pro_dashboard_widget_html() {
    $product_count = 0;
    $order_count   = 0;
    if ( class_exists( 'WooCommerce' ) ) {
        $product_count = (int) wp_count_posts( 'product' )->publish;
        $order_count   = (int) wp_count_posts( 'shop_order' )->publish;
        $order_count  += (int) wp_count_posts( 'shop_order' )->processing;
        $order_count  += (int) wp_count_posts( 'shop_order' )->completed;
    }
    $post_count = (int) wp_count_posts( 'post' )->publish;
    ?>
    <p><strong><?php esc_html_e( 'أهلًا بك في قالب ميشو ستور برو.', 'misho-store-pro' ); ?></strong></p>
    <p><?php esc_html_e( 'الدفع عند الاستلام مفعّل، والشحن بسعر ثابت 50 جنيه.', 'misho-store-pro' ); ?></p>
    <ul>
        <li><?php printf( esc_html__( 'المنتجات: %d', 'misho-store-pro' ), $product_count ); ?> — <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><?php esc_html_e( 'إدارة المنتجات', 'misho-store-pro' ); ?></a></li>
        <li><?php printf( esc_html__( 'الطلبات: %d', 'misho-store-pro' ), $order_count ); ?> — <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>"><?php esc_html_e( 'إدارة الطلبات', 'misho-store-pro' ); ?></a></li>
        <li><?php printf( esc_html__( 'المقالات: %d', 'misho-store-pro' ), $post_count ); ?></li>
    </ul>
    <p>
        <a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'المخصّص', 'misho-store-pro' ); ?></a>
        <a class="button" href="<?php echo esc_url( admin_url( 'themes.php?page=misho-store-pro-options' ) ); ?>"><?php esc_html_e( 'خيارات المتجر', 'misho-store-pro' ); ?></a>
    </p>
    <hr>
    <p><strong><?php esc_html_e( 'تواصل مع المطوّر', 'misho-store-pro' ); ?></strong></p>
    <p>
        <?php esc_html_e( 'واتساب:', 'misho-store-pro' ); ?> <a href="https://wa.me/201002204213" target="_blank" rel="noopener">https://wa.me/201002204213</a><br>
        <?php esc_html_e( 'لينكدإن:', 'misho-store-pro' ); ?> <a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">https://linkedin.com/in/hishamrmadan</a><br>
        <?php esc_html_e( 'البريد:', 'misho-store-pro' ); ?> <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a><br>
        <?php esc_html_e( 'الموقع:', 'misho-store-pro' ); ?> <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">https://hisham-6wn.pages.dev</a><br>
        <?php esc_html_e( 'يوتيوب:', 'misho-store-pro' ); ?> <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">@leshkedha</a> • <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">@AlQissaAlKamilaTV</a>
    </p>
    <?php
}

/* ============================================================
   9. Helpers & small extras
   ============================================================ */

/* Excerpt length + "read more". */
add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/* Add "خصم" data to the body class on shop pages for styling hooks. */
add_filter( 'body_class', function ( $classes ) {
    if ( function_exists( 'is_shop' ) && is_shop() ) {
        $classes[] = 'misho-shop';
    }
    return $classes;
} );

/* Newsletter form handler (no plugin needed — stores as a simple option list). */
function misho_store_pro_newsletter_submit() {
    check_ajax_referer( 'misho_newsletter', 'nonce' );
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => __( 'من فضلك أدخل بريدًا إلكترونيًا صحيحًا.', 'misho-store-pro' ) ) );
    }
    $list = get_option( 'misho_store_pro_newsletter', array() );
    if ( ! in_array( $email, $list, true ) ) {
        $list[] = $email;
        update_option( 'misho_store_pro_newsletter', $list );
    }
    wp_send_json_success( array( 'message' => __( 'شكرًا لاشتراكك! ستصلك أحدث العروض أولًا بأول.', 'misho-store-pro' ) ) );
}
add_action( 'wp_ajax_misho_newsletter', 'misho_store_pro_newsletter_submit' );
add_action( 'wp_ajax_nopriv_misho_newsletter', 'misho_store_pro_newsletter_submit' );

/* Cart fragments: keep the header cart count live. */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
    ob_start();
    ?>
    <span class="cart-count"><?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span>
    <?php
    $fragments['span.cart-count'] = ob_get_clean();
    return $fragments;
} );
