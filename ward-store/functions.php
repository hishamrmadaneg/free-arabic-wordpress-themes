<?php
/**
 * Ward Store — functions.php
 *
 * Theme setup, assets, WooCommerce support, Customizer,
 * Custom Post Types, Theme Options page, demo-content installer
 * and admin dashboard widget.
 *
 * @package Ward_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WARD_STORE_VERSION', '1.0' );
define( 'WARD_STORE_DIR', get_template_directory() );
define( 'WARD_STORE_URI', get_template_directory_uri() );

/* ============================================================
   1. THEME SETUP
   ============================================================ */

function ward_store_setup() {
    // Translations.
    load_theme_textdomain( 'ward-store', WARD_STORE_DIR . '/languages' );

    // Title tag.
    add_theme_support( 'title-tag' );

    // Featured images.
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'ward-store-hero', 900, 700, true );
    add_image_size( 'ward-store-product', 600, 600, true );
    add_image_size( 'ward-store-lookbook', 700, 520, true );

    // Nav menus.
    register_nav_menus( array(
        'primary' => esc_html__( 'القائمة الرئيسية', 'ward-store' ),
        'footer'  => esc_html__( 'قائمة التذييل', 'ward-store' ),
    ) );

    // HTML5 markup.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom logo + background.
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'custom-background', array(
        'default-color' => 'FFF7ED',
    ) );

    // Editor styles.
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );

    // WooCommerce.
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Responsive embeds.
    add_theme_support( 'responsive-embeds' );

    // Wide / full alignment.
    add_theme_support( 'align-wide' );
}
add_action( 'after_setup_theme', 'ward_store_setup' );

/* ============================================================
   2. WIDGET AREAS
   ============================================================ */

function ward_store_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'الشريط الجانبي', 'ward-store' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'يظهر بجانب المقالات والصفحات.', 'ward-store' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    for ( $i = 1; $i <= 3; $i++ ) {
        register_sidebar( array(
            /* translators: %d: footer area number */
            'name'          => sprintf( esc_html__( 'تذييل %d', 'ward-store' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(
                /* translators: %d: footer area number */
                esc_html__( 'عمود التذييل رقم %d.', 'ward-store' ),
                $i
            ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'ward_store_widgets_init' );

/* ============================================================
   3. ASSETS — styles, scripts, Google Fonts
   ============================================================ */

function ward_store_enqueue_assets() {
    // Google Fonts: Almarai + IBM Plex Sans Arabic.
    wp_enqueue_style(
        'ward-store-fonts',
        'https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Main stylesheet.
    wp_enqueue_style(
        'ward-store-style',
        get_stylesheet_uri(),
        array( 'ward-store-fonts' ),
        WARD_STORE_VERSION
    );

    // RTL stylesheet is loaded automatically by WordPress when is_rtl().

    // Main script.
    wp_enqueue_script(
        'ward-store-main',
        WARD_STORE_URI . '/assets/js/main.js',
        array(),
        WARD_STORE_VERSION,
        true
    );

    // AJAX endpoint for live search.
    wp_localize_script( 'ward-store-main', 'wardStore', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'ward_store_search' ),
    ) );

    // Threaded comments.
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'ward_store_enqueue_assets' );

/* ============================================================
   4. WOOCOMMERCE TWEAKS
   ============================================================ */

// Products per row / per page.
add_filter( 'loop_shop_columns', function () {
    return 4;
} );
add_filter( 'loop_shop_per_page', function () {
    return 12;
} );

// Related products.
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
} );

// Elegant sale badge: "خصم 25%".
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
    if ( ! $product->is_on_sale() ) {
        return '';
    }
    if ( $product->is_type( 'variable' ) ) {
        $percentages = array();
        foreach ( $product->get_children() as $child_id ) {
            $variation = wc_get_product( $child_id );
            if ( ! $variation ) {
                continue;
            }
            $regular = (float) $variation->get_regular_price();
            $sale    = (float) $variation->get_sale_price();
            if ( $regular > 0 && $sale > 0 ) {
                $percentages[] = round( 100 - ( $sale / $regular * 100 ) );
            }
        }
        $percent = $percentages ? max( $percentages ) : 0;
    } else {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_sale_price();
        $percent = ( $regular > 0 && $sale > 0 ) ? round( 100 - ( $sale / $regular * 100 ) ) : 0;
    }
    $label = $percent > 0
        ? sprintf( esc_html__( 'خصم %d%%', 'ward-store' ), $percent )
        : esc_html__( 'خصم', 'ward-store' );
    return '<span class="onsale">' . esc_html( $label ) . '</span>';
}, 10, 3 );

