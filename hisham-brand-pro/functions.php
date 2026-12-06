<?php
/**
 * Hisham Brand Pro — functions and definitions.
 *
 * @package Hisham_Brand_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HBP_VERSION', '1.0' );
define( 'HBP_CONTACT_WHATSAPP', 'https://wa.me/201002204213' );
define( 'HBP_CONTACT_LINKEDIN', 'https://linkedin.com/in/hishamrmadan' );
define( 'HBP_CONTACT_EMAIL', 'hisham0rmadan@gmail.com' );
define( 'HBP_CONTACT_WEBSITE', 'https://hisham-6wn.pages.dev' );

/* ------------------------------------------------------------------ */
/* Theme setup                                                         */
/* ------------------------------------------------------------------ */
function hbp_setup() {
	load_theme_textdomain( 'hisham-brand-pro', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => esc_html__( 'القائمة الرئيسية', 'hisham-brand-pro' ),
		'footer'  => esc_html__( 'قائمة التذييل', 'hisham-brand-pro' ),
	) );

	add_image_size( 'hbp-portfolio', 800, 500, true );
	add_image_size( 'hbp-card', 640, 360, true );
}
add_action( 'after_setup_theme', 'hbp_setup' );

/* ------------------------------------------------------------------ */
/* Widget areas: sidebar + 3 footer areas                              */
/* ------------------------------------------------------------------ */
function hbp_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'الشريط الجانبي', 'hisham-brand-pro' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'يظهر بجانب المقالات والصفحات.', 'hisham-brand-pro' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			/* translators: %d: footer column number. */
			'name'          => sprintf( esc_html__( 'تذييل %d', 'hisham-brand-pro' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => esc_html__( 'عمود في تذييل الموقع.', 'hisham-brand-pro' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'hbp_widgets_init' );

/* ------------------------------------------------------------------ */
/* Scripts & styles                                                    */
/* ------------------------------------------------------------------ */
function hbp_enqueue_assets() {
	wp_enqueue_style( 'hbp-fonts', 'https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'hisham-brand-pro-style', get_stylesheet_uri(), array( 'hbp-fonts' ), HBP_VERSION );
	if ( is_rtl() ) {
		wp_enqueue_style( 'hisham-brand-pro-rtl', get_template_directory_uri() . '/rtl.css', array( 'hisham-brand-pro-style' ), HBP_VERSION );
	}
	wp_enqueue_script( 'hbp-main', get_template_directory_uri() . '/assets/js/main.js', array(), HBP_VERSION, true );
	// Pass the portfolio filter labels to JS (no hard-coded strings in JS).
	wp_localize_script( 'hbp-main', 'hbpData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
	) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hbp_enqueue_assets' );

/* Customizer primary colour -> inline CSS. */
function hbp_customizer_css() {
	$color = get_theme_mod( 'hbp_primary_color', '#0F766E' );
	$color = sanitize_hex_color( $color ) ? $color : '#0F766E';
	$css   = ':root{--teal:' . $color . ';} .btn-primary,.filter-btn.active,.timeline-item .years{background:' . $color . ';} a{color:' . $color . ';}';
	wp_add_inline_style( 'hisham-brand-pro-style', $css );
}
add_action( 'wp_enqueue_scripts', 'hbp_customizer_css' );

/* ------------------------------------------------------------------ */
/* Custom Post Types                                                   */
/* ------------------------------------------------------------------ */
function hbp_register_post_types() {
	register_post_type( 'hisham_portfolio', array(
		'labels' => array(
			'name'          => esc_html__( 'أعمال', 'hisham-brand-pro' ),
			'singular_name' => esc_html__( 'عمل', 'hisham-brand-pro' ),
			'add_new_item'  => esc_html__( 'أضف عملاً جديداً', 'hisham-brand-pro' ),
			'edit_item'     => esc_html__( 'تعديل العمل', 'hisham-brand-pro' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'portfolio' ),
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );
	register_taxonomy( 'hisham_portfolio_type', 'hisham_portfolio', array(
		'labels' => array(
			'name'          => esc_html__( 'نوع العمل', 'hisham-brand-pro' ),
			'singular_name' => esc_html__( 'نوع العمل', 'hisham-brand-pro' ),
		),
		'public'       => true,
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'portfolio-type' ),
		'show_in_rest' => true,
	) );
	register_post_type( 'hisham_testimonial', array(
		'labels' => array(
			'name'          => esc_html__( 'آراء العملاء', 'hisham-brand-pro' ),
			'singular_name' => esc_html__( 'رأي عميل', 'hisham-brand-pro' ),
			'add_new_item'  => esc_html__( 'أضف رأياً جديداً', 'hisham-brand-pro' ),
			'edit_item'     => esc_html__( 'تعديل الرأي', 'hisham-brand-pro' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-format-quote',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest' => true,
	) );
	register_post_type( 'hisham_experience', array(
		'labels' => array(
			'name'          => esc_html__( 'خبرات', 'hisham-brand-pro' ),
			'singular_name' => esc_html__( 'خبرة', 'hisham-brand-pro' ),
			'add_new_item'  => esc_html__( 'أضف خبرة جديدة', 'hisham-brand-pro' ),
			'edit_item'     => esc_html__( 'تعديل الخبرة', 'hisham-brand-pro' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-businessman',
		'supports'     => array( 'title', 'editor' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'hbp_register_post_types' );

/* ------------------------------------------------------------------ */
/* Meta boxes                                                          */
/* ------------------------------------------------------------------ */
function hbp_add_meta_boxes() {
	add_meta_box( 'hbp_portfolio_meta', esc_html__( 'تفاصيل العمل', 'hisham-brand-pro' ), 'hbp_portfolio_meta_cb', 'hisham_portfolio', 'normal', 'default' );
	add_meta_box( 'hbp_testimonial_meta', esc_html__( 'تفاصيل العميل', 'hisham-brand-pro' ), 'hbp_testimonial_meta_cb', 'hisham_testimonial', 'normal', 'default' );
	add_meta_box( 'hbp_experience_meta', esc_html__( 'تفاصيل الخبرة', 'hisham-brand-pro' ), 'hbp_experience_meta_cb', 'hisham_experience', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'hbp_add_meta_boxes' );

function hbp_meta_field( $post_id, $key, $label, $type = 'text', $placeholder = '' ) {
	$value = get_post_meta( $post_id, $key, true );
	echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
	if ( 'textarea' === $type ) {
		echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="3" style="width:100%">' . esc_textarea( $value ) . '</textarea>';
	} else {
		echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $placeholder ) . '" style="width:100%">';
	}
	echo '</p>';
}

function hbp_portfolio_meta_cb( $post ) {
	wp_nonce_field( 'hbp_save_meta', 'hbp_meta_nonce' );
	hbp_meta_field( $post->ID, '_hbp_client', esc_html__( 'اسم العميل', 'hisham-brand-pro' ) );
	hbp_meta_field( $post->ID, '_hbp_project_url', esc_html__( 'رابط المشروع', 'hisham-brand-pro' ), 'url', 'https://example.com' );
	hbp_meta_field( $post->ID, '_hbp_year', esc_html__( 'سنة الإنجاز', 'hisham-brand-pro' ), 'number', '2025' );
}

function hbp_testimonial_meta_cb( $post ) {
	wp_nonce_field( 'hbp_save_meta', 'hbp_meta_nonce' );
	hbp_meta_field( $post->ID, '_hbp_client_role', esc_html__( 'دور العميل / الشركة', 'hisham-brand-pro' ), 'text', esc_html__( 'مدير تسويق — شركة تجريبية', 'hisham-brand-pro' ) );
	$rating = (int) get_post_meta( $post->ID, '_hbp_rating', true );
	if ( $rating < 1 || $rating > 5 ) {
		$rating = 5;
	}
	echo '<p><label for="_hbp_rating"><strong>' . esc_html__( 'التقييم (1–5)', 'hisham-brand-pro' ) . '</strong></label><br>';
	echo '<select id="_hbp_rating" name="_hbp_rating">';
	for ( $i = 1; $i <= 5; $i++ ) {
		echo '<option value="' . $i . '"' . selected( $rating, $i, false ) . '>' . $i . ' / 5</option>';
	}
	echo '</select></p>';
}

function hbp_experience_meta_cb( $post ) {
	wp_nonce_field( 'hbp_save_meta', 'hbp_meta_nonce' );
	hbp_meta_field( $post->ID, '_hbp_company', esc_html__( 'الشركة / الجهة', 'hisham-brand-pro' ) );
	hbp_meta_field( $post->ID, '_hbp_role', esc_html__( 'المسمى الوظيفي', 'hisham-brand-pro' ) );
	hbp_meta_field( $post->ID, '_hbp_start_year', esc_html__( 'سنة البداية', 'hisham-brand-pro' ), 'number', '2020' );
	hbp_meta_field( $post->ID, '_hbp_end_year', esc_html__( 'سنة النهاية (اتركها فارغة إذا كانت مستمرة)', 'hisham-brand-pro' ), 'number', '2025' );
	$current = get_post_meta( $post->ID, '_hbp_current', true );
	echo '<p><label><input type="checkbox" name="_hbp_current" value="1"' . checked( $current, '1', false ) . '> ' . esc_html__( 'عمل حالي (مستمر حتى الآن)', 'hisham-brand-pro' ) . '</label></p>';
}

function hbp_save_meta( $post_id ) {
	if ( ! isset( $_POST['hbp_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hbp_meta_nonce'] ) ), 'hbp_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$text_fields = array( '_hbp_client', '_hbp_client_role', '_hbp_company', '_hbp_role' );
	foreach ( $text_fields as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_hbp_project_url'] ) ) {
		update_post_meta( $post_id, '_hbp_project_url', esc_url_raw( wp_unslash( $_POST['_hbp_project_url'] ) ) );
	}
	foreach ( array( '_hbp_year', '_hbp_start_year', '_hbp_end_year' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, absint( $_POST[ $key ] ) );
		}
	}
	if ( isset( $_POST['_hbp_rating'] ) ) {
		$rating = (int) $_POST['_hbp_rating'];
		update_post_meta( $post_id, '_hbp_rating', max( 1, min( 5, $rating ) ) );
	}
	update_post_meta( $post_id, '_hbp_current', isset( $_POST['_hbp_current'] ) ? '1' : '0' );
}
add_action( 'save_post', 'hbp_save_meta' );

/* ------------------------------------------------------------------ */
/* Customizer                                                          */
/* ------------------------------------------------------------------ */
function hbp_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'hbp_hero', array(
		'title'    => esc_html__( 'قسم البطل (Hero)', 'hisham-brand-pro' ),
		'priority' => 30,
	) );
	$wp_customize->add_section( 'hbp_about', array(
		'title'    => esc_html__( 'قسم عنّي', 'hisham-brand-pro' ),
		'priority' => 31,
	) );
	$wp_customize->add_section( 'hbp_social', array(
		'title'    => esc_html__( 'روابط التواصل', 'hisham-brand-pro' ),
		'priority' => 32,
	) );
	$wp_customize->add_section( 'hbp_sections', array(
		'title'    => esc_html__( 'إظهار / إخفاء الأقسام', 'hisham-brand-pro' ),
		'priority' => 33,
	) );

	// Primary colour.
	$wp_customize->add_setting( 'hbp_primary_color', array(
		'default'           => '#0F766E',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'hbp_primary_color', array(
		'label'    => esc_html__( 'اللون الرئيسي', 'hisham-brand-pro' ),
		'section'  => 'colors',
		'settings' => 'hbp_primary_color',
	) ) );

	// Logo upload (in addition to core custom-logo).
	$wp_customize->add_setting( 'hbp_logo', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hbp_logo', array(
		'label'    => esc_html__( 'رفع الشعار', 'hisham-brand-pro' ),
		'section'  => 'title_tagline',
		'settings' => 'hbp_logo',
	) ) );

	$text_settings = array(
		'hbp_hero_title'    => array( 'section' => 'hbp_hero', 'label' => esc_html__( 'عنوان البطل', 'hisham-brand-pro' ), 'default' => esc_html__( 'أبني حضوراً رقمياً يليق بخبرتك', 'hisham-brand-pro' ) ),
		'hbp_hero_subtitle' => array( 'section' => 'hbp_hero', 'label' => esc_html__( 'العنوان الفرعي للبطل', 'hisham-brand-pro' ), 'default' => esc_html__( 'محتوى رقمي وتسويق ومواقع إلكترونية — بخبرة تتجاوز خمسة عشر عاماً في صناعة المحتوى وبناء العلامات الشخصية.', 'hisham-brand-pro' ) ),
		'hbp_hero_btn1'     => array( 'section' => 'hbp_hero', 'label' => esc_html__( 'نص الزر الأول', 'hisham-brand-pro' ), 'default' => esc_html__( 'شاهد أعمالي', 'hisham-brand-pro' ) ),
		'hbp_hero_btn1_url' => array( 'section' => 'hbp_hero', 'label' => esc_html__( 'رابط الزر الأول', 'hisham-brand-pro' ), 'default' => '#portfolio' ),
		'hbp_hero_btn2'     => array( 'section' => 'hbp_hero', 'label' => esc_html__( 'نص الزر الثاني', 'hisham-brand-pro' ), 'default' => esc_html__( 'تواصل معي', 'hisham-brand-pro' ) ),
		'hbp_hero_btn2_url' => array( 'section' => 'hbp_hero', 'label' => esc_html__( 'رابط الزر الثاني', 'hisham-brand-pro' ), 'default' => '#contact' ),
		'hbp_about_text'    => array( 'section' => 'hbp_about', 'label' => esc_html__( 'نص قسم عنّي', 'hisham-brand-pro' ), 'default' => esc_html__( 'أعمل في المحتوى الرقمي والتسويق وبناء المواقع منذ سنوات طويلة، وأساعد الأفراد والشركات على الظهور بشكل احترافي والوصول إلى جمهورهم بثقة.', 'hisham-brand-pro' ) ),
		'hbp_footer_text'   => array( 'section' => 'title_tagline', 'label' => esc_html__( 'نص التذييل', 'hisham-brand-pro' ), 'default' => esc_html__( 'محتوى رقمي وتسويق ومواقع إلكترونية — حضور رقمي يليق بخبرتك.', 'hisham-brand-pro' ) ),
	);
	foreach ( $text_settings as $id => $args ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'    => $args['label'],
			'section'  => $args['section'],
			'settings' => $id,
			'type'     => 'text',
		) );
	}

	// Social links.
	$social = array(
		'hbp_whatsapp'  => array( 'label' => 'WhatsApp', 'default' => HBP_CONTACT_WHATSAPP ),
		'hbp_linkedin'  => array( 'label' => 'LinkedIn', 'default' => HBP_CONTACT_LINKEDIN ),
		'hbp_youtube'   => array( 'label' => 'YouTube', 'default' => 'https://www.youtube.com/@leshkedha' ),
		'hbp_youtube2'  => array( 'label' => 'YouTube — القناة الثانية', 'default' => 'https://www.youtube.com/@AlQissaAlKamilaTV' ),
		'hbp_email'     => array( 'label' => esc_html__( 'البريد الإلكتروني', 'hisham-brand-pro' ), 'default' => HBP_CONTACT_EMAIL ),
	);
	foreach ( $social as $id => $args ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => ( 'hbp_email' === $id ) ? 'sanitize_email' : 'esc_url_raw',
		) );
		$wp_customize->add_control( $id, array(
			'label'    => $args['label'],
			'section'  => 'hbp_social',
			'settings' => $id,
			'type'     => 'text',
		) );
	}

	// Show / hide sections.
	$toggles = array(
		'hbp_show_portfolio'    => esc_html__( 'إظهار قسم الأعمال', 'hisham-brand-pro' ),
		'hbp_show_experience'   => esc_html__( 'إظهار قسم الخبرات', 'hisham-brand-pro' ),
		'hbp_show_testimonials' => esc_html__( 'إظهار قسم آراء العملاء', 'hisham-brand-pro' ),
		'hbp_show_blog'         => esc_html__( 'إظهار قسم المدونة', 'hisham-brand-pro' ),
	);
	foreach ( $toggles as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => true,
			'sanitize_callback' => 'hbp_sanitize_checkbox',
		) );
		$wp_customize->add_control( $id, array(
			'label'    => $label,
			'section'  => 'hbp_sections',
			'settings' => $id,
			'type'     => 'checkbox',
		) );
	}
}
add_action( 'customize_register', 'hbp_customize_register' );

function hbp_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === $checked ) ? true : false;
}

