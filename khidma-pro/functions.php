<?php
/**
 * Khidma Pro — functions.php
 * Theme setup, assets, Customizer, Theme Options page, demo installer,
 * custom post types, meta boxes, quote-request system, dashboard widget.
 *
 * @package Khidma_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KHIDMA_PRO_VERSION', '1.0' );
define( 'KHIDMA_PRO_DIR', get_template_directory() );
define( 'KHIDMA_PRO_URI', get_template_directory_uri() );

/* ============================================================
   1. Theme setup
   ============================================================ */
function khidma_pro_setup() {
	load_theme_textdomain( 'khidma-pro', KHIDMA_PRO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'custom-background', array(
		'default-color' => 'f3f4f6',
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
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	add_image_size( 'khidma-card', 640, 420, true );
	add_image_size( 'khidma-team', 300, 300, true );

	register_nav_menus( array(
		'primary' => __( 'القائمة الرئيسية', 'khidma-pro' ),
		'footer'  => __( 'قائمة التذييل', 'khidma-pro' ),
	) );
}
add_action( 'after_setup_theme', 'khidma_pro_setup' );

/* ============================================================
   2. Widget areas: sidebar + 3 footer areas
   ============================================================ */
function khidma_pro_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'الشريط الجانبي', 'khidma-pro' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'يظهر بجانب المقالات والصفحات.', 'khidma-pro' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			/* translators: %d: footer column number. */
			'name'          => sprintf( __( 'تذييل %d', 'khidma-pro' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => sprintf( __( 'عمود التذييل رقم %d.', 'khidma-pro' ), $i ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'khidma_pro_widgets_init' );

/* ============================================================
   3. Enqueue styles + scripts + Google Fonts
   ============================================================ */
function khidma_pro_scripts() {
	wp_enqueue_style(
		'khidma-pro-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'khidma-pro-style', get_stylesheet_uri(), array( 'khidma-pro-fonts' ), KHIDMA_PRO_VERSION );
	if ( is_rtl() ) {
		wp_enqueue_style( 'khidma-pro-rtl', KHIDMA_PRO_URI . '/rtl.css', array( 'khidma-pro-style' ), KHIDMA_PRO_VERSION );
	}
	wp_enqueue_script( 'khidma-pro-main', KHIDMA_PRO_URI . '/assets/js/main.js', array(), KHIDMA_PRO_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'khidma_pro_scripts' );

/* Primary colour chosen in the Customizer, printed as CSS variables. */
function khidma_pro_customizer_css() {
	$primary = get_theme_mod( 'khidma_primary_color', '#1D4ED8' );
	$accent  = get_theme_mod( 'khidma_accent_color', '#059669' );
	$primary = sanitize_hex_color( $primary ) ? $primary : '#1D4ED8';
	$accent  = sanitize_hex_color( $accent ) ? $accent : '#059669';
	echo '<style id="khidma-pro-customizer-css">:root{--khidma-primary:' . esc_attr( $primary ) . ';--khidma-accent:' . esc_attr( $accent ) . ';}</style>' . "\n";
}
add_action( 'wp_head', 'khidma_pro_customizer_css' );

/* ============================================================
   4. Customizer — colours, hero, footer, social, section toggles
   ============================================================ */
function khidma_pro_customize_register( $wp_customize ) {

	$wp_customize->add_section( 'khidma_colors', array(
		'title'    => __( 'ألوان القالب', 'khidma-pro' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'khidma_primary_color', array(
		'default'           => '#1D4ED8',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'khidma_primary_color', array(
		'label'    => __( 'اللون الرئيسي', 'khidma-pro' ),
		'section'  => 'khidma_colors',
		'settings' => 'khidma_primary_color',
	) ) );
	$wp_customize->add_setting( 'khidma_accent_color', array(
		'default'           => '#059669',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'khidma_accent_color', array(
		'label'    => __( 'لون التمييز (الأخضر)', 'khidma-pro' ),
		'section'  => 'khidma_colors',
		'settings' => 'khidma_accent_color',
	) ) );

	/* Hero. */
	$wp_customize->add_section( 'khidma_hero', array(
		'title'    => __( 'القسم الرئيسي (Hero)', 'khidma-pro' ),
		'priority' => 40,
	) );
	$wp_customize->add_setting( 'khidma_hero_title', array(
		'default'           => 'نبني حضورك الرقمي.. ونحوّل الزوار إلى عملاء',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'khidma_hero_title', array(
		'label'   => __( 'عنوان الواجهة', 'khidma-pro' ),
		'section' => 'khidma_hero',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'khidma_hero_text', array(
		'default'           => 'شركة خدمات رقمية تقدّم تصميم المواقع، التسويق، وإدارة المحتوى بجودة احترافية وأسعار واضحة.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'khidma_hero_text', array(
		'label'   => __( 'نص الواجهة', 'khidma-pro' ),
		'section' => 'khidma_hero',
		'type'    => 'textarea',
	) );
	$wp_customize->add_setting( 'khidma_hero_button_text', array(
		'default'           => 'اطلب عرض سعر',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'khidma_hero_button_text', array(
		'label'   => __( 'نص الزر الرئيسي', 'khidma-pro' ),
		'section' => 'khidma_hero',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'khidma_hero_button_url', array(
		'default'           => '#quote',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'khidma_hero_button_url', array(
		'label'   => __( 'رابط الزر الرئيسي', 'khidma-pro' ),
		'section' => 'khidma_hero',
		'type'    => 'url',
	) );
	$wp_customize->add_setting( 'khidma_hero_secondary_text', array(
		'default'           => 'تصفّح خدماتنا',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'khidma_hero_secondary_text', array(
		'label'   => __( 'نص الزر الثانوي', 'khidma-pro' ),
		'section' => 'khidma_hero',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'khidma_hero_secondary_url', array(
		'default'           => '#services',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'khidma_hero_secondary_url', array(
		'label'   => __( 'رابط الزر الثانوي', 'khidma-pro' ),
		'section' => 'khidma_hero',
		'type'    => 'url',
	) );

	/* Footer + social. */
	$wp_customize->add_section( 'khidma_footer', array(
		'title'    => __( 'التذييل والتواصل', 'khidma-pro' ),
		'priority' => 50,
	) );
	$wp_customize->add_setting( 'khidma_footer_text', array(
		'default'           => 'شركة الأفق للخدمات الرقمية — خدمات رقمية واستشارات بجودة احترافية وأسعار واضحة.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'khidma_footer_text', array(
		'label'   => __( 'نص التذييل', 'khidma-pro' ),
		'section' => 'khidma_footer',
		'type'    => 'textarea',
	) );
	$socials = array(
		'khidma_whatsapp'  => array( 'واتساب', 'https://wa.me/201002204213' ),
		'khidma_linkedin'  => array( 'لينكدإن', 'https://linkedin.com/in/hishamrmadan' ),
		'khidma_email'     => array( 'البريد الإلكتروني', 'hisham0rmadan@gmail.com' ),
		'khidma_youtube_1' => array( 'يوتيوب — ليش كذا؟', 'https://www.youtube.com/@leshkedha' ),
		'khidma_youtube_2' => array( 'يوتيوب — القصة الكاملة', 'https://www.youtube.com/@AlQissaAlKamilaTV' ),
	);
	foreach ( $socials as $id => $data ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $data[1],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $data[0],
			'section' => 'khidma_footer',
			'type'    => 'text',
		) );
	}

	/* Show / hide front-page sections. */
	$wp_customize->add_section( 'khidma_sections', array(
		'title'    => __( 'أقسام الصفحة الرئيسية', 'khidma-pro' ),
		'priority' => 60,
	) );
	$sections = array(
		'khidma_show_services'      => 'إظهار قسم الخدمات',
		'khidma_show_pricing'       => 'إظهار قسم باقات الأسعار',
		'khidma_show_team'          => 'إظهار قسم فريق العمل',
		'khidma_show_process'       => 'إظهار قسم خطوات العمل',
		'khidma_show_testimonials'  => 'إظهار قسم آراء العملاء',
		'khidma_show_faq'           => 'إظهار قسم الأسئلة الشائعة',
		'khidma_show_blog'          => 'إظهار قسم أحدث المقالات',
	);
	foreach ( $sections as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => true,
			'sanitize_callback' => 'khidma_pro_sanitize_checkbox',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'khidma_sections',
			'type'    => 'checkbox',
		) );
	}
}
add_action( 'customize_register', 'khidma_pro_customize_register' );

function khidma_pro_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/* ============================================================
   5. Custom post types + taxonomy
   ============================================================ */
function khidma_pro_register_post_types() {

	/* Services — خدمات. */
	register_post_type( 'service', array(
		'labels' => array(
			'name'               => __( 'الخدمات', 'khidma-pro' ),
			'singular_name'      => __( 'خدمة', 'khidma-pro' ),
			'add_new_item'       => __( 'أضف خدمة جديدة', 'khidma-pro' ),
			'edit_item'          => __( 'تحرير الخدمة', 'khidma-pro' ),
			'new_item'           => __( 'خدمة جديدة', 'khidma-pro' ),
			'view_item'          => __( 'عرض الخدمة', 'khidma-pro' ),
			'search_items'       => __( 'بحث في الخدمات', 'khidma-pro' ),
			'not_found'          => __( 'لا توجد خدمات بعد.', 'khidma-pro' ),
			'not_found_in_trash' => __( 'لا توجد خدمات في سلة المهملات.', 'khidma-pro' ),
		),
		'public'             => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => 'services' ),
		'show_in_rest'       => true,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_icon'          => 'dashicons-admin-tools',
		'menu_position'      => 20,
	) );

	register_taxonomy( 'service_category', 'service', array(
		'labels' => array(
			'name'          => __( 'تصنيف الخدمة', 'khidma-pro' ),
			'singular_name' => __( 'تصنيف الخدمة', 'khidma-pro' ),
			'search_items'  => __( 'بحث في التصنيفات', 'khidma-pro' ),
			'all_items'     => __( 'كل التصنيفات', 'khidma-pro' ),
			'edit_item'     => __( 'تحرير التصنيف', 'khidma-pro' ),
			'add_new_item'  => __( 'أضف تصنيفاً جديداً', 'khidma-pro' ),
		),
		'public'       => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'service-category' ),
	) );

	/* Pricing plans — باقات الأسعار. */
	register_post_type( 'pricing_plan', array(
		'labels' => array(
			'name'               => __( 'باقات الأسعار', 'khidma-pro' ),
			'singular_name'      => __( 'باقة سعر', 'khidma-pro' ),
			'add_new_item'       => __( 'أضف باقة جديدة', 'khidma-pro' ),
			'edit_item'          => __( 'تحرير الباقة', 'khidma-pro' ),
			'new_item'           => __( 'باقة جديدة', 'khidma-pro' ),
			'view_item'          => __( 'عرض الباقة', 'khidma-pro' ),
			'search_items'       => __( 'بحث في الباقات', 'khidma-pro' ),
			'not_found'          => __( 'لا توجد باقات بعد.', 'khidma-pro' ),
			'not_found_in_trash' => __( 'لا توجد باقات في سلة المهملات.', 'khidma-pro' ),
		),
		'public'        => true,
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'pricing' ),
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'editor', 'excerpt' ),
		'menu_icon'     => 'dashicons-tag',
		'menu_position' => 21,
	) );

	/* Team — فريق العمل. */
	register_post_type( 'team_member', array(
		'labels' => array(
			'name'               => __( 'فريق العمل', 'khidma-pro' ),
			'singular_name'      => __( 'عضو فريق', 'khidma-pro' ),
			'add_new_item'       => __( 'أضف عضواً جديداً', 'khidma-pro' ),
			'edit_item'          => __( 'تحرير العضو', 'khidma-pro' ),
			'new_item'           => __( 'عضو جديد', 'khidma-pro' ),
			'view_item'          => __( 'عرض العضو', 'khidma-pro' ),
			'search_items'       => __( 'بحث في الفريق', 'khidma-pro' ),
			'not_found'          => __( 'لا يوجد أعضاء بعد.', 'khidma-pro' ),
			'not_found_in_trash' => __( 'لا يوجد أعضاء في سلة المهملات.', 'khidma-pro' ),
		),
		'public'        => true,
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'team' ),
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 22,
	) );

	/* Quote requests — طلبات عرض السعر (private, admin only). */
	register_post_type( 'quote_request', array(
		'labels' => array(
			'name'               => __( 'طلبات عرض السعر', 'khidma-pro' ),
			'singular_name'      => __( 'طلب عرض سعر', 'khidma-pro' ),
			'add_new_item'       => __( 'أضف طلباً', 'khidma-pro' ),
			'edit_item'          => __( 'تحرير الطلب', 'khidma-pro' ),
			'view_item'          => __( 'عرض الطلب', 'khidma-pro' ),
			'search_items'       => __( 'بحث في الطلبات', 'khidma-pro' ),
			'not_found'          => __( 'لا توجد طلبات بعد.', 'khidma-pro' ),
			'not_found_in_trash' => __( 'لا توجد طلبات في سلة المهملات.', 'khidma-pro' ),
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'supports'            => array( 'title', 'editor' ),
		'menu_icon'           => 'dashicons-email-alt',
		'menu_position'       => 23,
		'capability_type'     => 'post',
	) );
}
add_action( 'init', 'khidma_pro_register_post_types' );

/* Flush rewrite rules on theme activation so CPT archives work. */
function khidma_pro_after_switch_theme() {
	khidma_pro_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'khidma_pro_after_switch_theme' );

/* ============================================================
   6. Meta boxes
   ============================================================ */
function khidma_pro_add_meta_boxes() {
	add_meta_box( 'khidma_service_meta', __( 'تفاصيل الخدمة', 'khidma-pro' ), 'khidma_pro_service_meta_cb', 'service', 'normal', 'default' );
	add_meta_box( 'khidma_pricing_meta', __( 'تفاصيل الباقة', 'khidma-pro' ), 'khidma_pro_pricing_meta_cb', 'pricing_plan', 'normal', 'default' );
	add_meta_box( 'khidma_team_meta', __( 'بيانات العضو', 'khidma-pro' ), 'khidma_pro_team_meta_cb', 'team_member', 'normal', 'default' );
	add_meta_box( 'khidma_quote_meta', __( 'بيانات الطلب', 'khidma-pro' ), 'khidma_pro_quote_meta_cb', 'quote_request', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'khidma_pro_add_meta_boxes' );

function khidma_pro_service_meta_cb( $post ) {
	wp_nonce_field( 'khidma_pro_meta', 'khidma_pro_meta_nonce' );
	$icon     = get_post_meta( $post->ID, '_khidma_service_icon', true );
	$short    = get_post_meta( $post->ID, '_khidma_service_short', true );
	$price    = get_post_meta( $post->ID, '_khidma_service_price', true );
	$featured = get_post_meta( $post->ID, '_khidma_service_featured', true );
	$icons    = array( '💻', '📱', '📣', '✍️', '🎨', '📊', '🔍', '🛒', '⚙️', '🎥' );
	?>
	<p>
		<label for="khidma_service_icon"><strong><?php esc_html_e( 'أيقونة الخدمة', 'khidma-pro' ); ?></strong></label><br>
		<select name="khidma_service_icon" id="khidma_service_icon">
			<?php foreach ( $icons as $ic ) : ?>
				<option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $icon, $ic ); ?>><?php echo esc_html( $ic ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="khidma_service_short"><strong><?php esc_html_e( 'وصف مختصر', 'khidma-pro' ); ?></strong></label><br>
		<input type="text" name="khidma_service_short" id="khidma_service_short" value="<?php echo esc_attr( $short ); ?>" class="widefat">
	</p>
	<p>
		<label for="khidma_service_price"><strong><?php esc_html_e( 'السعر يبدأ من (جنيه مصري)', 'khidma-pro' ); ?></strong></label><br>
		<input type="number" min="0" step="1" name="khidma_service_price" id="khidma_service_price" value="<?php echo esc_attr( $price ); ?>">
	</p>
	<p>
		<label><input type="checkbox" name="khidma_service_featured" value="1" <?php checked( $featured, '1' ); ?>> <?php esc_html_e( 'خدمة مميزة (تظهر أولاً)', 'khidma-pro' ); ?></label>
	</p>
	<?php
}

function khidma_pro_pricing_meta_cb( $post ) {
	wp_nonce_field( 'khidma_pro_meta', 'khidma_pro_meta_nonce' );
	$price    = get_post_meta( $post->ID, '_khidma_plan_price', true );
	$period   = get_post_meta( $post->ID, '_khidma_plan_period', true );
	$features = get_post_meta( $post->ID, '_khidma_plan_features', true );
	$popular  = get_post_meta( $post->ID, '_khidma_plan_popular', true );
	$cta_text = get_post_meta( $post->ID, '_khidma_plan_cta_text', true );
	$cta_url  = get_post_meta( $post->ID, '_khidma_plan_cta_url', true );
	?>
	<p>
		<label for="khidma_plan_price"><strong><?php esc_html_e( 'السعر (جنيه مصري)', 'khidma-pro' ); ?></strong></label><br>
		<input type="number" min="0" step="1" name="khidma_plan_price" id="khidma_plan_price" value="<?php echo esc_attr( $price ); ?>">
	</p>
	<p>
		<label for="khidma_plan_period"><strong><?php esc_html_e( 'فترة الدفع', 'khidma-pro' ); ?></strong></label><br>
		<select name="khidma_plan_period" id="khidma_plan_period">
			<option value="monthly" <?php selected( $period, 'monthly' ); ?>><?php esc_html_e( 'شهرياً', 'khidma-pro' ); ?></option>
			<option value="yearly" <?php selected( $period, 'yearly' ); ?>><?php esc_html_e( 'سنوياً', 'khidma-pro' ); ?></option>
			<option value="once" <?php selected( $period, 'once' ); ?>><?php esc_html_e( 'مرة واحدة', 'khidma-pro' ); ?></option>
		</select>
	</p>
	<p>
		<label for="khidma_plan_features"><strong><?php esc_html_e( 'المزايا — سطر لكل ميزة', 'khidma-pro' ); ?></strong></label><br>
		<textarea name="khidma_plan_features" id="khidma_plan_features" rows="6" class="widefat"><?php echo esc_textarea( $features ); ?></textarea>
	</p>
	<p>
		<label><input type="checkbox" name="khidma_plan_popular" value="1" <?php checked( $popular, '1' ); ?>> <?php esc_html_e( 'الباقة الأكثر طلباً', 'khidma-pro' ); ?></label>
	</p>
	<p>
		<label for="khidma_plan_cta_text"><strong><?php esc_html_e( 'نص زر الحث على الإجراء', 'khidma-pro' ); ?></strong></label><br>
		<input type="text" name="khidma_plan_cta_text" id="khidma_plan_cta_text" value="<?php echo esc_attr( $cta_text ? $cta_text : __( 'اختر هذه الباقة', 'khidma-pro' ) ); ?>" class="widefat">
	</p>
	<p>
		<label for="khidma_plan_cta_url"><strong><?php esc_html_e( 'رابط الزر', 'khidma-pro' ); ?></strong></label><br>
		<input type="url" name="khidma_plan_cta_url" id="khidma_plan_cta_url" value="<?php echo esc_url( $cta_url ? $cta_url : '#quote' ); ?>" class="widefat">
	</p>
	<?php
}

function khidma_pro_team_meta_cb( $post ) {
	wp_nonce_field( 'khidma_pro_meta', 'khidma_pro_meta_nonce' );
	$role     = get_post_meta( $post->ID, '_khidma_team_role', true );
	$linkedin = get_post_meta( $post->ID, '_khidma_team_linkedin', true );
	?>
	<p>
		<label for="khidma_team_role"><strong><?php esc_html_e( 'الدور / المنصب', 'khidma-pro' ); ?></strong></label><br>
		<input type="text" name="khidma_team_role" id="khidma_team_role" value="<?php echo esc_attr( $role ); ?>" class="widefat">
	</p>
	<p>
		<label for="khidma_team_linkedin"><strong><?php esc_html_e( 'رابط لينكدإن', 'khidma-pro' ); ?></strong></label><br>
		<input type="url" name="khidma_team_linkedin" id="khidma_team_linkedin" value="<?php echo esc_url( $linkedin ); ?>" class="widefat" dir="ltr">
	</p>
	<?php
}

function khidma_pro_quote_meta_cb( $post ) {
	$name    = get_post_meta( $post->ID, '_khidma_q_name', true );
	$email   = get_post_meta( $post->ID, '_khidma_q_email', true );
	$phone   = get_post_meta( $post->ID, '_khidma_q_phone', true );
	$service = get_post_meta( $post->ID, '_khidma_q_service', true );
	$budget  = get_post_meta( $post->ID, '_khidma_q_budget', true );
	$status  = get_post_meta( $post->ID, '_khidma_q_status', true );
	?>
	<table class="form-table">
		<tr><th><?php esc_html_e( 'الاسم', 'khidma-pro' ); ?></th><td><?php echo esc_html( $name ); ?></td></tr>
		<tr><th><?php esc_html_e( 'البريد الإلكتروني', 'khidma-pro' ); ?></th><td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td></tr>
		<tr><th><?php esc_html_e( 'الهاتف / واتساب', 'khidma-pro' ); ?></th><td><?php echo esc_html( $phone ); ?></td></tr>
		<tr><th><?php esc_html_e( 'الخدمة', 'khidma-pro' ); ?></th><td><?php echo esc_html( $service ); ?></td></tr>
		<tr><th><?php esc_html_e( 'الميزانية', 'khidma-pro' ); ?></th><td><?php echo esc_html( $budget ); ?></td></tr>
		<tr><th><?php esc_html_e( 'الحالة', 'khidma-pro' ); ?></th><td><?php echo esc_html( $status ? $status : __( 'جديد', 'khidma-pro' ) ); ?></td></tr>
	</table>
	<p>
		<label for="khidma_q_status"><strong><?php esc_html_e( 'تغيير الحالة', 'khidma-pro' ); ?></strong></label><br>
		<select name="khidma_q_status" id="khidma_q_status">
			<?php foreach ( array( 'جديد', 'قيد المتابعة', 'تم التواصل', 'مغلق' ) as $st ) : ?>
				<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $status, $st ); ?>><?php echo esc_html( $st ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php wp_nonce_field( 'khidma_pro_meta', 'khidma_pro_meta_nonce' ); ?>
	</p>
	<?php
}

function khidma_pro_save_meta( $post_id ) {
	if ( ! isset( $_POST['khidma_pro_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['khidma_pro_meta_nonce'] ) ), 'khidma_pro_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( 'service' === $post_type ) {
		if ( isset( $_POST['khidma_service_icon'] ) ) {
			update_post_meta( $post_id, '_khidma_service_icon', sanitize_text_field( wp_unslash( $_POST['khidma_service_icon'] ) ) );
		}
		if ( isset( $_POST['khidma_service_short'] ) ) {
			update_post_meta( $post_id, '_khidma_service_short', sanitize_text_field( wp_unslash( $_POST['khidma_service_short'] ) ) );
		}
		if ( isset( $_POST['khidma_service_price'] ) ) {
			update_post_meta( $post_id, '_khidma_service_price', absint( $_POST['khidma_service_price'] ) );
		}
		update_post_meta( $post_id, '_khidma_service_featured', isset( $_POST['khidma_service_featured'] ) ? '1' : '0' );
	}

	if ( 'pricing_plan' === $post_type ) {
		if ( isset( $_POST['khidma_plan_price'] ) ) {
			update_post_meta( $post_id, '_khidma_plan_price', absint( $_POST['khidma_plan_price'] ) );
		}
		if ( isset( $_POST['khidma_plan_period'] ) ) {
			update_post_meta( $post_id, '_khidma_plan_period', sanitize_text_field( wp_unslash( $_POST['khidma_plan_period'] ) ) );
		}
		if ( isset( $_POST['khidma_plan_features'] ) ) {
			update_post_meta( $post_id, '_khidma_plan_features', sanitize_textarea_field( wp_unslash( $_POST['khidma_plan_features'] ) ) );
		}
		update_post_meta( $post_id, '_khidma_plan_popular', isset( $_POST['khidma_plan_popular'] ) ? '1' : '0' );
		if ( isset( $_POST['khidma_plan_cta_text'] ) ) {
			update_post_meta( $post_id, '_khidma_plan_cta_text', sanitize_text_field( wp_unslash( $_POST['khidma_plan_cta_text'] ) ) );
		}
		if ( isset( $_POST['khidma_plan_cta_url'] ) ) {
			update_post_meta( $post_id, '_khidma_plan_cta_url', esc_url_raw( wp_unslash( $_POST['khidma_plan_cta_url'] ) ) );
		}
	}

	if ( 'team_member' === $post_type ) {
		if ( isset( $_POST['khidma_team_role'] ) ) {
			update_post_meta( $post_id, '_khidma_team_role', sanitize_text_field( wp_unslash( $_POST['khidma_team_role'] ) ) );
		}
		if ( isset( $_POST['khidma_team_linkedin'] ) ) {
			update_post_meta( $post_id, '_khidma_team_linkedin', esc_url_raw( wp_unslash( $_POST['khidma_team_linkedin'] ) ) );
		}
	}

	if ( 'quote_request' === $post_type && isset( $_POST['khidma_q_status'] ) ) {
		update_post_meta( $post_id, '_khidma_q_status', sanitize_text_field( wp_unslash( $_POST['khidma_q_status'] ) ) );
	}
}
add_action( 'save_post', 'khidma_pro_save_meta' );

/* ============================================================
   7. Quote requests — admin columns
   ============================================================ */
function khidma_pro_quote_columns( $columns ) {
	return array(
		'cb'      => $columns['cb'],
		'title'   => __( 'الاسم', 'khidma-pro' ),
		'service' => __( 'الخدمة', 'khidma-pro' ),
		'budget'  => __( 'الميزانية', 'khidma-pro' ),
		'status'  => __( 'الحالة', 'khidma-pro' ),
		'date'    => __( 'التاريخ', 'khidma-pro' ),
	);
}
add_filter( 'manage_quote_request_posts_columns', 'khidma_pro_quote_columns' );

function khidma_pro_quote_column_content( $column, $post_id ) {
	if ( 'service' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_khidma_q_service', true ) );
	}
	if ( 'budget' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_khidma_q_budget', true ) );
	}
	if ( 'status' === $column ) {
		$status = get_post_meta( $post_id, '_khidma_q_status', true );
		echo esc_html( $status ? $status : __( 'جديد', 'khidma-pro' ) );
	}
}
add_action( 'manage_quote_request_posts_custom_column', 'khidma_pro_quote_column_content', 10, 2 );

/* ============================================================
   8. Quote form — shortcode + submission handler
   ============================================================ */
function khidma_pro_quote_form_html() {
	$services = get_posts( array(
		'post_type'      => 'service',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	) );
	$sent  = isset( $_GET['quote'] ) && 'sent' === $_GET['quote'];
	$error = isset( $_GET['quote'] ) && 'error' === $_GET['quote'];

	ob_start();
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="khidma-quote-form quote-form" novalidate>
		<?php if ( $sent ) : ?>
			<div class="form-notice success"><?php esc_html_e( 'تم استلام طلبك بنجاح، وسنتواصل معك قريباً.', 'khidma-pro' ); ?></div>
		<?php endif; ?>
		<?php if ( $error ) : ?>
			<div class="form-notice error"><?php esc_html_e( 'حدث خطأ أثناء إرسال الطلب. فضلاً تأكد من تعبئة كل الحقول المطلوبة وحاول مجدداً.', 'khidma-pro' ); ?></div>
		<?php endif; ?>
		<input type="hidden" name="action" value="khidma_submit_quote">
		<?php wp_nonce_field( 'khidma_quote_submit', 'khidma_quote_nonce' ); ?>
		<div class="form-row">
			<div class="form-field">
				<label for="khidma_name">الاسم الكامل <span class="required">*</span></label>
				<input type="text" id="khidma_name" name="khidma_name" required autocomplete="name">
				<span class="field-error"></span>
			</div>
			<div class="form-field">
				<label for="khidma_email">البريد الإلكتروني <span class="required">*</span></label>
				<input type="email" id="khidma_email" name="khidma_email" required autocomplete="email" dir="ltr" style="text-align:right">
				<span class="field-error"></span>
			</div>
		</div>
		<div class="form-row">
			<div class="form-field">
				<label for="khidma_phone">الهاتف / واتساب</label>
				<input type="tel" id="khidma_phone" name="khidma_phone" autocomplete="tel" dir="ltr" style="text-align:right">
				<span class="field-error"></span>
			</div>
			<div class="form-field">
				<label for="khidma_service">الخدمة المطلوبة <span class="required">*</span></label>
				<select id="khidma_service" name="khidma_service" required>
					<option value="">— اختر الخدمة —</option>
					<?php foreach ( $services as $svc ) : ?>
						<option value="<?php echo esc_attr( get_the_title( $svc ) ); ?>"><?php echo esc_html( get_the_title( $svc ) ); ?></option>
					<?php endforeach; ?>
					<option value="خدمة أخرى">خدمة أخرى</option>
				</select>
				<span class="field-error"></span>
			</div>
		</div>
		<div class="form-field">
			<label for="khidma_budget">الميزانية التقريبية</label>
			<select id="khidma_budget" name="khidma_budget">
				<option value="">— اختر الميزانية —</option>
				<option value="أقل من 5,000 جنيه">أقل من 5,000 جنيه</option>
				<option value="5,000 – 15,000 جنيه">5,000 – 15,000 جنيه</option>
				<option value="15,000 – 50,000 جنيه">15,000 – 50,000 جنيه</option>
				<option value="أكثر من 50,000 جنيه">أكثر من 50,000 جنيه</option>
			</select>
		</div>
		<div class="form-field">
			<label for="khidma_message">تفاصيل الطلب <span class="required">*</span></label>
			<textarea id="khidma_message" name="khidma_message" rows="5" required></textarea>
			<span class="field-error"></span>
		</div>
		<button type="submit" class="btn btn-primary btn-block">إرسال طلب عرض السعر</button>
		<p style="font-size:0.88rem;color:#6B7280;margin-top:10px;">بإرسالك هذا النموذج فأنت توافق على أن نتواصل معك بخصوص طلبك.</p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'khidma_quote_form', 'khidma_pro_quote_form_html' );

function khidma_pro_handle_quote_submit() {
	if ( ! isset( $_POST['khidma_quote_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['khidma_quote_nonce'] ) ), 'khidma_quote_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'quote', 'error', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	$name    = isset( $_POST['khidma_name'] ) ? sanitize_text_field( wp_unslash( $_POST['khidma_name'] ) ) : '';
	$email   = isset( $_POST['khidma_email'] ) ? sanitize_email( wp_unslash( $_POST['khidma_email'] ) ) : '';
	$phone   = isset( $_POST['khidma_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['khidma_phone'] ) ) : '';
	$service = isset( $_POST['khidma_service'] ) ? sanitize_text_field( wp_unslash( $_POST['khidma_service'] ) ) : '';
	$budget  = isset( $_POST['khidma_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['khidma_budget'] ) ) : '';
	$message = isset( $_POST['khidma_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['khidma_message'] ) ) : '';

	$referer = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if ( mb_strlen( $name ) < 2 || ! is_email( $email ) || '' === $service || mb_strlen( $message ) < 10 ) {
		wp_safe_redirect( add_query_arg( 'quote', 'error', $referer ) );
		exit;
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'quote_request',
		'post_title'  => $name . ' — ' . $service,
		'post_content' => $message,
		'post_status' => 'private',
	) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_safe_redirect( add_query_arg( 'quote', 'error', $referer ) );
		exit;
	}

	update_post_meta( $post_id, '_khidma_q_name', $name );
	update_post_meta( $post_id, '_khidma_q_email', $email );
	update_post_meta( $post_id, '_khidma_q_phone', $phone );
	update_post_meta( $post_id, '_khidma_q_service', $service );
	update_post_meta( $post_id, '_khidma_q_budget', $budget );
	update_post_meta( $post_id, '_khidma_q_status', 'جديد' );

	/* Notify the site admin by email (best effort; failure must not block the redirect). */
	$admin_email = get_option( 'admin_email' );
	if ( $admin_email ) {
		wp_mail(
			$admin_email,
			/* translators: %s: service name. */
			sprintf( __( 'طلب عرض سعر جديد: %s', 'khidma-pro' ), $service ),
			sprintf( "الاسم: %s\nالبريد: %s\nالهاتف: %s\nالخدمة: %s\nالميزانية: %s\n\n%s", $name, $email, $phone, $service, $budget, $message )
		);
	}

	wp_safe_redirect( add_query_arg( 'quote', 'sent', $referer ) );
	exit;
}
add_action( 'admin_post_khidma_submit_quote', 'khidma_pro_handle_quote_submit' );
add_action( 'admin_post_nopriv_khidma_submit_quote', 'khidma_pro_handle_quote_submit' );

/* ============================================================
   9. Theme Options page (under Appearance) + demo installer
   ============================================================ */
function khidma_pro_contact_block_html() {
	?>
	<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px 20px;margin-top:20px;">
		<h3 style="margin-top:0;">تواصل مع مطوّر القالب — Hisham Ramadan</h3>
		<ul style="line-height:2;">
			<li>واتساب: <a href="https://wa.me/201002204213" target="_blank" rel="noopener">wa.me/201002204213</a></li>
			<li>لينكدإن: <a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">linkedin.com/in/hishamrmadan</a></li>
			<li>البريد: <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
			<li>الموقع: <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">hisham-6wn.pages.dev</a></li>
			<li>يوتيوب — ليش كذا؟: <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">youtube.com/@leshkedha</a></li>
			<li>يوتيوب — القصة الكاملة: <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">youtube.com/@AlQissaAlKamilaTV</a></li>
		</ul>
	</div>
	<?php
}

function khidma_pro_options_page() {
	add_theme_page(
		__( 'خيارات قالب Khidma Pro', 'khidma-pro' ),
		__( 'خيارات Khidma Pro', 'khidma-pro' ),
		'manage_options',
		'khidma-pro-options',
		'khidma_pro_options_page_cb'
	);
}
add_action( 'admin_menu', 'khidma_pro_options_page' );

function khidma_pro_options_page_cb() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'ليس لديك صلاحية الوصول إلى هذه الصفحة.', 'khidma-pro' ) );
	}
	$installed = (bool) get_option( 'khidma_pro_demo_installed', false );
	?>
	<div class="wrap" dir="rtl">
		<h1><?php esc_html_e( 'خيارات قالب Khidma Pro', 'khidma-pro' ); ?></h1>
		<p>قالب خدمات رقمية: خدمات، باقات أسعار، فريق عمل، خطوات عمل، آراء عملاء، ونموذج طلب عرض سعر.</p>

		<h2>الإعدادات السريعة</h2>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>">فتح المخصّص (الألوان، الواجهة، التذييل، إظهار الأقسام)</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=service' ) ); ?>">إدارة الخدمات</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=pricing_plan' ) ); ?>">إدارة باقات الأسعار</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=team_member' ) ); ?>">إدارة فريق العمل</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=quote_request' ) ); ?>">طلبات عرض السعر</a>
		</p>

		<h2>المحتوى التجريبي</h2>
		<?php if ( $installed ) : ?>
			<p><strong>✓ تم تثبيت المحتوى التجريبي بالفعل.</strong> لن يعمل زر التثبيت مرة أخرى إلا بعد حذف هذا الخيار.</p>
		<?php else : ?>
			<p>ينشئ زر التثبيت الصفحات الأساسية (الرئيسية، الخدمات، الأسعار، من نحن، تواصل معنا) + 6 خدمات + 3 باقات أسعار + 4 أعضاء فريق + 4 مقالات + قوائم تنقّل، ويعيّن الصفحة الرئيسية كصفحة ثابتة.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'khidma_install_demo', 'khidma_demo_nonce' ); ?>
				<input type="hidden" name="action" value="khidma_install_demo">
				<?php submit_button( 'تثبيت المحتوى التجريبي بنقرة واحدة', 'primary', 'submit', false ); ?>
			</form>
		<?php endif; ?>

		<h2>استيراد المحتوى التجريبي من ملف XML</h2>
		<ol>
			<li>من لوحة التحكم: <strong>أدوات ← استيراد ← WordPress</strong> (ثبّت أداة الاستيراد إن طُلب منك ذلك).</li>
			<li>اختر ملف <code>demo-content.xml</code> المرفق مع القالب (مجلد القالب الرئيسي).</li>
			<li>فعّل خيار «تنزيل واستيراد ملفات المرفقات» ثم اضغط «إرسال».</li>
			<li>بعد الاستيراد، من <strong>إعدادات ← قراءة</strong> اختر صفحة «الرئيسية» كصفحة رئيسية ثابتة، وصفحة «المدونة» كصفحة المقالات.</li>
			<li>من <strong>المظهر ← القوائم</strong> عيّن قائمة «القائمة الرئيسية» في موقع «القائمة الرئيسية».</li>
		</ol>
		<p>نموذج طلب عرض السعر يعمل عبر الشورت كود: <code>[khidma_quote_form]</code> — ضعه في أي صفحة، أو استخدم قالب «صفحة طلب عرض السعر» (page-quote.php).</p>

		<?php khidma_pro_contact_block_html(); ?>
	</div>
	<?php
}

/* One-click demo installer — runs only once (guarded by an option). */
function khidma_pro_install_demo() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'ليس لديك صلاحية تنفيذ هذا الإجراء.', 'khidma-pro' ) );
	}
	check_admin_referer( 'khidma_install_demo', 'khidma_demo_nonce' );

	if ( get_option( 'khidma_pro_demo_installed', false ) ) {
		wp_safe_redirect( add_query_arg( 'khidma_demo', 'already', admin_url( 'themes.php?page=khidma-pro-options' ) ) );
		exit;
	}

	/* --- Pages --- */
	$pages = array(
		'home' => array(
			'title'   => 'الرئيسية',
			'content' => 'هذه الصفحة الرئيسية لقالب Khidma Pro. تُعرض أقسامها من ملف front-page.php: الواجهة، الخدمات، خطوات العمل، باقات الأسعار، فريق العمل، آراء العملاء، الأسئلة الشائعة، نموذج طلب عرض السعر، وأحدث المقالات.',
		),
		'services' => array(
			'title'   => 'خدماتنا',
			'content' => 'نقدّم حزمة متكاملة من الخدمات الرقمية: تصميم وتطوير المواقع، التسويق الرقمي، إدارة المحتوى، تحسين محركات البحث، الهوية البصرية، وإدارة المتاجر الإلكترونية. تصفّح الخدمات أدناه واطلب عرض سعر لأي خدمة.',
		),
		'pricing' => array(
			'title'   => 'باقات الأسعار',
			'content' => 'باقات واضحة بدون تكاليف خفية. اختر الباقة المناسبة لحجم مشروعك، ويمكنك دائماً طلب عرض سعر مخصّص يناسب احتياجك.',
		),
		'about' => array(
			'title'   => 'من نحن',
			'content' => 'شركة الأفق للخدمات الرقمية: فريق من المصممين والمطورين والمسوّقين نعمل معاً لنبني حضوراً رقمياً قوياً لعملائنا. نؤمن بالشفافية، بالجودة قبل الكمية، وبأن نجاح العميل هو نجاحنا. (محتوى تجريبي)',
		),
		'contact' => array(
			'title'   => 'تواصل معنا',
			'content' => 'يسعدنا سماعك. أرسل طلبك عبر نموذج عرض السعر، أو راسلنا مباشرة عبر واتساب أو البريد الإلكتروني، وسنرد عليك خلال يوم عمل واحد. [khidma_quote_form]',
		),
	);
	$page_ids = array();
	foreach ( $pages as $key => $data ) {
		$existing = get_page_by_title( $data['title'], OBJECT, 'page' );
		if ( $existing ) {
			$page_ids[ $key ] = $existing->ID;
			continue;
		}
		$page_ids[ $key ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_title'   => $data['title'],
			'post_content' => $data['content'],
			'post_status'  => 'publish',
		) );
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $page_ids['home'] );
	}
	if ( ! empty( $page_ids['contact'] ) ) {
		update_post_meta( (int) $page_ids['contact'], '_wp_page_template', 'page-quote.php' );
	}

	/* --- Service categories --- */
	$terms = array();
	foreach ( array( 'تصميم وتطوير', 'تسويق رقمي', 'محتوى وهوية' ) as $term_name ) {
		$term = term_exists( $term_name, 'service_category' );
		if ( ! $term ) {
			$term = wp_insert_term( $term_name, 'service_category' );
		}
		if ( ! is_wp_error( $term ) ) {
			$terms[ $term_name ] = (int) $term['term_id'];
		}
	}

	/* --- Services --- */
	$services = array(
		array( 'تصميم وتطوير المواقع', 'مواقع سريعة ومتجاوبة تعكس هوية علامتك وتحقق أهدافك.', '💻', 4500, 'تصميم وتطوير', 1 ),
		array( 'التسويق الرقمي والإعلانات', 'حملات مدروسة على منصات التواصل ومحركات البحث بعائد واضح.', '📣', 6000, 'تسويق رقمي', 1 ),
		array( 'إدارة المحتوى والسوشيال ميديا', 'محتوى منتظم وخطط نشر تبني جمهوراً يتفاعل مع علامتك.', '✍️', 3500, 'محتوى وهوية', 0 ),
		array( 'تحسين محركات البحث (SEO)', 'ظهور أقوى في نتائج البحث وزيارات مستمرة من عملاء مهتمين.', '🔍', 5000, 'تسويق رقمي', 0 ),
		array( 'الهوية البصرية والتصميم', 'شعار وهوية بصرية متكاملة تميّز علامتك في كل مكان.', '🎨', 4000, 'محتوى وهوية', 0 ),
		array( 'المتاجر الإلكترونية', 'متجر متكامل ببوابات دفع وشحن يسهّل البيع على مدار الساعة.', '🛒', 9000, 'تصميم وتطوير', 1 ),
	);
	foreach ( $services as $svc ) {
		$id = wp_insert_post( array(
			'post_type'    => 'service',
			'post_title'   => $svc[0],
			'post_content' => $svc[1] . ' نبدأ بفهم احتياجك، ثم نقدّم خطة واضحة وجدولاً زمنياً محدداً، ونسلّمك عملاً قابلاً للقياس والتطوير.',
			'post_excerpt' => $svc[1],
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_khidma_service_icon', $svc[2] );
			update_post_meta( $id, '_khidma_service_short', $svc[1] );
			update_post_meta( $id, '_khidma_service_price', $svc[3] );
			update_post_meta( $id, '_khidma_service_featured', $svc[5] ? '1' : '0' );
			if ( isset( $terms[ $svc[4] ] ) ) {
				wp_set_post_terms( $id, array( $terms[ $svc[4] ] ), 'service_category' );
			}
		}
	}

	/* --- Pricing plans --- */
	$plans = array(
		array( 'الانطلاقة', 2500, 'monthly', "موقع تعريفي من 5 صفحات\nتصميم متجاوب مع الجوال\nربط وسائل التواصل\nدعم فني لمدة شهر", 0, 'اختر هذه الباقة' ),
		array( 'النمو', 5500, 'monthly', "كل مزايا باقة الانطلاقة\nإدارة محتوى وسوشيال ميديا\nتحسين محركات بحث أساسي\nتقرير أداء شهري\nدعم فني ذو أولوية", 1, 'اختر هذه الباقة' ),
		array( 'الاحترافية', 12000, 'monthly', "كل مزايا باقة النمو\nمتجر إلكتروني متكامل\nحملات إعلانية مدارة\nمدير حساب مخصص\nتقارير أسبوعية مفصلة", 0, 'تواصل معنا' ),
	);
	foreach ( $plans as $plan ) {
		$id = wp_insert_post( array(
			'post_type'    => 'pricing_plan',
			'post_title'   => $plan[0],
			'post_content' => 'باقة ' . $plan[0] . ' مصممة لتناسب مرحلة نمو مشروعك، مع إمكانية الترقية في أي وقت.',
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_khidma_plan_price', $plan[1] );
			update_post_meta( $id, '_khidma_plan_period', $plan[2] );
			update_post_meta( $id, '_khidma_plan_features', $plan[3] );
			update_post_meta( $id, '_khidma_plan_popular', $plan[4] ? '1' : '0' );
			update_post_meta( $id, '_khidma_plan_cta_text', $plan[5] );
			update_post_meta( $id, '_khidma_plan_cta_url', '#quote' );
		}
	}

	/* --- Team members --- */
	$team = array(
		array( 'أحمد سامي', 'مدير المشاريع', 'https://linkedin.com/in/hishamrmadan' ),
		array( 'سارة محمود', 'مصممة واجهات وتجربة مستخدم', 'https://linkedin.com/in/hishamrmadan' ),
		array( 'محمد علي', 'مطوّر ووردبريس', 'https://linkedin.com/in/hishamrmadan' ),
		array( 'ليلى حسن', 'أخصائية تسويق رقمي', 'https://linkedin.com/in/hishamrmadan' ),
	);
	foreach ( $team as $member ) {
		$id = wp_insert_post( array(
			'post_type'    => 'team_member',
			'post_title'   => $member[0],
			'post_content' => $member[0] . ' — ' . $member[1] . ' ضمن فريق شركة الأفق للخدمات الرقمية. (محتوى تجريبي)',
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_khidma_team_role', $member[1] );
			update_post_meta( $id, '_khidma_team_linkedin', $member[2] );
		}
	}

	/* --- Blog posts --- */
	$posts = array(
		array( 'كيف تختار شركة تطوير مواقع مناسبة لمشروعك؟', 'اختيار شركة تطوير المواقع قرار يؤثر في حضورك الرقمي لسنوات. ابدأ بتحديد هدف الموقع، ثم راجع أعمال الشركة السابقة، واسأل عن جدول التسليم والدعم بعد الإطلاق، وقارن العروض على أساس القيمة لا السعر وحده.' ),
		array( '5 أخطاء شائعة في التسويق الرقمي وكيف تتجنبها', 'كثير من الحملات تفشل لأسباب متكررة: استهداف غير واضح، ورسالة واحدة للجميع، وإهمال قياس النتائج، والتوقف المبكر قبل ظهور الأثر. في هذا المقال نشرح كل خطأ وكيف تتجنبه بخطوات عملية.' ),
		array( 'لماذا يحتاج موقعك إلى تحسين محركات البحث؟', 'تحسين محركات البحث يجلب زيارات مستمرة من أشخاص يبحثون بالفعل عما تقدّمه. نستعرض أساسيات السيو: سرعة الموقع، المحتوى المفيد، الروابط الداخلية، وتجربة الجوال.' ),
		array( 'دليل سريع: من الفكرة إلى إطلاق متجرك الإلكتروني', 'إطلاق متجر إلكتروني ناجح يبدأ باختيار المنتجات والمنصة المناسبة، ثم تجهيز صور وأوصاف واضحة، وربط الدفع والشحن، واختبار تجربة الشراء كاملة قبل الإعلان عن الافتتاح.' ),
	);
	foreach ( $posts as $p ) {
		wp_insert_post( array(
			'post_type'    => 'post',
			'post_title'   => $p[0],
			'post_content' => $p[1],
			'post_status'  => 'publish',
		) );
	}

	/* --- Navigation menus --- */
	$menu_id = wp_create_nav_menu( 'القائمة الرئيسية' );
	if ( ! is_wp_error( $menu_id ) ) {
		$items = array(
			array( 'الرئيسية', $page_ids['home'], 'page' ),
			array( 'خدماتنا', $page_ids['services'], 'page' ),
			array( 'باقات الأسعار', $page_ids['pricing'], 'page' ),
			array( 'من نحن', $page_ids['about'], 'page' ),
			array( 'تواصل معنا', $page_ids['contact'], 'page' ),
		);
		foreach ( $items as $position => $item ) {
			if ( empty( $item[1] ) ) {
				continue;
			}
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => $item[0],
				'menu-item-object-id' => (int) $item[1],
				'menu-item-object'    => $item[2],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $position + 1,
			) );
		}
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = (int) $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'khidma_pro_demo_installed', true );
	wp_safe_redirect( add_query_arg( 'khidma_demo', 'done', admin_url( 'themes.php?page=khidma-pro-options' ) ) );
	exit;
}
add_action( 'admin_post_khidma_install_demo', 'khidma_pro_install_demo' );

/* Admin notice after demo install. */
function khidma_pro_admin_notices() {
	if ( ! isset( $_GET['khidma_demo'] ) ) {
		return;
	}
	if ( 'done' === $_GET['khidma_demo'] ) {
		echo '<div class="notice notice-success is-dismissible"><p>تم تثبيت المحتوى التجريبي بنجاح. تصفّح موقعك لرؤية الصفحات والخدمات والباقات.</p></div>';
	}
	if ( 'already' === $_GET['khidma_demo'] ) {
		echo '<div class="notice notice-warning is-dismissible"><p>المحتوى التجريبي مثبّت بالفعل، ولن يتم تثبيته مرة أخرى.</p></div>';
	}
}
add_action( 'admin_notices', 'khidma_pro_admin_notices' );

/* ============================================================
   10. Dashboard widget — welcome + quick stats
   ============================================================ */
function khidma_pro_dashboard_widget() {
	wp_add_dashboard_widget(
		'khidma_pro_dashboard',
		__( 'Khidma Pro — أهلاً بك', 'khidma-pro' ),
		'khidma_pro_dashboard_widget_cb'
	);
}
add_action( 'wp_dashboard_setup', 'khidma_pro_dashboard_widget' );

function khidma_pro_dashboard_widget_cb() {
	$services = wp_count_posts( 'service' );
	$plans    = wp_count_posts( 'pricing_plan' );
	$quotes   = wp_count_posts( 'quote_request' );
	$service_count = $services ? (int) $services->publish : 0;
	$plan_count    = $plans ? (int) $plans->publish : 0;
	$quote_count   = $quotes ? (int) $quotes->publish + (int) $quotes->private : 0;
	?>
	<p><strong>مرحباً بك في قالب Khidma Pro</strong> — قالب خدمات رقمية جاهز: خدمات، باقات أسعار، فريق عمل، ونموذج طلب عرض سعر.</p>
	<ul>
		<li>الخدمات المنشورة: <strong><?php echo esc_html( $service_count ); ?></strong></li>
		<li>باقات الأسعار المنشورة: <strong><?php echo esc_html( $plan_count ); ?></strong></li>
		<li>طلبات عرض السعر: <strong><?php echo esc_html( $quote_count ); ?></strong></li>
	</ul>
	<p>
		<a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=khidma-pro-options' ) ); ?>">خيارات القالب</a>
		<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=quote_request' ) ); ?>">طلبات عرض السعر</a>
		<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>">المخصّص</a>
	</p>
	<hr>
	<p><strong>تواصل مع مطوّر القالب — Hisham Ramadan</strong></p>
	<ul style="line-height:1.9;">
		<li>واتساب: <a href="https://wa.me/201002204213" target="_blank" rel="noopener">wa.me/201002204213</a></li>
		<li>لينكدإن: <a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">linkedin.com/in/hishamrmadan</a></li>
		<li>البريد: <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
		<li>الموقع: <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">hisham-6wn.pages.dev</a></li>
		<li>يوتيوب — ليش كذا؟: <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">youtube.com/@leshkedha</a></li>
		<li>يوتيوب — القصة الكاملة: <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">youtube.com/@AlQissaAlKamilaTV</a></li>
	</ul>
	<?php
}

/* ============================================================
   11. Helpers
   ============================================================ */

/* Excerpt length for blog cards. */
function khidma_pro_excerpt_length( $length ) {
	return 22;
}
add_filter( 'excerpt_length', 'khidma_pro_excerpt_length' );

/* Show services in search results and archives sensibly. */
function khidma_pro_pre_get_posts( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'post', 'page', 'service' ) );
	}
}
add_action( 'pre_get_posts', 'khidma_pro_pre_get_posts' );