// Custom product badges: "جديد" (last 30 days) + "الأكثر مبيعاً".
function ward_store_product_badges() {
    global $product;
    if ( ! $product ) {
        return;
    }
    $badges = array();
    $post_date = get_the_date( 'U' );
    if ( $post_date && ( time() - (int) $post_date ) < 30 * DAY_IN_SECONDS ) {
        $badges[] = '<span class="badge badge-new">' . esc_html__( 'جديد', 'ward-store' ) . '</span>';
    }
    $total_sales = (int) $product->get_total_sales();
    if ( $total_sales >= 10 ) {
        $badges[] = '<span class="badge badge-bestseller">' . esc_html__( 'الأكثر مبيعاً', 'ward-store' ) . '</span>';
    }
    if ( $badges ) {
        echo '<div class="product-badges">' . implode( '', $badges ) . '</div>';
    }
}
add_action( 'woocommerce_before_shop_loop_item_title', 'ward_store_product_badges', 5 );
add_action( 'woocommerce_before_single_product_summary', 'ward_store_product_badges', 5 );

// "الدفع عند الاستلام" note under the add-to-cart button.
function ward_store_cod_note() {
    echo '<p class="cod-note" style="margin-top:.8rem;color:#BE123C;font-weight:700;">'
        . esc_html__( 'الدفع عند الاستلام متاح — ادفع عند وصول طلبك.', 'ward-store' )
        . '</p>';
}
add_action( 'woocommerce_after_add_to_cart_button', 'ward_store_cod_note' );

// Cart fragments: keep the header cart count live.
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
    ob_start();
    ward_store_cart_count();
    $fragments['span.cart-count'] = ob_get_clean();
    return $fragments;
} );

function ward_store_cart_count() {
    $count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    echo '<span class="cart-count">' . esc_html( (string) $count ) . '</span>';
}

// WooCommerce wrapper: use our container instead of the default.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', function () {
    echo '<main class="container" style="padding:2.5rem 0;"><div class="woocommerce-wrap">';
} );
add_action( 'woocommerce_after_main_content', function () {
    echo '</div></main>';
} );

/* ============================================================
   5. CUSTOM POST TYPE — تشكيلات (Collections / Lookbook)
   ============================================================ */

function ward_store_register_collections() {
    $labels = array(
        'name'               => esc_html__( 'التشكيلات', 'ward-store' ),
        'singular_name'      => esc_html__( 'تشكيلة', 'ward-store' ),
        'add_new'            => esc_html__( 'أضف تشكيلة', 'ward-store' ),
        'add_new_item'       => esc_html__( 'أضف تشكيلة جديدة', 'ward-store' ),
        'edit_item'          => esc_html__( 'تعديل التشكيلة', 'ward-store' ),
        'new_item'           => esc_html__( 'تشكيلة جديدة', 'ward-store' ),
        'view_item'          => esc_html__( 'عرض التشكيلة', 'ward-store' ),
        'search_items'       => esc_html__( 'ابحث في التشكيلات', 'ward-store' ),
        'not_found'          => esc_html__( 'لا توجد تشكيلات بعد.', 'ward-store' ),
        'not_found_in_trash' => esc_html__( 'لا توجد تشكيلات في السلة.', 'ward-store' ),
        'menu_name'          => esc_html__( 'التشكيلات', 'ward-store' ),
    );

    register_post_type( 'collection', array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'collections' ),
        'show_in_rest'       => true,
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'menu_icon'          => 'dashicons-heart',
        'menu_position'      => 21,
    ) );

    register_taxonomy( 'season', 'collection', array(
        'labels' => array(
            'name'          => esc_html__( 'الموسم', 'ward-store' ),
            'singular_name' => esc_html__( 'موسم', 'ward-store' ),
            'add_new_item'  => esc_html__( 'أضف موسماً جديداً', 'ward-store' ),
        ),
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'season' ),
        'show_admin_column' => true,
    ) );
}
add_action( 'init', 'ward_store_register_collections' );