/* ------------------------------------------------------------------ */
/* Theme Options page (Appearance > خيارات القالب)                      */
/* ------------------------------------------------------------------ */
function hbp_options_page() {
	add_theme_page(
		esc_html__( 'خيارات القالب', 'hisham-brand-pro' ),
		esc_html__( 'خيارات القالب', 'hisham-brand-pro' ),
		'manage_options',
		'hbp-options',
		'hbp_options_page_cb'
	);
}
add_action( 'admin_menu', 'hbp_options_page' );

function hbp_options_page_cb() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$installed = get_option( 'hbp_demo_installed', false );
	?>
	<div class="wrap" dir="rtl">
		<h1><?php esc_html_e( 'خيارات قالب Hisham Brand Pro', 'hisham-brand-pro' ); ?></h1>
		<p><?php esc_html_e( 'من هنا تدير الإعدادات الأساسية للقالب وتستورد المحتوى التجريبي بنقرة واحدة.', 'hisham-brand-pro' ); ?></p>

		<h2><?php esc_html_e( 'استيراد المحتوى التجريبي', 'hisham-brand-pro' ); ?></h2>
		<?php if ( $installed ) : ?>
			<p><strong><?php esc_html_e( 'تم تثبيت المحتوى التجريبي بالفعل.', 'hisham-brand-pro' ); ?></strong> <?php esc_html_e( 'لن يعمل الزر مرة أخرى حمايةً من التكرار — لحذف المحتوى التجريبي احذف الصفحات والمقالات يدوياً من لوحة التحكم.', 'hisham-brand-pro' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'ينشئ الزر صفحات: الرئيسية، عنّي، الأعمال، المدونة، تواصل — مع 6 أعمال و4 آراء عملاء و3 خبرات و4 مقالات وقوائم تنقّل جاهزة. يعمل مرة واحدة فقط.', 'hisham-brand-pro' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'hbp_install_demo', 'hbp_demo_nonce' ); ?>
				<input type="hidden" name="action" value="hbp_install_demo">
				<?php submit_button( esc_html__( 'تثبيت المحتوى التجريبي الآن', 'hisham-brand-pro' ), 'primary' ); ?>
			</form>
		<?php endif; ?>

		<h2><?php esc_html_e( 'الاستيراد من ملف XML', 'hisham-brand-pro' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'من لوحة التحكم: أدوات ← استيراد ← WordPress — ثبّت أداة الاستيراد إن طُلب منك ذلك.', 'hisham-brand-pro' ); ?></li>
			<li><?php esc_html_e( 'اختر ملف demo-content.xml المرفق مع القالب ثم اضغط «رفع الملف واستيراده».', 'hisham-brand-pro' ); ?></li>
			<li><?php esc_html_e( 'فعّل خيار «تنزيل واستيراد المرفقات» ثم اضغط «تنفيذ».', 'hisham-brand-pro' ); ?></li>
			<li><?php esc_html_e( 'بعد الاستيراد: إعدادات ← قراءة — اختر صفحة «الرئيسية» صفحةً ثابتة للواجهة وصفحة «المدونة» لصفحة المقالات.', 'hisham-brand-pro' ); ?></li>
		</ol>

		<h2><?php esc_html_e( 'إعدادات سريعة', 'hisham-brand-pro' ); ?></h2>
		<p>
			<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'فتح المخصّص', 'hisham-brand-pro' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'إدارة القوائم', 'hisham-brand-pro' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=hisham_portfolio' ) ); ?>"><?php esc_html_e( 'إدارة الأعمال', 'hisham-brand-pro' ); ?></a>
		</p>

		<h2><?php esc_html_e( 'تواصل', 'hisham-brand-pro' ); ?></h2>
		<table class="form-table">
			<tr><th>WhatsApp</th><td><a href="<?php echo esc_url( HBP_CONTACT_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo esc_html( HBP_CONTACT_WHATSAPP ); ?></a></td></tr>
			<tr><th>LinkedIn</th><td><a href="<?php echo esc_url( HBP_CONTACT_LINKEDIN ); ?>" target="_blank" rel="noopener"><?php echo esc_html( HBP_CONTACT_LINKEDIN ); ?></a></td></tr>
			<tr><th><?php esc_html_e( 'البريد الإلكتروني', 'hisham-brand-pro' ); ?></th><td><a href="mailto:<?php echo esc_attr( HBP_CONTACT_EMAIL ); ?>"><?php echo esc_html( HBP_CONTACT_EMAIL ); ?></a></td></tr>
			<tr><th><?php esc_html_e( 'الموقع', 'hisham-brand-pro' ); ?></th><td><a href="<?php echo esc_url( HBP_CONTACT_WEBSITE ); ?>" target="_blank" rel="noopener"><?php echo esc_html( HBP_CONTACT_WEBSITE ); ?></a></td></tr>
			<tr><th>YouTube</th><td><a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">https://www.youtube.com/@leshkedha</a><br><a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">https://www.youtube.com/@AlQissaAlKamilaTV</a></td></tr>
		</table>
	</div>
	<?php
}