// Meta box: season note, featured flag, collection color.
function ward_store_collection_meta_box() {
    add_meta_box(
        'ward_store_collection_details',
        esc_html__( 'تفاصيل التشكيلة', 'ward-store' ),
        'ward_store_collection_meta_box_html',
        'collection',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'ward_store_collection_meta_box' );

function ward_store_collection_meta_box_html( $post ) {
    wp_nonce_field( 'ward_store_collection_save', 'ward_store_collection_nonce' );
    $featured = get_post_meta( $post->ID, '_ward_featured', true );
    $color    = get_post_meta( $post->ID, '_ward_color', true );
    if ( ! $color ) {
        $color = '#BE123C';
    }
    $season_note = get_post_meta( $post->ID, '_ward_season_note', true );
    ?>
    <p>
        <label>
            <input type="checkbox" name="ward_featured" value="1" <?php checked( $featured, '1' ); ?> />
            <?php esc_html_e( 'تشكيلة مميزة (تظهر أولاً في اللوك بوك)', 'ward-store' ); ?>
        </label>
    </p>
    <p>
        <label for="ward_color"><?php esc_html_e( 'لون التشكيلة', 'ward-store' ); ?></label><br />
        <input type="color" id="ward_color" name="ward_color" value="<?php echo esc_attr( $color ); ?>" />
    </p>
    <p>
        <label for="ward_season_note"><?php esc_html_e( 'ملاحظة الموسم', 'ward-store' ); ?></label><br />
        <input type="text" id="ward_season_note" name="ward_season_note" class="widefat"
               value="<?php echo esc_attr( $season_note ); ?>"
               placeholder="<?php esc_attr_e( 'مثال: إصدار محدود', 'ward-store' ); ?>" />
    </p>
    <?php
}

function ward_store_save_collection_meta( $post_id ) {
    if ( ! isset( $_POST['ward_store_collection_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ward_store_collection_nonce'] ) ), 'ward_store_collection_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    update_post_meta( $post_id, '_ward_featured', isset( $_POST['ward_featured'] ) ? '1' : '0' );
    if ( isset( $_POST['ward_color'] ) ) {
        update_post_meta( $post_id, '_ward_color', sanitize_hex_color( wp_unslash( $_POST['ward_color'] ) ) );
    }
    if ( isset( $_POST['ward_season_note'] ) ) {
        update_post_meta( $post_id, '_ward_season_note', sanitize_text_field( wp_unslash( $_POST['ward_season_note'] ) ) );
    }
}
add_action( 'save_post_collection', 'ward_store_save_collection_meta' );

/* ============================================================
   6. CUSTOMIZER
   ============================================================ */

function ward_store_customize_register( $wp_customize ) {
    // --- Colors ---
    $wp_customize->add_setting( 'ward_primary_color', array(
        'default'           => '#BE123C',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'ward_primary_color', array(
        'label'    => esc_html__( 'اللون الرئيسي', 'ward-store' ),
        'section'  => 'colors',
        'settings' => 'ward_primary_color',
    ) ) );

    // --- Hero section ---
    $wp_customize->add_section( 'ward_hero', array(
        'title'    => esc_html__( 'القسم الرئيسي (Hero)', 'ward-store' ),
        'priority' => 30,
    ) );

    $hero_fields = array(
        'ward_hero_title'  => array( esc_html__( 'عنوان الواجهة', 'ward-store' ), 'أناقة تليق بكِ في كل مناسبة', 'sanitize_text_field' ),
        'ward_hero_text'   => array( esc_html__( 'نص الواجهة', 'ward-store' ), 'تشكيلات مختارة بعناية من الأزياء النسائية والعطور والعناية بالبشرة — جودة تستحقينها وأسعار تناسبك.', 'sanitize_textarea_field' ),
        'ward_hero_button' => array( esc_html__( 'نص زر الواجهة', 'ward-store' ), 'تسوّقي الآن', 'sanitize_text_field' ),
    );
    foreach ( $hero_fields as $id => $field ) {
        list( $label, $default, $sanitize ) = $field;
        $wp_customize->add_setting( $id, array(
            'default'           => $default,
            'sanitize_callback' => $sanitize,
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'ward_hero',
            'type'    => ( 'ward_hero_text' === $id ) ? 'textarea' : 'text',
        ) );
    }

    // --- Announcement bar ---
    $wp_customize->add_section( 'ward_announce', array(
        'title'    => esc_html__( 'شريط الإعلانات', 'ward-store' ),
        'priority' => 31,
    ) );
    $wp_customize->add_setting( 'ward_announce_text', array(
        'default'           => 'شحن مجاني للطلبات فوق 1000 جنيه — الدفع عند الاستلام متاح',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ward_announce_text', array(
        'label'   => esc_html__( 'نص شريط الإعلانات', 'ward-store' ),
        'section' => 'ward_announce',
        'type'    => 'text',
    ) );

    // --- Footer text ---
    $wp_customize->add_section( 'ward_footer', array(
        'title'    => esc_html__( 'التذييل', 'ward-store' ),
        'priority' => 32,
    ) );
    $wp_customize->add_setting( 'ward_footer_text', array(
        'default'           => 'متجر ورد — وجهتك الأولى للأزياء النسائية والعطور والعناية بالبشرة. جودة تستحقينها، وأسعار تناسبك.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'ward_footer_text', array(
        'label'   => esc_html__( 'نص التذييل', 'ward-store' ),
        'section' => 'ward_footer',
        'type'    => 'textarea',
    ) );

    // --- Social links ---
    $wp_customize->add_section( 'ward_social', array(
        'title'    => esc_html__( 'روابط التواصل', 'ward-store' ),
        'priority' => 33,
    ) );
    $socials = array(
        'ward_social_whatsapp'  => array( esc_html__( 'واتساب', 'ward-store' ), 'https://wa.me/201002204213' ),
        'ward_social_facebook'  => array( esc_html__( 'فيسبوك', 'ward-store' ), '' ),
        'ward_social_instagram' => array( esc_html__( 'إنستغرام', 'ward-store' ), '' ),
        'ward_social_youtube'   => array( esc_html__( 'يوتيوب', 'ward-store' ), 'https://www.youtube.com/@leshkedha' ),
    );
    foreach ( $socials as $id => $social ) {
        list( $label, $default ) = $social;
        $wp_customize->add_setting( $id, array(
            'default'           => $default,
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'ward_social',
            'type'    => 'url',
        ) );
    }

    // --- Show / hide sections ---
    $wp_customize->add_section( 'ward_sections', array(
        'title'    => esc_html__( 'أقسام الصفحة الرئيسية', 'ward-store' ),
        'priority' => 34,
    ) );
    $sections = array(
        'ward_show_lookbook'      => esc_html__( 'إظهار قسم اللوك بوك (التشكيلات)', 'ward-store' ),
        'ward_show_collections'   => esc_html__( 'إظهار قسم التصنيفات', 'ward-store' ),
        'ward_show_testimonials'  => esc_html__( 'إظهار قسم آراء العميلات', 'ward-store' ),
        'ward_show_newsletter'    => esc_html__( 'إظهار قسم النشرة البريدية', 'ward-store' ),
        'ward_show_instagram'     => esc_html__( 'إظهار شريط إنستغرام', 'ward-store' ),
    );
    foreach ( $sections as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => true,
            'sanitize_callback' => 'ward_store_sanitize_checkbox',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'ward_sections',
            'type'    => 'checkbox',
        ) );
    }
}
add_action( 'customize_register', 'ward_store_customize_register' );

function ward_store_sanitize_checkbox( $checked ) {
    return ( isset( $checked ) && true === $checked ) ? true : false;
}

// Apply the primary color chosen in the Customizer.
function ward_store_customizer_css() {
    $color = get_theme_mod( 'ward_primary_color', '#BE123C' );
    if ( '#BE123C' === $color ) {
        return;
    }
    $css = sprintf(
        ':root{--rose:%1$s;--rose-bright:%1$s;} a{color:%1$s;} .btn,.menu-toggle,.back-to-top{background:%1$s;border-color:%1$s;}',
        esc_attr( $color )
    );
    wp_add_inline_style( 'ward-store-style', $css );
}
add_action( 'wp_enqueue_scripts', 'ward_store_customizer_css' );

/* ============================================================
   7. THEME OPTIONS PAGE (Appearance → Ward Store)
   ============================================================ */

function ward_store_options_page() {
    add_theme_page(
        esc_html__( 'خيارات متجر ورد', 'ward-store' ),
        esc_html__( 'خيارات متجر ورد', 'ward-store' ),
        'manage_options',
        'ward-store-options',
        'ward_store_options_page_html'
    );
}
add_action( 'admin_menu', 'ward_store_options_page' );

function ward_store_contact_block_html() {
    ?>
    <div class="ward-contact-block" style="background:#fff;border:1px solid #EFD9D3;border-radius:14px;padding:16px 20px;margin-top:20px;">
        <h3 style="margin-top:0;"><?php esc_html_e( 'تواصل مع المطوّر', 'ward-store' ); ?></h3>
        <p><strong>Hisham Ramadan</strong></p>
        <ul style="line-height:2;">
            <li><?php esc_html_e( 'واتساب:', 'ward-store' ); ?> <a href="https://wa.me/201002204213" target="_blank" rel="noopener">https://wa.me/201002204213</a></li>
            <li><?php esc_html_e( 'لينكدإن:', 'ward-store' ); ?> <a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">https://linkedin.com/in/hishamrmadan</a></li>
            <li><?php esc_html_e( 'البريد:', 'ward-store' ); ?> <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
            <li><?php esc_html_e( 'الموقع:', 'ward-store' ); ?> <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">https://hisham-6wn.pages.dev</a></li>
            <li><?php esc_html_e( 'يوتيوب:', 'ward-store' ); ?> <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">@leshkedha</a> — <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">@AlQissaAlKamilaTV</a></li>
        </ul>
    </div>
    <?php
}