/* One-click demo content installer — guarded, runs only once. */
function hbp_install_demo_content() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'ليس لديك صلاحية.', 'hisham-brand-pro' ) );
	}
	check_admin_referer( 'hbp_install_demo', 'hbp_demo_nonce' );
	if ( get_option( 'hbp_demo_installed', false ) ) {
		wp_safe_redirect( admin_url( 'themes.php?page=hbp-options&hbp_demo=already' ) );
		exit;
	}

	// Pages.
	$pages = array(
		'home'      => array( 'title' => 'الرئيسية', 'content' => 'مرحباً بك في موقعي الشخصي — تصفّح أعمالي وخدماتي وخبراتي، وتواصل معي في أي وقت.' ),
		'about'     => array( 'title' => 'عنّي', 'content' => 'أعمل في المحتوى الرقمي والتسويق وبناء المواقع، وأساعد الأفراد والشركات على بناء حضور رقمي قوي ومؤثر.' ),
		'portfolio' => array( 'title' => 'الأعمال', 'content' => 'مختارات من أعمالي في تصميم المواقع والمحتوى والتسويق الرقمي.' ),
		'blog'      => array( 'title' => 'المدونة', 'content' => 'مقالات ونصائح في المحتوى الرقمي والتسويق وبناء العلامة الشخصية.' ),
		'contact'   => array( 'title' => 'تواصل', 'content' => 'يسعدني تواصلك — راسلني عبر واتساب أو البريد الإلكتروني وسأرد عليك في أقرب وقت.' ),
	);
	$page_ids = array();
	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			continue;
		}
		$page_ids[ $slug ] = wp_insert_post( array(
			'post_title'   => $data['title'],
			'post_content' => $data['content'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_name'    => $slug,
		) );
	}
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $page_ids['home'] );
	}
	if ( ! empty( $page_ids['blog'] ) ) {
		update_option( 'page_for_posts', (int) $page_ids['blog'] );
	}

	// Portfolio types + items.
	$types = array( 'تصميم مواقع', 'تسويق رقمي', 'محتوى' );
	$term_ids = array();
	foreach ( $types as $type ) {
		$term = term_exists( $type, 'hisham_portfolio_type' );
		if ( ! $term ) {
			$term = wp_insert_term( $type, 'hisham_portfolio_type' );
		}
		if ( ! is_wp_error( $term ) ) {
			$term_ids[ $type ] = (int) $term['term_id'];
		}
	}
	$works = array(
		array( 'title' => 'متجر إلكتروني متكامل', 'type' => 'تصميم مواقع', 'client' => 'شركة تجريبية', 'year' => 2025, 'content' => 'تصميم وتطوير متجر إلكتروني كامل مع بوابات دفع وشحن وتجربة شراء سهلة على الجوال وسطح المكتب.' ),
		array( 'title' => 'هوية بصرية لمطعم', 'type' => 'تسويق رقمي', 'client' => 'مطعم تجريبي', 'year' => 2025, 'content' => 'حملة تسويقية متكاملة وهوية بصرية لمطعم، شملت المحتوى والإعلانات وإدارة الحسابات.' ),
		array( 'title' => 'مدونة محتوى تقني', 'type' => 'محتوى', 'client' => 'منصة تجريبية', 'year' => 2024, 'content' => 'بناء مدونة محتوى تقني من الصفر: خطة تحريرية ومقالات محسّنة لمحركات البحث ونمو مستمر في الزيارات.' ),
		array( 'title' => 'موقع شركة استشارات', 'type' => 'تصميم مواقع', 'client' => 'مكتب استشارات', 'year' => 2024, 'content' => 'موقع تعريفي أنيق لشركة استشارات يعرض خدماتها وفريقها ودراسات الحالة الخاصة بها.' ),
		array( 'title' => 'حملة إعلانات ممولة', 'type' => 'تسويق رقمي', 'client' => 'متجر تجريبي', 'year' => 2024, 'content' => 'إدارة حملات إعلانية ممولة حققت نمواً واضحاً في المبيعات بتكلفة أقل لكل عميل.' ),
		array( 'title' => 'سلسلة فيديوهات تعليمية', 'type' => 'محتوى', 'client' => 'قناة تعليمية', 'year' => 2023, 'content' => 'كتابة وإنتاج سلسلة فيديوهات تعليمية قصيرة وصلت إلى جمهور واسع وحققت تفاعلاً عالياً.' ),
	);
	foreach ( $works as $work ) {
		$post_id = wp_insert_post( array(
			'post_title'   => $work['title'],
			'post_content' => $work['content'],
			'post_status'  => 'publish',
			'post_type'    => 'hisham_portfolio',
		) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_hbp_client', $work['client'] );
			update_post_meta( $post_id, '_hbp_year', $work['year'] );
			update_post_meta( $post_id, '_hbp_project_url', HBP_CONTACT_WEBSITE );
			if ( isset( $term_ids[ $work['type'] ] ) ) {
				wp_set_object_terms( $post_id, array( $term_ids[ $work['type'] ] ), 'hisham_portfolio_type' );
			}
		}
	}

	// Testimonials.
	$testimonials = array(
		array( 'name' => 'أحمد محمد', 'role' => 'مدير تسويق — شركة تجريبية', 'rating' => 5, 'content' => 'تعامل احترافي والتزام كامل بالمواعيد. الموقع الجديد رفع مبيعاتنا بشكل واضح خلال أول ثلاثة أشهر.' ),
		array( 'name' => 'سارة علي', 'role' => 'صاحبة متجر إلكتروني', 'rating' => 5, 'content' => 'أفضل تجربة عمل مررت بها — فهم احتياجي بسرعة وقدّم حلولاً عملية، والنتيجة فاقت توقعاتي.' ),
		array( 'name' => 'محمد حسن', 'role' => 'مدير منصة تعليمية', 'rating' => 5, 'content' => 'محتوى مميز ومتابعة دقيقة لكل التفاصيل. أنصح به بشدة لكل من يبحث عن جودة حقيقية.' ),
		array( 'name' => 'ليلى إبراهيم', 'role' => 'مستشارة أعمال', 'rating' => 4, 'content' => 'عمل منظم وشفاف من البداية للنهاية، مع تقارير واضحة ونتائج ملموسة في كل مرحلة.' ),
	);
	foreach ( $testimonials as $t ) {
		$post_id = wp_insert_post( array(
			'post_title'   => $t['name'],
			'post_content' => $t['content'],
			'post_status'  => 'publish',
			'post_type'    => 'hisham_testimonial',
		) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_hbp_client_role', $t['role'] );
			update_post_meta( $post_id, '_hbp_rating', $t['rating'] );
		}
	}

	// Experience.
	$experiences = array(
		array( 'title' => 'مدير محتوى رقمي', 'company' => 'شركة تجريبية', 'role' => 'مدير محتوى رقمي', 'start' => 2021, 'end' => 0, 'current' => '1', 'content' => 'قيادة فريق المحتوى وبناء الاستراتيجية التحريرية وإدارة المنصات الرقمية للشركة.' ),
		array( 'title' => 'أخصائي تسويق رقمي', 'company' => 'وكالة تجريبية', 'role' => 'أخصائي تسويق رقمي', 'start' => 2018, 'end' => 2021, 'current' => '0', 'content' => 'إدارة الحملات الإعلانية وتحليل الأداء وبناء خطط التسويق للعملاء.' ),
		array( 'title' => 'كاتب محتوى', 'company' => 'منصة إعلامية', 'role' => 'كاتب محتوى', 'start' => 2015, 'end' => 2018, 'current' => '0', 'content' => 'كتابة المقالات والتقارير وإعداد المحتوى التحريري اليومي للمنصة.' ),
	);
	foreach ( $experiences as $e ) {
		$post_id = wp_insert_post( array(
			'post_title'   => $e['title'],
			'post_content' => $e['content'],
			'post_status'  => 'publish',
			'post_type'    => 'hisham_experience',
		) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_hbp_company', $e['company'] );
			update_post_meta( $post_id, '_hbp_role', $e['role'] );
			update_post_meta( $post_id, '_hbp_start_year', $e['start'] );
			update_post_meta( $post_id, '_hbp_end_year', $e['end'] );
			update_post_meta( $post_id, '_hbp_current', $e['current'] );
		}
	}

	// Blog posts.
	$posts = array(
		array( 'title' => 'كيف تبني علامتك الشخصية على الإنترنت؟', 'content' => 'العلامة الشخصية لم تعد رفاهية — إنها الطريقة التي يعرفك بها الناس قبل أن يتعاملوا معك. ابدأ بتحديد تخصصك، ثم انشر محتوى مفيداً بانتظام، وكن صادقاً في كل ما تقدمه.' ),
		array( 'title' => 'خمس خطوات لموقع إلكتروني ناجح', 'content' => 'الموقع الناجح يبدأ من فهم الجمهور، ثم تصميم واضح وسريع، ومحتوى يجيب عن أسئلة الزائر، ودعوة واضحة للتواصل، ومتابعة مستمرة للأداء.' ),
		array( 'title' => 'لماذا يفشل المحتوى الجيد أحياناً؟', 'content' => 'المحتوى الجيد وحده لا يكفي — التوقيت والعنوان والتوزيع والجمهور الصحيح كلها عوامل تحدد وصوله. جرّب وقيّم وعدّل باستمرار.' ),
		array( 'title' => 'أساسيات التسويق بالمحتوى للمبتدئين', 'content' => 'التسويق بالمحتوى يعني أن تقدم قيمة حقيقية قبل أن تطلب أي شيء. مقال مفيد أو فيديو قصير أو دليل عملي — كلها تبني الثقة قبل البيع.' ),
	);
	foreach ( $posts as $p ) {
		wp_insert_post( array(
			'post_title'   => $p['title'],
			'post_content' => $p['content'],
			'post_status'  => 'publish',
			'post_type'    => 'post',
		) );
	}

	// Nav menu.
	$menu_name = 'القائمة الرئيسية';
	$menu_id   = wp_create_nav_menu( $menu_name );
	if ( ! is_wp_error( $menu_id ) ) {
		$menu_items = array(
			array( 'title' => 'الرئيسية', 'object_id' => isset( $page_ids['home'] ) ? $page_ids['home'] : 0, 'type' => 'post_type', 'object' => 'page' ),
			array( 'title' => 'عنّي', 'object_id' => isset( $page_ids['about'] ) ? $page_ids['about'] : 0, 'type' => 'post_type', 'object' => 'page' ),
			array( 'title' => 'الأعمال', 'object_id' => isset( $page_ids['portfolio'] ) ? $page_ids['portfolio'] : 0, 'type' => 'post_type', 'object' => 'page' ),
			array( 'title' => 'المدونة', 'object_id' => isset( $page_ids['blog'] ) ? $page_ids['blog'] : 0, 'type' => 'post_type', 'object' => 'page' ),
			array( 'title' => 'تواصل', 'object_id' => isset( $page_ids['contact'] ) ? $page_ids['contact'] : 0, 'type' => 'post_type', 'object' => 'page' ),
		);
		foreach ( $menu_items as $item ) {
			if ( empty( $item['object_id'] ) ) {
				continue;
			}
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => $item['title'],
				'menu-item-object-id' => $item['object_id'],
				'menu-item-object'    => $item['object'],
				'menu-item-type'      => $item['type'],
				'menu-item-status'    => 'publish',
			) );
		}
		$locations = get_theme_mod( 'nav_menu_locations' );
		if ( ! is_array( $locations ) ) {
			$locations = array();
		}
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'hbp_demo_installed', true );
	wp_safe_redirect( admin_url( 'themes.php?page=hbp-options&hbp_demo=done' ) );
	exit;
}
add_action( 'admin_post_hbp_install_demo', 'hbp_install_demo_content' );