function ward_store_options_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Save settings.
    if ( isset( $_POST['ward_options_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ward_options_nonce'] ) ), 'ward_store_options_save' ) ) {
        update_option( 'ward_store_announce', isset( $_POST['ward_announce'] ) ? sanitize_text_field( wp_unslash( $_POST['ward_announce'] ) ) : '' );
        update_option( 'ward_store_cod_note', isset( $_POST['ward_cod_note'] ) ? sanitize_text_field( wp_unslash( $_POST['ward_cod_note'] ) ) : '' );
        update_option( 'ward_store_free_shipping', isset( $_POST['ward_free_shipping'] ) ? absint( $_POST['ward_free_shipping'] ) : 1000 );
        echo '<div class="notice notice-success"><p>' . esc_html__( 'تم حفظ الإعدادات بنجاح.', 'ward-store' ) . '</p></div>';
    }

    $announce       = get_option( 'ward_store_announce', get_theme_mod( 'ward_announce_text', '' ) );
    $cod_note       = get_option( 'ward_store_cod_note', 'الدفع عند الاستلام متاح' );
    $free_shipping  = get_option( 'ward_store_free_shipping', 1000 );
    $demo_installed = (bool) get_option( 'ward_store_demo_installed', false );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'خيارات متجر ورد — أزياء وتجميل', 'ward-store' ); ?></h1>
        <p><?php esc_html_e( 'من هنا تتحكم في أهم إعدادات المتجر وتثبّت المحتوى التجريبي بضغطة واحدة.', 'ward-store' ); ?></p>

        <form method="post" action="">
            <?php wp_nonce_field( 'ward_store_options_save', 'ward_options_nonce' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="ward_announce"><?php esc_html_e( 'نص شريط الإعلانات', 'ward-store' ); ?></label></th>
                    <td><input type="text" id="ward_announce" name="ward_announce" class="regular-text" value="<?php echo esc_attr( $announce ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ward_cod_note"><?php esc_html_e( 'ملاحظة الدفع عند الاستلام', 'ward-store' ); ?></label></th>
                    <td><input type="text" id="ward_cod_note" name="ward_cod_note" class="regular-text" value="<?php echo esc_attr( $cod_note ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="ward_free_shipping"><?php esc_html_e( 'حد الشحن المجاني (جنيه)', 'ward-store' ); ?></label></th>
                    <td><input type="number" id="ward_free_shipping" name="ward_free_shipping" value="<?php echo esc_attr( (string) $free_shipping ); ?>" min="0" step="50" /></td>
                </tr>
            </table>
            <?php submit_button( esc_html__( 'حفظ الإعدادات', 'ward-store' ) ); ?>
        </form>

        <hr />

        <h2><?php esc_html_e( 'المحتوى التجريبي', 'ward-store' ); ?></h2>
        <?php if ( $demo_installed ) : ?>
            <p><strong><?php esc_html_e( 'المحتوى التجريبي مثبّت بالفعل.', 'ward-store' ); ?></strong></p>
        <?php else : ?>
            <p><?php esc_html_e( 'اضغط الزر أدناه لإنشاء الصفحات الأساسية (الرئيسية، المتجر، السلة، إتمام الشراء، اتصل بنا) وتعيين صفحة المتجر وصفحة الرئيسية. يعمل مرة واحدة فقط.', 'ward-store' ); ?></p>
            <form method="post" action="">
                <?php wp_nonce_field( 'ward_store_demo_install', 'ward_demo_nonce' ); ?>
                <input type="hidden" name="ward_install_demo" value="1" />
                <?php submit_button( esc_html__( 'تثبيت المحتوى التجريبي', 'ward-store' ), 'primary' ); ?>
            </form>
        <?php endif; ?>

        <h3><?php esc_html_e( 'طريقة الاستيراد اليدوي (ملف XML)', 'ward-store' ); ?></h3>
        <ol>
            <li><?php esc_html_e( 'من لوحة التحكم: أدوات ← استيراد ← WordPress.', 'ward-store' ); ?></li>
            <li><?php esc_html_e( 'اختر ملف demo-content.xml المرفق مع القالب.', 'ward-store' ); ?></li>
            <li><?php esc_html_e( 'فعّل خيار استيراد المرفقات إن وُجد، ثم اضغط استيراد.', 'ward-store' ); ?></li>
            <li><?php esc_html_e( 'بعد الاستيراد، من إعدادات ← قراءة: عيّن الصفحة الرئيسية وصفحات المتجر.', 'ward-store' ); ?></li>
        </ol>
        <p><?php esc_html_e( 'ملاحظة: المحتوى التجريبي للعرض فقط، وأسعاره بالجنيه المصري.', 'ward-store' ); ?></p>

        <?php ward_store_contact_block_html(); ?>
    </div>
    <?php
}