/* Admin notice after demo install. */
function hbp_admin_notice_demo() {
	if ( ! isset( $_GET['hbp_demo'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( 'done' === $_GET['hbp_demo'] ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'تم تثبيت المحتوى التجريبي بنجاح — تصفّح موقعك الآن.', 'hisham-brand-pro' ) . '</p></div>';
	} elseif ( 'already' === $_GET['hbp_demo'] ) {
		echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__( 'المحتوى التجريبي مثبّت بالفعل.', 'hisham-brand-pro' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'hbp_admin_notice_demo' );

/* ------------------------------------------------------------------ */
/* Dashboard widget                                                    */
/* ------------------------------------------------------------------ */
function hbp_dashboard_widget() {
	wp_add_dashboard_widget(
		'hbp_dashboard_widget',
		esc_html__( 'Hisham Brand Pro — مرحباً بك', 'hisham-brand-pro' ),
		'hbp_dashboard_widget_cb'
	);
}
add_action( 'wp_dashboard_setup', 'hbp_dashboard_widget' );

function hbp_dashboard_widget_cb() {
	$counts = array(
		'portfolio'    => wp_count_posts( 'hisham_portfolio' ),
		'testimonial'  => wp_count_posts( 'hisham_testimonial' ),
		'experience'   => wp_count_posts( 'hisham_experience' ),
		'post'         => wp_count_posts( 'post' ),
		'page'         => wp_count_posts( 'page' ),
	);
	$portfolio_n   = isset( $counts['portfolio']->publish ) ? (int) $counts['portfolio']->publish : 0;
	$testimonial_n = isset( $counts['testimonial']->publish ) ? (int) $counts['testimonial']->publish : 0;
	$post_n        = isset( $counts['post']->publish ) ? (int) $counts['post']->publish : 0;
	$demo_done     = get_option( 'hbp_demo_installed', false );
	echo '<p><strong>' . esc_html__( 'مرحباً بك في قالب Hisham Brand Pro.', 'hisham-brand-pro' ) . '</strong> ' . esc_html__( 'قالب شخصي للبورتفوليو: أعمال، خبرات، آراء عملاء ومدونة — كلها تُدار من القوائم الجانبية.', 'hisham-brand-pro' ) . '</p>';
	echo '<ul>';
	echo '<li>' . esc_html__( 'الأعمال المنشورة:', 'hisham-brand-pro' ) . ' <strong>' . $portfolio_n . '</strong> — <a href="' . esc_url( admin_url( 'edit.php?post_type=hisham_portfolio' ) ) . '">' . esc_html__( 'إدارة الأعمال', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li>' . esc_html__( 'آراء العملاء:', 'hisham-brand-pro' ) . ' <strong>' . $testimonial_n . '</strong> — <a href="' . esc_url( admin_url( 'edit.php?post_type=hisham_testimonial' ) ) . '">' . esc_html__( 'إدارة الآراء', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li>' . esc_html__( 'المقالات المنشورة:', 'hisham-brand-pro' ) . ' <strong>' . $post_n . '</strong> — <a href="' . esc_url( admin_url( 'edit.php' ) ) . '">' . esc_html__( 'إدارة المقالات', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li>' . esc_html__( 'المحتوى التجريبي:', 'hisham-brand-pro' ) . ' <strong>' . ( $demo_done ? esc_html__( 'مثبّت', 'hisham-brand-pro' ) : esc_html__( 'غير مثبّت', 'hisham-brand-pro' ) ) . '</strong></li>';
	echo '</ul>';
	echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=hbp-options' ) ) . '">' . esc_html__( 'خيارات القالب', 'hisham-brand-pro' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'المخصّص', 'hisham-brand-pro' ) . '</a> <a class="button" href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'عرض الموقع', 'hisham-brand-pro' ) . '</a></p>';
	echo '<hr><p><strong>' . esc_html__( 'تواصل:', 'hisham-brand-pro' ) . '</strong><br>';
	echo 'WhatsApp: <a href="' . esc_url( HBP_CONTACT_WHATSAPP ) . '" target="_blank" rel="noopener">' . esc_html( HBP_CONTACT_WHATSAPP ) . '</a><br>';
	echo 'LinkedIn: <a href="' . esc_url( HBP_CONTACT_LINKEDIN ) . '" target="_blank" rel="noopener">' . esc_html( HBP_CONTACT_LINKEDIN ) . '</a><br>';
	echo esc_html__( 'البريد:', 'hisham-brand-pro' ) . ' <a href="mailto:' . esc_attr( HBP_CONTACT_EMAIL ) . '">' . esc_html( HBP_CONTACT_EMAIL ) . '</a><br>';
	echo esc_html__( 'الموقع:', 'hisham-brand-pro' ) . ' <a href="' . esc_url( HBP_CONTACT_WEBSITE ) . '" target="_blank" rel="noopener">' . esc_html( HBP_CONTACT_WEBSITE ) . '</a><br>';
	echo 'YouTube: <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">@leshkedha</a> · <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">@AlQissaAlKamilaTV</a></p>';
}

/* ------------------------------------------------------------------ */
/* Helpers                                                             */
/* ------------------------------------------------------------------ */

/* Star rating HTML (1-5). */
function hbp_stars( $rating ) {
	$rating = max( 1, min( 5, (int) $rating ) );
	$out    = '<span class="stars" aria-label="' . esc_attr( sprintf( '%d / 5', $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= ( $i <= $rating ) ? '★' : '☆';
	}
	$out .= '</span>';
	return $out;
}

/* Social links list, used in header/footer. */
function hbp_social_links() {
	$links = array(
		'hbp_whatsapp' => array( 'url' => get_theme_mod( 'hbp_whatsapp', HBP_CONTACT_WHATSAPP ), 'label' => 'WhatsApp' ),
		'hbp_linkedin' => array( 'url' => get_theme_mod( 'hbp_linkedin', HBP_CONTACT_LINKEDIN ), 'label' => 'LinkedIn' ),
		'hbp_youtube'  => array( 'url' => get_theme_mod( 'hbp_youtube', 'https://www.youtube.com/@leshkedha' ), 'label' => 'YouTube' ),
		'hbp_email'    => array( 'url' => 'mailto:' . get_theme_mod( 'hbp_email', HBP_CONTACT_EMAIL ), 'label' => esc_html__( 'البريد الإلكتروني', 'hisham-brand-pro' ) ),
	);
	$out = '';
	foreach ( $links as $item ) {
		if ( empty( $item['url'] ) ) {
			continue;
		}
		$out .= '<a href="' . esc_url( $item['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $item['label'] ) . '</a>';
	}
	return $out;
}

/* Excerpt length. */
function hbp_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'hbp_excerpt_length' );

/* Flush rewrite rules on theme activation (CPTs). */
function hbp_after_switch_theme() {
	hbp_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hbp_after_switch_theme' );