// Handle the one-click demo install (runs once, guarded by option).
function ward_store_handle_demo_install() {
    if ( ! isset( $_POST['ward_install_demo'] ) || '1' !== $_POST['ward_install_demo'] ) {
        return;
    }
    if ( ! isset( $_POST['ward_demo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ward_demo_nonce'] ) ), 'ward_store_demo_install' ) ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( get_option( 'ward_store_demo_installed', false ) ) {
        return;
    }

    $pages = array(
        'home' => array(
            'title'   => 'الرئيسية',
            'content' => 'مرحباً بك في متجر ورد — أزياء نسائية وعطور وعناية بالبشرة. تفضلي بتصفح أحدث التشكيلات.',
        ),
        'shop' => array(
            'title'   => 'المتجر',
            'content' => '[woocommerce_shop]',
        ),
        'cart' => array(
            'title'   => 'سلة التسوق',
            'content' => '[woocommerce_cart]',
        ),
        'checkout' => array(
            'title'   => 'إتمام الشراء',
            'content' => '[woocommerce_checkout]',
        ),
        'contact' => array(
            'title'   => 'اتصل بنا',
            'content' => 'يسعدنا تواصلك معنا في أي وقت. راسلنا عبر واتساب أو البريد، وسنرد عليك بأسرع وقت. الدفع عند الاستلام متاح.',
        ),
    );

    $ids = array();
    foreach ( $pages as $key => $page ) {
        $existing = get_page_by_title( $page['title'] );
        if ( $existing ) {
            $ids[ $key ] = $existing->ID;
            continue;
        }
        $ids[ $key ] = wp_insert_post( array(
            'post_title'   => $page['title'],
            'post_content' => $page['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ) );
    }

    if ( ! empty( $ids['home'] ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $ids['home'] );
    }
    if ( ! empty( $ids['shop'] ) && class_exists( 'WooCommerce' ) ) {
        update_option( 'woocommerce_shop_page_id', $ids['shop'] );
    }
    if ( ! empty( $ids['cart'] ) && class_exists( 'WooCommerce' ) ) {
        update_option( 'woocommerce_cart_page_id', $ids['cart'] );
    }
    if ( ! empty( $ids['checkout'] ) && class_exists( 'WooCommerce' ) ) {
        update_option( 'woocommerce_checkout_page_id', $ids['checkout'] );
    }

    update_option( 'ward_store_demo_installed', true );

    add_action( 'admin_notices', function () {
        echo '<div class="notice notice-success is-dismissible"><p>'
            . esc_html__( 'تم تثبيت المحتوى التجريبي: الصفحات الأساسية جاهزة.', 'ward-store' )
            . '</p></div>';
    } );
}
add_action( 'admin_init', 'ward_store_handle_demo_install' );

/* ============================================================
   8. ADMIN DASHBOARD WIDGET
   ============================================================ */

function ward_store_dashboard_widget() {
    wp_add_dashboard_widget(
        'ward_store_dashboard',
        esc_html__( 'متجر ورد — نظرة سريعة', 'ward-store' ),
        'ward_store_dashboard_widget_html'
    );
}
add_action( 'wp_dashboard_setup', 'ward_store_dashboard_widget' );

function ward_store_dashboard_widget_html() {
    $product_count = 0;
    $order_count   = 0;
    if ( class_exists( 'WooCommerce' ) ) {
        $products      = wc_get_products( array( 'limit' => -1, 'return' => 'ids' ) );
        $product_count = is_array( $products ) ? count( $products ) : 0;
        $orders        = wc_get_orders( array( 'limit' => -1, 'return' => 'ids' ) );
        $order_count   = is_array( $orders ) ? count( $orders ) : 0;
    }
    ?>
    <p><?php esc_html_e( 'أهلاً بك في لوحة متجر ورد — أزياء وتجميل.', 'ward-store' ); ?></p>
    <ul>
        <li><strong><?php esc_html_e( 'المنتجات:', 'ward-store' ); ?></strong> <?php echo esc_html( (string) $product_count ); ?> —
            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><?php esc_html_e( 'عرض المنتجات', 'ward-store' ); ?></a></li>
        <li><strong><?php esc_html_e( 'الطلبات:', 'ward-store' ); ?></strong> <?php echo esc_html( (string) $order_count ); ?> —
            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>"><?php esc_html_e( 'عرض الطلبات', 'ward-store' ); ?></a></li>
        <li><a href="<?php echo esc_url( admin_url( 'themes.php?page=ward-store-options' ) ); ?>"><?php esc_html_e( 'خيارات متجر ورد', 'ward-store' ); ?></a> |
            <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'المخصّص', 'ward-store' ); ?></a> |
            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=collection' ) ); ?>"><?php esc_html_e( 'التشكيلات', 'ward-store' ); ?></a></li>
    </ul>
    <?php ward_store_contact_block_html(); ?>
    <?php
}

/* ============================================================
   9. LIVE PRODUCT SEARCH (AJAX)
   ============================================================ */

function ward_store_live_search() {
    check_ajax_referer( 'ward_store_search', 'nonce' );
    $term = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
    if ( mb_strlen( $term ) < 2 ) {
        wp_send_json_success( array() );
    }
    $query = new WP_Query( array(
        'post_type'      => class_exists( 'WooCommerce' ) ? array( 'product', 'post' ) : 'post',
        's'              => $term,
        'posts_per_page' => 6,
        'post_status'    => 'publish',
    ) );
    $results = array();
    while ( $query->have_posts() ) {
        $query->the_post();
        $results[] = array(
            'title' => get_the_title(),
            'url'   => get_permalink(),
        );
    }
    wp_reset_postdata();
    wp_send_json_success( $results );
}
add_action( 'wp_ajax_ward_store_search', 'ward_store_live_search' );
add_action( 'wp_ajax_nopriv_ward_store_search', 'ward_store_live_search' );

/* ============================================================
   10. MISC — excerpts, archive titles, body classes
   ============================================================ */

add_filter( 'excerpt_length', function () {
    return 28;
} );
add_filter( 'excerpt_more', function () {
    return '…';
} );

add_filter( 'body_class', function ( $classes ) {
    if ( class_exists( 'WooCommerce' ) && is_woocommerce() ) {
        $classes[] = 'ward-woocommerce';
    }
    return $classes;
} );
