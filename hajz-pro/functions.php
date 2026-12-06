<?php
/**
 * Hajz Pro — functions.php
 * قالب عيادة ومركز طبي مع نظام حجز مواعيد.
 *
 * @package Hajz_Pro
 * @version 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HAJZ_PRO_VERSION', '1.0' );
define( 'HAJZ_PRO_DIR', get_template_directory() );
define( 'HAJZ_PRO_URI', get_template_directory_uri() );

/* ============================================================
   1) إعداد القالب
   ============================================================ */
function hajz_pro_setup() {
	load_theme_textdomain( 'hajz-pro', HAJZ_PRO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'custom-background', array( 'default-color' => 'ECFDF5' ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_image_size( 'hajz-doctor', 400, 400, true );
	add_image_size( 'hajz-service', 800, 520, true );
	add_image_size( 'hajz-card', 800, 500, true );

	register_nav_menus( array(
		'primary' => __( 'القائمة الرئيسية', 'hajz-pro' ),
		'footer'  => __( 'قائمة التذييل', 'hajz-pro' ),
	) );
}
add_action( 'after_setup_theme', 'hajz_pro_setup' );

/* ============================================================
   2) مناطق الودجت: شريط جانبي + 3 مناطق تذييل
   ============================================================ */
function hajz_pro_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'الشريط الجانبي', 'hajz-pro' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'يظهر بجانب المقالات والصفحات.', 'hajz-pro' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			/* translators: %d: footer area number */
			'name'          => sprintf( __( 'تذييل %d', 'hajz-pro' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => __( 'منطقة ودجت في تذييل الموقع.', 'hajz-pro' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'hajz_pro_widgets_init' );

/* ============================================================
   3) تحميل الأنماط والخطوط والسكربتات
   ============================================================ */
function hajz_pro_enqueue_assets() {
	// خطوط جوجل: Tajawal + Almarai.
	wp_enqueue_style(
		'hajz-pro-fonts',
		'https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Tajawal:wght@400;500;700;800;900&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'hajz-pro-style', get_stylesheet_uri(), array( 'hajz-pro-fonts' ), HAJZ_PRO_VERSION );
	if ( is_rtl() ) {
		wp_enqueue_style( 'hajz-pro-rtl', HAJZ_PRO_URI . '/rtl.css', array( 'hajz-pro-style' ), HAJZ_PRO_VERSION );
	}
	wp_enqueue_script( 'hajz-pro-main', HAJZ_PRO_URI . '/assets/js/main.js', array(), HAJZ_PRO_VERSION, true );
	wp_localize_script( 'hajz-pro-main', 'hajzPro', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'hajz_pro_nonce' ),
		'today'   => current_time( 'Y-m-d' ),
		'i18n'    => array(
			'chooseDateDoctor' => __( 'اختر التاريخ والطبيب أولاً لعرض المواعيد المتاحة.', 'hajz-pro' ),
			'noSlots'          => __( 'لا توجد مواعيد متاحة في هذا اليوم. جرّب يوماً آخر.', 'hajz-pro' ),
			'loading'          => __( 'جارٍ تحميل المواعيد…', 'hajz-pro' ),
			'fillRequired'     => __( 'يرجى تعبئة جميع الحقول المطلوبة.', 'hajz-pro' ),
			'badPhone'         => __( 'يرجى إدخال رقم هاتف صحيح.', 'hajz-pro' ),
			'chooseSlot'       => __( 'يرجى اختيار وقت الموعد.', 'hajz-pro' ),
		),
	) );
	// سكربت التعليقات المدمج في ووردبريس.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hajz_pro_enqueue_assets' );

/* أنماط لوحة التحكم الخاصة بالقالب (أعمدة الحجوزات). */
function hajz_pro_admin_assets() {
	wp_enqueue_style( 'hajz-pro-admin', HAJZ_PRO_URI . '/assets/css/admin.css', array(), HAJZ_PRO_VERSION );
}
add_action( 'admin_enqueue_scripts', 'hajz_pro_admin_assets' );

/* ============================================================
   4) المخصِّص (Customizer): ألوان + محتوى الصفحة الرئيسية
   ============================================================ */
function hajz_pro_customize_register( $wp_customize ) {

	$wp_customize->add_section( 'hajz_hero', array(
		'title'    => __( 'قسم الترحيب (Hero)', 'hajz-pro' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'hajz_hero_title', array(
		'default'           => 'احجز موعدك الطبي بسهولة وفي دقائق',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'hajz_hero_title', array(
		'label'   => __( 'عنوان الترحيب', 'hajz-pro' ),
		'section' => 'hajz_hero',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'hajz_hero_text', array(
		'default'           => 'فريق طبي متميز، خدمات شاملة، وحجز إلكتروني سريع بدون انتظار. اختر الخدمة والطبيب والوقت المناسب لك.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'hajz_hero_text', array(
		'label'   => __( 'نص الترحيب', 'hajz-pro' ),
		'section' => 'hajz_hero',
		'type'    => 'textarea',
	) );
	$wp_customize->add_setting( 'hajz_hero_button', array(
		'default'           => 'احجز موعدك الآن',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hajz_hero_button', array(
		'label'   => __( 'نص زر الحجز', 'hajz-pro' ),
		'section' => 'hajz_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_section( 'hajz_clinic', array(
		'title'    => __( 'بيانات العيادة', 'hajz-pro' ),
		'priority' => 31,
	) );
	$wp_customize->add_setting( 'hajz_primary_color', array(
		'default'           => '#0D9488',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'hajz_primary_color', array(
		'label'   => __( 'اللون الرئيسي', 'hajz-pro' ),
		'section' => 'hajz_clinic',
	) ) );
	$wp_customize->add_setting( 'hajz_working_hours', array(
		'default'           => 'السبت – الخميس: 9:00 صباحاً – 9:00 مساءً | الجمعة: مغلق',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'hajz_working_hours', array(
		'label'       => __( 'ساعات العمل (نص يُعرض للزوار)', 'hajz-pro' ),
		'description' => __( 'المواعيد المتاحة في نموذج الحجز تُبنى تلقائياً من 9:00 صباحاً حتى 9:00 مساءً مع استراحة غداء من 1:00 إلى 2:00 ظهراً.', 'hajz-pro' ),
		'section'     => 'hajz_clinic',
		'type'        => 'textarea',
	) );
	$wp_customize->add_setting( 'hajz_phone', array(
		'default'           => '01002204213',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hajz_phone', array(
		'label'   => __( 'هاتف العيادة', 'hajz-pro' ),
		'section' => 'hajz_clinic',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'hajz_footer_text', array(
		'default'           => 'عيادة الشفاء — رعاية طبية بمعايير عالية، فريق متميز، وحجز إلكتروني سريع.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'hajz_footer_text', array(
		'label'   => __( 'نص التذييل', 'hajz-pro' ),
		'section' => 'hajz_clinic',
		'type'    => 'textarea',
	) );

	$wp_customize->add_section( 'hajz_social', array(
		'title'    => __( 'التواصل الاجتماعي', 'hajz-pro' ),
		'priority' => 32,
	) );
	$socials = array(
		'hajz_facebook'  => __( 'فيسبوك', 'hajz-pro' ),
		'hajz_whatsapp'  => __( 'واتساب (رابط كامل)', 'hajz-pro' ),
		'hajz_youtube'   => __( 'يوتيوب', 'hajz-pro' ),
		'hajz_instagram' => __( 'إنستغرام', 'hajz-pro' ),
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => ( 'hajz_whatsapp' === $key ) ? 'https://wa.me/201002204213' : '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'hajz_social',
			'type'    => 'url',
		) );
	}

	// إظهار / إخفاء أقسام الصفحة الرئيسية.
	$wp_customize->add_section( 'hajz_sections', array(
		'title'    => __( 'أقسام الصفحة الرئيسية', 'hajz-pro' ),
		'priority' => 33,
	) );
	$sections = array(
		'hajz_show_services'      => __( 'قسم الخدمات', 'hajz-pro' ),
		'hajz_show_doctors'       => __( 'قسم الأطباء', 'hajz-pro' ),
		'hajz_show_booking'       => __( 'قسم الحجز', 'hajz-pro' ),
		'hajz_show_testimonials'  => __( 'قسم آراء المرضى', 'hajz-pro' ),
		'hajz_show_faq'           => __( 'قسم الأسئلة الشائعة', 'hajz-pro' ),
		'hajz_show_blog'          => __( 'قسم المدونة', 'hajz-pro' ),
	);
	foreach ( $sections as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => true,
			'sanitize_callback' => 'hajz_pro_sanitize_checkbox',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'hajz_sections',
			'type'    => 'checkbox',
		) );
	}
}
add_action( 'customize_register', 'hajz_pro_customize_register' );

function hajz_pro_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/* تطبيق اللون الرئيسي المختار من المخصِّص. */
function hajz_pro_customizer_css() {
	$color = get_theme_mod( 'hajz_primary_color', '#0D9488' );
	if ( '#0D9488' === $color ) {
		return;
	}
	$color = sanitize_hex_color( $color );
	if ( ! $color ) {
		return;
	}
	echo '<style>:root{--hajz-primary:' . esc_attr( $color ) . ';}</style>' . "\n";
}
add_action( 'wp_head', 'hajz_pro_customizer_css' );

/* ============================================================
   5) أنواع المحتوى المخصصة (CPTs)
   ============================================================ */
function hajz_pro_register_post_types() {

	// الخدمات الطبية.
	register_post_type( 'service', array(
		'labels' => array(
			'name'               => __( 'الخدمات الطبية', 'hajz-pro' ),
			'singular_name'      => __( 'خدمة طبية', 'hajz-pro' ),
			'add_new_item'       => __( 'أضف خدمة جديدة', 'hajz-pro' ),
			'edit_item'          => __( 'تحرير الخدمة', 'hajz-pro' ),
			'view_item'          => __( 'عرض الخدمة', 'hajz-pro' ),
			'search_items'       => __( 'بحث في الخدمات', 'hajz-pro' ),
			'not_found'          => __( 'لا توجد خدمات بعد.', 'hajz-pro' ),
			'all_items'          => __( 'كل الخدمات', 'hajz-pro' ),
		),
		'public'             => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => 'services' ),
		'show_in_rest'       => true,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_icon'          => 'dashicons-heart',
		'menu_position'      => 20,
	) );

	// الأطباء.
	register_post_type( 'doctor', array(
		'labels' => array(
			'name'               => __( 'الأطباء', 'hajz-pro' ),
			'singular_name'      => __( 'طبيب', 'hajz-pro' ),
			'add_new_item'       => __( 'أضف طبيباً جديداً', 'hajz-pro' ),
			'edit_item'          => __( 'تحرير الطبيب', 'hajz-pro' ),
			'view_item'          => __( 'عرض الطبيب', 'hajz-pro' ),
			'search_items'       => __( 'بحث في الأطباء', 'hajz-pro' ),
			'not_found'          => __( 'لا يوجد أطباء بعد.', 'hajz-pro' ),
			'all_items'          => __( 'كل الأطباء', 'hajz-pro' ),
		),
		'public'             => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => 'doctors' ),
		'show_in_rest'       => true,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_icon'          => 'dashicons-businessperson',
		'menu_position'      => 21,
	) );

	// الحجوزات — غير عامة (تظهر في لوحة التحكم فقط).
	register_post_type( 'appointment', array(
		'labels' => array(
			'name'               => __( 'الحجوزات', 'hajz-pro' ),
			'singular_name'      => __( 'حجز', 'hajz-pro' ),
			'add_new_item'       => __( 'أضف حجزاً', 'hajz-pro' ),
			'edit_item'          => __( 'تحرير الحجز', 'hajz-pro' ),
			'view_item'          => __( 'عرض الحجز', 'hajz-pro' ),
			'search_items'       => __( 'بحث في الحجوزات', 'hajz-pro' ),
			'not_found'          => __( 'لا توجد حجوزات بعد.', 'hajz-pro' ),
			'all_items'          => __( 'كل الحجوزات', 'hajz-pro' ),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => false,
		'exclude_from_search' => true,
		'publicly_queryable' => false,
		'has_archive'        => false,
		'supports'           => array( 'title' ),
		'menu_icon'          => 'dashicons-calendar-alt',
		'menu_position'      => 22,
		'capability_type'    => 'post',
	) );

	// تصنيف التخصص (للخدمات والأطباء).
	register_taxonomy( 'specialty', array( 'service', 'doctor' ), array(
		'labels' => array(
			'name'          => __( 'التخصصات', 'hajz-pro' ),
			'singular_name' => __( 'التخصص', 'hajz-pro' ),
			'add_new_item'  => __( 'أضف تخصصاً جديداً', 'hajz-pro' ),
			'edit_item'     => __( 'تحرير التخصص', 'hajz-pro' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'specialty' ),
		'show_admin_column' => true,
	) );
}
add_action( 'init', 'hajz_pro_register_post_types' );

/* ============================================================
   6) صناديق البيانات الوصفية (Meta Boxes)
   ============================================================ */
function hajz_pro_add_meta_boxes() {
	add_meta_box( 'hajz_service_details', __( 'تفاصيل الخدمة', 'hajz-pro' ), 'hajz_pro_service_meta_box', 'service', 'normal', 'default' );
	add_meta_box( 'hajz_doctor_details', __( 'بيانات الطبيب', 'hajz-pro' ), 'hajz_pro_doctor_meta_box', 'doctor', 'normal', 'default' );
	add_meta_box( 'hajz_appointment_status', __( 'حالة الحجز', 'hajz-pro' ), 'hajz_pro_appointment_meta_box', 'appointment', 'side', 'high' );
	add_meta_box( 'hajz_appointment_details', __( 'تفاصيل الحجز', 'hajz-pro' ), 'hajz_pro_appointment_details_meta_box', 'appointment', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'hajz_pro_add_meta_boxes' );

function hajz_pro_service_meta_box( $post ) {
	wp_nonce_field( 'hajz_pro_save_meta', 'hajz_pro_meta_nonce' );
	$duration = get_post_meta( $post->ID, '_hajz_duration', true );
	$price    = get_post_meta( $post->ID, '_hajz_price', true );
	$featured = get_post_meta( $post->ID, '_hajz_featured', true );
	?>
	<p>
		<label for="hajz_duration"><strong><?php esc_html_e( 'المدة (بالدقائق)', 'hajz-pro' ); ?></strong></label><br>
		<input type="number" id="hajz_duration" name="hajz_duration" min="5" step="5" value="<?php echo esc_attr( $duration ? $duration : 30 ); ?>" style="width:120px">
	</p>
	<p>
		<label for="hajz_price"><strong><?php esc_html_e( 'السعر (جنيه مصري)', 'hajz-pro' ); ?></strong></label><br>
		<input type="number" id="hajz_price" name="hajz_price" min="0" step="1" value="<?php echo esc_attr( $price ? $price : 200 ); ?>" style="width:160px"> <?php esc_html_e( 'جنيه', 'hajz-pro' ); ?>
	</p>
	<p>
		<label><input type="checkbox" name="hajz_featured" value="1" <?php checked( $featured, '1' ); ?>> <?php esc_html_e( 'خدمة مميزة (تظهر أولاً)', 'hajz-pro' ); ?></label>
	</p>
	<?php
}

function hajz_pro_doctor_meta_box( $post ) {
	wp_nonce_field( 'hajz_pro_save_meta', 'hajz_pro_meta_nonce' );
	$specialty  = get_post_meta( $post->ID, '_hajz_doctor_specialty', true );
	$days       = get_post_meta( $post->ID, '_hajz_working_days', true );
	$experience = get_post_meta( $post->ID, '_hajz_experience', true );
	?>
	<p>
		<label for="hajz_doctor_specialty"><strong><?php esc_html_e( 'التخصص', 'hajz-pro' ); ?></strong></label><br>
		<input type="text" id="hajz_doctor_specialty" name="hajz_doctor_specialty" value="<?php echo esc_attr( $specialty ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'مثال: طب الأسنان', 'hajz-pro' ); ?>">
	</p>
	<p>
		<label for="hajz_working_days"><strong><?php esc_html_e( 'أيام العمل', 'hajz-pro' ); ?></strong></label><br>
		<input type="text" id="hajz_working_days" name="hajz_working_days" value="<?php echo esc_attr( $days ? $days : 'السبت – الخميس' ); ?>" class="widefat">
	</p>
	<p>
		<label for="hajz_experience"><strong><?php esc_html_e( 'سنوات الخبرة', 'hajz-pro' ); ?></strong></label><br>
		<input type="number" id="hajz_experience" name="hajz_experience" min="0" max="60" value="<?php echo esc_attr( $experience ? $experience : 5 ); ?>" style="width:120px">
	</p>
	<?php
}

function hajz_pro_appointment_meta_box( $post ) {
	wp_nonce_field( 'hajz_pro_save_meta', 'hajz_pro_meta_nonce' );
	$status = get_post_meta( $post->ID, '_hajz_status', true );
	if ( ! $status ) {
		$status = 'pending';
	}
	$options = array(
		'pending'   => __( 'قيد الانتظار', 'hajz-pro' ),
		'confirmed' => __( 'مؤكد', 'hajz-pro' ),
		'cancelled' => __( 'ملغى', 'hajz-pro' ),
	);
	foreach ( $options as $value => $label ) {
		echo '<p><label><input type="radio" name="hajz_status" value="' . esc_attr( $value ) . '" ' . checked( $status, $value, false ) . '> ' . esc_html( $label ) . '</label></p>';
	}
}

function hajz_pro_appointment_details_meta_box( $post ) {
	$fields = array(
		'_hajz_patient' => __( 'اسم المريض', 'hajz-pro' ),
		'_hajz_phone'   => __( 'الهاتف / واتساب', 'hajz-pro' ),
		'_hajz_service' => __( 'الخدمة', 'hajz-pro' ),
		'_hajz_doctor'  => __( 'الطبيب', 'hajz-pro' ),
		'_hajz_date'    => __( 'التاريخ', 'hajz-pro' ),
		'_hajz_time'    => __( 'الوقت', 'hajz-pro' ),
		'_hajz_ref'     => __( 'مرجع الحجز', 'hajz-pro' ),
		'_hajz_notes'   => __( 'ملاحظات', 'hajz-pro' ),
	);
	echo '<table class="form-table">';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td><strong>' . esc_html( $value ? $value : '—' ) . '</strong></td></tr>';
	}
	echo '</table>';
}

function hajz_pro_save_meta( $post_id ) {
	if ( ! isset( $_POST['hajz_pro_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hajz_pro_meta_nonce'] ) ), 'hajz_pro_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['hajz_duration'] ) ) {
		update_post_meta( $post_id, '_hajz_duration', absint( $_POST['hajz_duration'] ) );
	}
	if ( isset( $_POST['hajz_price'] ) ) {
		update_post_meta( $post_id, '_hajz_price', absint( $_POST['hajz_price'] ) );
	}
	update_post_meta( $post_id, '_hajz_featured', isset( $_POST['hajz_featured'] ) ? '1' : '' );
	if ( isset( $_POST['hajz_doctor_specialty'] ) ) {
		update_post_meta( $post_id, '_hajz_doctor_specialty', sanitize_text_field( wp_unslash( $_POST['hajz_doctor_specialty'] ) ) );
	}
	if ( isset( $_POST['hajz_working_days'] ) ) {
		update_post_meta( $post_id, '_hajz_working_days', sanitize_text_field( wp_unslash( $_POST['hajz_working_days'] ) ) );
	}
	if ( isset( $_POST['hajz_experience'] ) ) {
		update_post_meta( $post_id, '_hajz_experience', absint( $_POST['hajz_experience'] ) );
	}
	if ( isset( $_POST['hajz_status'] ) && in_array( $_POST['hajz_status'], array( 'pending', 'confirmed', 'cancelled' ), true ) ) {
		update_post_meta( $post_id, '_hajz_status', sanitize_key( $_POST['hajz_status'] ) );
	}
}
add_action( 'save_post', 'hajz_pro_save_meta' );

/* ============================================================
   7) أعمدة مخصصة في قائمة الحجوزات بالإدارة
   ============================================================ */
function hajz_pro_appointment_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => __( 'الحجز', 'hajz-pro' ),
		'patient'  => __( 'المريض', 'hajz-pro' ),
		'service'  => __( 'الخدمة', 'hajz-pro' ),
		'doctor'   => __( 'الطبيب', 'hajz-pro' ),
		'date'     => __( 'التاريخ', 'hajz-pro' ),
		'time'     => __( 'الوقت', 'hajz-pro' ),
		'status'   => __( 'الحالة', 'hajz-pro' ),
		'ref'      => __( 'المرجع', 'hajz-pro' ),
	);
}
add_filter( 'manage_appointment_posts_columns', 'hajz_pro_appointment_columns' );

function hajz_pro_appointment_column_content( $column, $post_id ) {
	$labels = array(
		'pending'   => __( 'قيد الانتظار', 'hajz-pro' ),
		'confirmed' => __( 'مؤكد', 'hajz-pro' ),
		'cancelled' => __( 'ملغى', 'hajz-pro' ),
	);
	switch ( $column ) {
		case 'patient':
			echo esc_html( get_post_meta( $post_id, '_hajz_patient', true ) );
			break;
		case 'service':
			echo esc_html( get_post_meta( $post_id, '_hajz_service', true ) );
			break;
		case 'doctor':
			echo esc_html( get_post_meta( $post_id, '_hajz_doctor', true ) );
			break;
		case 'date':
			echo esc_html( get_post_meta( $post_id, '_hajz_date', true ) );
			break;
		case 'time':
			echo esc_html( get_post_meta( $post_id, '_hajz_time', true ) );
			break;
		case 'status':
			$status = get_post_meta( $post_id, '_hajz_status', true );
			if ( ! $status ) {
				$status = 'pending';
			}
			echo '<span class="hajz-status hajz-status-' . esc_attr( $status ) . '">' . esc_html( isset( $labels[ $status ] ) ? $labels[ $status ] : $status ) . '</span>';
			break;
		case 'ref':
			echo '<code>' . esc_html( get_post_meta( $post_id, '_hajz_ref', true ) ) . '</code>';
			break;
	}
}
add_action( 'manage_appointment_posts_custom_column', 'hajz_pro_appointment_column_content', 10, 2 );

/* ترتيب الحجوزات: الأحدث أولاً حسب التاريخ. */
function hajz_pro_appointment_order( $query ) {
	if ( is_admin() && $query->is_main_query() && 'appointment' === $query->get( 'post_type' ) ) {
		$query->set( 'meta_key', '_hajz_date' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'hajz_pro_appointment_order' );

/* ============================================================
   8) نظام الحجز: المواعيد + المرجع + النموذج
   ============================================================ */

/** توليد المواعيد اليومية: 9:00 ص – 9:00 م كل 30 دقيقة، بدون استراحة الغداء 1:00 – 2:00 ظهراً. */
function hajz_pro_get_time_slots() {
	$slots = array();
	$start = 9 * 60;   // 9:00
	$end   = 21 * 60;  // 21:00
	for ( $m = $start; $m < $end; $m += 30 ) {
		if ( $m >= 13 * 60 && $m < 14 * 60 ) {
			continue; // استراحة الغداء.
		}
		$slots[] = sprintf( '%02d:%02d', (int) ( $m / 60 ), $m % 60 );
	}
	return $slots;
}

/** المواعيد المحجوزة لتاريخ وطبيب معينين (غير الملغاة). */
function hajz_pro_get_booked_slots( $date, $doctor_id ) {
	$booked = array();
	if ( ! $date ) {
		return $booked;
	}
	$args = array(
		'post_type'      => 'appointment',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'meta_query'     => array(
			array( 'key' => '_hajz_date', 'value' => $date ),
		),
		'fields'         => 'ids',
	);
	if ( $doctor_id ) {
		$args['meta_query'][] = array( 'key' => '_hajz_doctor_id', 'value' => (int) $doctor_id );
	}
	$ids = get_posts( $args );
	foreach ( $ids as $id ) {
		$status = get_post_meta( $id, '_hajz_status', true );
		if ( 'cancelled' === $status ) {
			continue;
		}
		$time = get_post_meta( $id, '_hajz_time', true );
		if ( $time ) {
			$booked[] = $time;
		}
	}
	return $booked;
}

/** مرجع حجز فريد مثل HZ-4821. */
function hajz_pro_booking_reference() {
	return 'HZ-' . wp_rand( 1000, 9999 );
}

/** AJAX: إرجاع المواعيد المحجوزة لتاريخ/طبيب. */
function hajz_pro_ajax_slots() {
	check_ajax_referer( 'hajz_pro_nonce', 'nonce' );
	$date      = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
	$doctor_id = isset( $_POST['doctor'] ) ? absint( $_POST['doctor'] ) : 0;
	wp_send_json_success( array(
		'slots'  => hajz_pro_get_time_slots(),
		'booked' => hajz_pro_get_booked_slots( $date, $doctor_id ),
	) );
}
add_action( 'wp_ajax_hajz_get_slots', 'hajz_pro_ajax_slots' );
add_action( 'wp_ajax_nopriv_hajz_get_slots', 'hajz_pro_ajax_slots' );

/** نموذج الحجز (يُستخدم في الصفحة الرئيسية وصفحة الحجز). */
function hajz_pro_booking_form( $selected_service = 0 ) {
	$services = get_posts( array( 'post_type' => 'service', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	$doctors  = get_posts( array( 'post_type' => 'doctor', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	$today    = current_time( 'Y-m-d' );

	// رسالة نجاح بعد الإرسال.
	if ( isset( $_GET['booking'] ) && 'success' === $_GET['booking'] && isset( $_GET['ref'] ) ) {
		echo '<div class="booking-success" role="status">';
		echo '<p>' . esc_html__( 'تم استلام طلب حجزك بنجاح! سنتصل بك قريباً لتأكيد الموعد.', 'hajz-pro' ) . '</p>';
		echo '<p>' . esc_html__( 'مرجع الحجز الخاص بك:', 'hajz-pro' ) . ' <span class="booking-ref">' . esc_html( sanitize_text_field( wp_unslash( $_GET['ref'] ) ) ) . '</span></p>';
		echo '<p>' . esc_html__( 'احتفظ بهذا الرقم عند التواصل معنا.', 'hajz-pro' ) . '</p>';
		echo '</div>';
	}
	if ( isset( $_GET['booking'] ) && 'error' === $_GET['booking'] ) {
		echo '<div class="booking-error" role="alert"><p>' . esc_html__( 'حدث خطأ أثناء إرسال الحجز. يرجى التأكد من تعبئة جميع الحقول المطلوبة والمحاولة مرة أخرى.', 'hajz-pro' ) . '</p></div>';
	}
	?>
	<form class="booking-form" id="hajz-booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<?php wp_nonce_field( 'hajz_pro_booking', 'hajz_booking_nonce' ); ?>
		<input type="hidden" name="action" value="hajz_booking_submit">
		<input type="hidden" name="hajz_redirect" value="<?php echo esc_url( get_permalink() ); ?>">
		<div class="form-row">
			<div class="form-group">
				<label for="hajz_patient"><?php esc_html_e( 'اسم المريض *', 'hajz-pro' ); ?></label>
				<input type="text" id="hajz_patient" name="hajz_patient" required minlength="3" placeholder="<?php esc_attr_e( 'الاسم الكامل', 'hajz-pro' ); ?>">
				<span class="field-error" data-error-for="hajz_patient"></span>
			</div>
			<div class="form-group">
				<label for="hajz_phone"><?php esc_html_e( 'الهاتف / واتساب *', 'hajz-pro' ); ?></label>
				<input type="tel" id="hajz_phone" name="hajz_phone" required dir="ltr" placeholder="01xxxxxxxxx">
				<span class="field-error" data-error-for="hajz_phone"></span>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group">
				<label for="hajz_service"><?php esc_html_e( 'الخدمة *', 'hajz-pro' ); ?></label>
				<select id="hajz_service" name="hajz_service" required>
					<option value=""><?php esc_html_e( '— اختر الخدمة —', 'hajz-pro' ); ?></option>
					<?php foreach ( $services as $service ) : ?>
						<?php
						$terms = wp_get_post_terms( $service->ID, 'specialty', array( 'fields' => 'ids' ) );
						$spec  = $terms && ! is_wp_error( $terms ) ? (int) $terms[0] : 0;
						?>
						<option value="<?php echo esc_attr( $service->ID ); ?>" data-specialty="<?php echo esc_attr( $spec ); ?>" <?php selected( $selected_service, $service->ID ); ?>><?php echo esc_html( $service->post_title ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="form-group">
				<label for="hajz_doctor"><?php esc_html_e( 'الطبيب *', 'hajz-pro' ); ?></label>
				<select id="hajz_doctor" name="hajz_doctor" required>
					<option value=""><?php esc_html_e( '— اختر الطبيب —', 'hajz-pro' ); ?></option>
					<?php foreach ( $doctors as $doctor ) : ?>
						<?php
						$terms = wp_get_post_terms( $doctor->ID, 'specialty', array( 'fields' => 'ids' ) );
						$spec  = $terms && ! is_wp_error( $terms ) ? (int) $terms[0] : 0;
						?>
						<option value="<?php echo esc_attr( $doctor->ID ); ?>" data-specialty="<?php echo esc_attr( $spec ); ?>"><?php echo esc_html( $doctor->post_title ); ?> — <?php echo esc_html( get_post_meta( $doctor->ID, '_hajz_doctor_specialty', true ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group">
				<label for="hajz_date"><?php esc_html_e( 'تاريخ الموعد *', 'hajz-pro' ); ?></label>
				<input type="date" id="hajz_date" name="hajz_date" required min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $today ); ?>">
				<span class="field-error" data-error-for="hajz_date"></span>
			</div>
			<div class="form-group">
				<label><?php esc_html_e( 'وقت الموعد *', 'hajz-pro' ); ?></label>
				<div class="time-slots" id="hajz-time-slots" role="radiogroup" aria-label="<?php esc_attr_e( 'المواعيد المتاحة', 'hajz-pro' ); ?>">
					<p class="slots-hint"><?php esc_html_e( 'اختر التاريخ والطبيب لعرض المواعيد المتاحة.', 'hajz-pro' ); ?></p>
				</div>
				<input type="hidden" id="hajz_time" name="hajz_time" value="">
				<span class="field-error" data-error-for="hajz_time"></span>
			</div>
		</div>
		<div class="form-group">
			<label for="hajz_notes"><?php esc_html_e( 'ملاحظات (اختياري)', 'hajz-pro' ); ?></label>
			<textarea id="hajz_notes" name="hajz_notes" rows="3" placeholder="<?php esc_attr_e( 'اكتب أي تفاصيل تريد إخبار الطبيب بها…', 'hajz-pro' ); ?>"></textarea>
		</div>
		<p class="form-note"><?php esc_html_e( 'بالضغط على «تأكيد الحجز» سيتم إرسال طلبك وستصلك مكالمة تأكيد. الحجز النهائي يكون بعد التأكيد الهاتفي.', 'hajz-pro' ); ?></p>
		<button type="submit" class="btn btn-block"><?php esc_html_e( 'تأكيد الحجز', 'hajz-pro' ); ?></button>
	</form>
	<?php
}

/** معالجة إرسال نموذج الحجز. */
function hajz_pro_handle_booking_submit() {
	$redirect = home_url( '/booking/' );
	if ( isset( $_POST['hajz_redirect'] ) && esc_url_raw( wp_unslash( $_POST['hajz_redirect'] ) ) ) {
		$redirect = esc_url_raw( wp_unslash( $_POST['hajz_redirect'] ) );
	}
	if ( ! isset( $_POST['hajz_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hajz_booking_nonce'] ) ), 'hajz_pro_booking' ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}

	$patient   = isset( $_POST['hajz_patient'] ) ? sanitize_text_field( wp_unslash( $_POST['hajz_patient'] ) ) : '';
	$phone     = isset( $_POST['hajz_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['hajz_phone'] ) ) : '';
	$service_id = isset( $_POST['hajz_service'] ) ? absint( $_POST['hajz_service'] ) : 0;
	$doctor_id  = isset( $_POST['hajz_doctor'] ) ? absint( $_POST['hajz_doctor'] ) : 0;
	$date       = isset( $_POST['hajz_date'] ) ? sanitize_text_field( wp_unslash( $_POST['hajz_date'] ) ) : '';
	$time       = isset( $_POST['hajz_time'] ) ? sanitize_text_field( wp_unslash( $_POST['hajz_time'] ) ) : '';
	$notes      = isset( $_POST['hajz_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hajz_notes'] ) ) : '';

	// تحقق من الحقول.
	if ( mb_strlen( $patient ) < 3 || mb_strlen( preg_replace( '/\D/', '', $phone ) ) < 10 || ! $service_id || ! $doctor_id || ! $date || ! $time ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}
	// التاريخ لا يكون في الماضي.
	if ( $date < current_time( 'Y-m-d' ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}
	// الوقت يجب أن يكون ضمن المواعيد المسموحة وغير محجوز.
	if ( ! in_array( $time, hajz_pro_get_time_slots(), true ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}
	if ( in_array( $time, hajz_pro_get_booked_slots( $date, $doctor_id ), true ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}

	$service = get_post( $service_id );
	$doctor  = get_post( $doctor_id );
	if ( ! $service || ! $doctor ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}

	$ref = hajz_pro_booking_reference();
	$post_id = wp_insert_post( array(
		'post_type'   => 'appointment',
		/* translators: %s: patient name */
		'post_title'  => sprintf( __( 'حجز: %s', 'hajz-pro' ), $patient ),
		'post_status' => 'publish',
	) );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect ) );
		exit;
	}
	update_post_meta( $post_id, '_hajz_patient', $patient );
	update_post_meta( $post_id, '_hajz_phone', $phone );
	update_post_meta( $post_id, '_hajz_service', $service->post_title );
	update_post_meta( $post_id, '_hajz_service_id', $service_id );
	update_post_meta( $post_id, '_hajz_doctor', $doctor->post_title );
	update_post_meta( $post_id, '_hajz_doctor_id', $doctor_id );
	update_post_meta( $post_id, '_hajz_date', $date );
	update_post_meta( $post_id, '_hajz_time', $time );
	update_post_meta( $post_id, '_hajz_notes', $notes );
	update_post_meta( $post_id, '_hajz_ref', $ref );
	update_post_meta( $post_id, '_hajz_status', 'pending' );

	wp_safe_redirect( add_query_arg( array( 'booking' => 'success', 'ref' => $ref ), $redirect ) );
	exit;
}
add_action( 'admin_post_hajz_booking_submit', 'hajz_pro_handle_booking_submit' );
add_action( 'admin_post_nopriv_hajz_booking_submit', 'hajz_pro_handle_booking_submit' );

/* ============================================================
   9) صفحة خيارات القالب (Theme Options) + تثبيت المحتوى التجريبي
   ============================================================ */
function hajz_pro_options_page() {
	add_theme_page(
		__( 'خيارات حجز برو', 'hajz-pro' ),
		__( 'خيارات حجز برو', 'hajz-pro' ),
		'manage_options',
		'hajz-pro-options',
		'hajz_pro_options_page_html'
	);
}
add_action( 'admin_menu', 'hajz_pro_options_page' );

/** إنشاء صفحة إن لم تكن موجودة، وإرجاع معرّفها. */
function hajz_pro_ensure_page( $slug, $title, $content, $template = '' ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		return (int) $existing->ID;
	}
	$id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
		'post_status'  => 'publish',
	) );
	if ( $template && $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

/** تثبيت المحتوى التجريبي بضغطة واحدة — يعمل مرة واحدة فقط. */
function hajz_pro_install_demo_content() {
	if ( get_option( 'hajz_pro_demo_installed' ) ) {
		return false;
	}
	// الصفحات الأساسية.
	$home_id = hajz_pro_ensure_page( 'home', 'الرئيسية', 'مرحباً بك في عيادة الشفاء — احجز موعدك الطبي بسهولة وفي دقائق.' );
	hajz_pro_ensure_page( 'services', 'الخدمات', 'تعرف على خدماتنا الطبية الشاملة وأسعارها.' );
	hajz_pro_ensure_page( 'doctors', 'الأطباء', 'تعرف على فريقنا الطبي وخبراته.' );
	hajz_pro_ensure_page( 'booking', 'الحجز', 'احجز موعدك الطبي في خطوات بسيطة.', 'page-booking.php' );
	hajz_pro_ensure_page( 'contact', 'اتصل بنا', 'يسعدنا تواصلك معنا في أي وقت. راسلنا عبر واتساب أو البريد الإلكتروني وسنرد عليك سريعاً.' );

	// تعيين الصفحة الرئيسية.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );

	// التخصصات.
	$specialties = array( 'طب الأسنان', 'طب الأطفال', 'الجلدية', 'العيون', 'الباطنية', 'العلاج الطبيعي' );
	$term_ids = array();
	foreach ( $specialties as $name ) {
		$term = term_exists( $name, 'specialty' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'specialty' );
		}
		if ( $term && ! is_wp_error( $term ) ) {
			$term_ids[ $name ] = (int) $term['term_id'];
		}
	}

	// الخدمات الست.
	$services = array(
		array( 'كشف عام', 'فحص طبي شامل مع قياس العلامات الحيوية ومراجعة التاريخ المرضي وخطة علاج واضحة.', 'الباطنية', 30, 200 ),
		array( 'تنظيف الأسنان', 'تنظيف وتلميع الأسنان وإزالة الجير مع فحص شامل للثة والأسنان.', 'طب الأسنان', 45, 350 ),
		array( 'متابعة الأطفال', 'متابعة نمو الطفل وتطعيماته وصحته العامة مع إرشادات التغذية للأهل.', 'طب الأطفال', 30, 250 ),
		array( 'فحص النظر', 'فحص شامل للنظر وقياس حدة الإبصار وكشف مبكر لأمراض العيون.', 'العيون', 30, 300 ),
		array( 'جلسة علاج طبيعي', 'جلسة تأهيل وعلاج طبيعي لآلام الظهر والمفاصل والإصابات الرياضية.', 'العلاج الطبيعي', 45, 300 ),
		array( 'استشارة جلدية', 'تشخيص وعلاج مشاكل البشرة والشعر مع خطة عناية مخصصة.', 'الجلدية', 30, 300 ),
	);
	foreach ( $services as $svc ) {
		$id = wp_insert_post( array(
			'post_type'    => 'service',
			'post_title'   => $svc[0],
			'post_content' => $svc[1],
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_hajz_duration', $svc[3] );
			update_post_meta( $id, '_hajz_price', $svc[4] );
			if ( isset( $term_ids[ $svc[2] ] ) ) {
				wp_set_post_terms( $id, array( $term_ids[ $svc[2] ] ), 'specialty' );
			}
		}
	}

	// الأطباء الأربعة.
	$doctors = array(
		array( 'د. أحمد الشريف', 'استشاري الباطنية والقلب، خبرة واسعة في تشخيص وعلاج أمراض الباطنية ومتابعة مرضى الضغط والسكر.', 'استشاري الباطنية', 'السبت – الخميس', 15, 'الباطنية' ),
		array( 'د. سارة محمود', 'أخصائية طب الأسنان، تهتم بصحة الفم والأسنان للأطفال والكبار بأسلوب هادئ ومطمئن.', 'أخصائية طب الأسنان', 'السبت – الخميس', 10, 'طب الأسنان' ),
		array( 'د. محمد حسن', 'أخصائي طب الأطفال وحديثي الولادة، متابعة دقيقة لنمو الأطفال وتطعيماتهم.', 'أخصائي طب الأطفال', 'السبت – الخميس', 12, 'طب الأطفال' ),
		array( 'د. منى علي', 'أخصائية الجلدية والتجميل، علاج مشاكل البشرة والشعر بخطط عناية مخصصة لكل حالة.', 'أخصائية الجلدية', 'السبت – الخميس', 8, 'الجلدية' ),
	);
	foreach ( $doctors as $doc ) {
		$id = wp_insert_post( array(
			'post_type'    => 'doctor',
			'post_title'   => $doc[0],
			'post_content' => $doc[1],
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_hajz_doctor_specialty', $doc[2] );
			update_post_meta( $id, '_hajz_working_days', $doc[3] );
			update_post_meta( $id, '_hajz_experience', $doc[4] );
			if ( isset( $term_ids[ $doc[5] ] ) ) {
				wp_set_post_terms( $id, array( $term_ids[ $doc[5] ] ), 'specialty' );
			}
		}
	}

	// 4 مقالات للمدونة.
	$posts = array(
		array( 'متى يجب أن تزور الطبيب؟ علامات لا تتجاهلها', 'ألم مستمر، حمى لا تنخفض، ضيق في التنفس، أو إرهاق غير مبرر — كلها علامات تستدعي زيارة الطبيب دون تأجيل. الوقاية خير من العلاج، والكشف المبكر يختصر طريق الشفاء.' ),
		array( 'كيف تحافظ على صحة أسنانك؟ 5 عادات يومية', 'تنظيف الأسنان مرتين يومياً، استخدام خيط الأسنان، تقليل السكريات، وزيارة طبيب الأسنان كل ستة أشهر — عادات بسيطة تحمي ابتسامتك لسنوات.' ),
		array( 'تغذية طفلك في السنوات الأولى: دليل مبسط', 'الرضاعة الطبيعية، ثم إدخال الأطعمة تدريجياً، والتنويع بين الخضار والبروتين — أساس نمو صحي لطفلك. استشر طبيب الأطفال قبل أي تغيير في نظامه الغذائي.' ),
		array( 'الوقاية من أمراض الشتاء: نصائح عملية', 'غسل اليدين بانتظام، التهوية الجيدة، النوم الكافي، وشرب السوائل — خطوات بسيطة تقلل فرص الإصابة بنزلات البرد والإنفلونزا.' ),
	);
	foreach ( $posts as $p ) {
		wp_insert_post( array(
			'post_type'    => 'post',
			'post_title'   => $p[0],
			'post_content' => $p[1],
			'post_status'  => 'publish',
		) );
	}

	// قائمة رئيسية.
	$menu_name = 'القائمة الرئيسية';
	$menu = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		$pages = array( 'home' => 'الرئيسية', 'services' => 'الخدمات', 'doctors' => 'الأطباء', 'booking' => 'الحجز', 'contact' => 'اتصل بنا' );
		foreach ( $pages as $slug => $label ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => $label,
					'menu-item-object-id' => $page->ID,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
		}
		$locations = get_theme_mod( 'nav_menu_locations' );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'hajz_pro_demo_installed', 1 );
	return true;
}

function hajz_pro_options_page_html() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// معالجة زر التثبيت.
	if ( isset( $_POST['hajz_install_demo'] ) && check_admin_referer( 'hajz_pro_install_demo' ) ) {
		$done = hajz_pro_install_demo_content();
		if ( $done ) {
			echo '<div class="notice notice-success"><p>' . esc_html__( 'تم تثبيت المحتوى التجريبي بنجاح: الصفحات والخدمات والأطباء والمقالات والقائمة الرئيسية.', 'hajz-pro' ) . '</p></div>';
		} else {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'المحتوى التجريبي مثبَّت بالفعل من قبل — لن يتم تكراره.', 'hajz-pro' ) . '</p></div>';
		}
	}
	$installed = (bool) get_option( 'hajz_pro_demo_installed' );
	$counts = array(
		'services'     => wp_count_posts( 'service' )->publish,
		'doctors'      => wp_count_posts( 'doctor' )->publish,
		'appointments' => wp_count_posts( 'appointment' )->publish,
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'خيارات حجز برو', 'hajz-pro' ); ?></h1>
		<p><?php esc_html_e( 'قالب عيادة ومركز طبي مع نظام حجز مواعيد. من هنا تثبّت المحتوى التجريبي وتدير أهم الإعدادات.', 'hajz-pro' ); ?></p>

		<div class="hajz-admin-box">
			<h2><?php esc_html_e( 'المحتوى التجريبي', 'hajz-pro' ); ?></h2>
			<p><?php esc_html_e( 'زر واحد ينشئ كل شيء: صفحات (الرئيسية، الخدمات، الأطباء، الحجز، اتصل بنا)، 6 خدمات طبية، 4 أطباء، 4 مقالات، وقائمة رئيسية — ويعيّن الصفحة الرئيسية. يعمل مرة واحدة فقط، ولن يكرر المحتوى.', 'hajz-pro' ); ?></p>
			<?php if ( $installed ) : ?>
				<p><strong><?php esc_html_e( 'الحالة: المحتوى التجريبي مثبَّت.', 'hajz-pro' ); ?></strong></p>
			<?php else : ?>
				<form method="post">
					<?php wp_nonce_field( 'hajz_pro_install_demo' ); ?>
					<button type="submit" name="hajz_install_demo" class="button button-primary button-large"><?php esc_html_e( 'تثبيت المحتوى التجريبي', 'hajz-pro' ); ?></button>
				</form>
			<?php endif; ?>
			<h3><?php esc_html_e( 'أو استورد ملف demo-content.xml يدوياً', 'hajz-pro' ); ?></h3>
			<ol>
				<li><?php esc_html_e( 'من لوحة التحكم: أدوات ← استيراد ← ووردبريس (ثبّت الإضافة إن طُلب منك).', 'hajz-pro' ); ?></li>
				<li><?php esc_html_e( 'اختر ملف demo-content.xml من مجلد القالب، ثم اضغط «رفع الملف واستيراده».', 'hajz-pro' ); ?></li>
				<li><?php esc_html_e( 'فعّل خيار استيراد المرفقات إن وُجد، ثم اضغط «تنفيذ».', 'hajz-pro' ); ?></li>
				<li><?php esc_html_e( 'بعد الاستيراد: المظهر ← القوائم، وعيّن القائمة المستوردة كموقع «القائمة الرئيسية».', 'hajz-pro' ); ?></li>
			</ol>
		</div>

		<div class="hajz-admin-box">
			<h2><?php esc_html_e( 'إعدادات سريعة', 'hajz-pro' ); ?></h2>
			<table class="form-table">
				<tr><th scope="row"><?php esc_html_e( 'الخدمات المنشورة', 'hajz-pro' ); ?></th><td><?php echo esc_html( $counts['services'] ); ?> — <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=service' ) ); ?>"><?php esc_html_e( 'إدارة الخدمات', 'hajz-pro' ); ?></a></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'الأطباء', 'hajz-pro' ); ?></th><td><?php echo esc_html( $counts['doctors'] ); ?> — <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=doctor' ) ); ?>"><?php esc_html_e( 'إدارة الأطباء', 'hajz-pro' ); ?></a></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'إجمالي الحجوزات', 'hajz-pro' ); ?></th><td><?php echo esc_html( $counts['appointments'] ); ?> — <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=appointment' ) ); ?>"><?php esc_html_e( 'إدارة الحجوزات', 'hajz-pro' ); ?></a></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'ساعات العمل', 'hajz-pro' ); ?></th><td><?php echo esc_html( get_theme_mod( 'hajz_working_hours', '' ) ); ?></td></tr>
			</table>
			<p>
				<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'فتح المخصِّص (الألوان والنصوص والأقسام)', 'hajz-pro' ); ?></a>
				<a class="button" href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"><?php esc_html_e( 'عرض الخدمات', 'hajz-pro' ); ?></a>
				<a class="button" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'عرض صفحة الحجز', 'hajz-pro' ); ?></a>
			</p>
			<p><strong><?php esc_html_e( 'ملاحظة:', 'hajz-pro' ); ?></strong> <?php esc_html_e( 'المواعيد في نموذج الحجز من 9:00 صباحاً حتى 9:00 مساءً كل 30 دقيقة، مع استراحة غداء من 1:00 إلى 2:00 ظهراً. المواعيد المحجوزة لنفس الطبيب والتاريخ تُعطَّل تلقائياً.', 'hajz-pro' ); ?></p>
		</div>

		<div class="hajz-admin-box">
			<h2><?php esc_html_e( 'تواصل مع المطوّر', 'hajz-pro' ); ?></h2>
			<p><strong>Hisham Ramadan</strong></p>
			<ul>
				<li><?php esc_html_e( 'واتساب:', 'hajz-pro' ); ?> <a href="https://wa.me/201002204213" target="_blank" rel="noopener">https://wa.me/201002204213</a></li>
				<li><?php esc_html_e( 'لينكدإن:', 'hajz-pro' ); ?> <a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">https://linkedin.com/in/hishamrmadan</a></li>
				<li><?php esc_html_e( 'البريد:', 'hajz-pro' ); ?> <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
				<li><?php esc_html_e( 'الموقع:', 'hajz-pro' ); ?> <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">https://hisham-6wn.pages.dev</a></li>
				<li><?php esc_html_e( 'يوتيوب:', 'hajz-pro' ); ?> <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">https://www.youtube.com/@leshkedha</a> — <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">https://www.youtube.com/@AlQissaAlKamilaTV</a></li>
			</ul>
		</div>
	</div>
	<?php
}

/* ============================================================
   10) ودجت لوحة التحكم
   ============================================================ */
function hajz_pro_dashboard_widget() {
	wp_add_dashboard_widget( 'hajz_pro_dashboard', __( 'حجز برو — نظرة سريعة', 'hajz-pro' ), 'hajz_pro_dashboard_widget_html' );
}
add_action( 'wp_dashboard_setup', 'hajz_pro_dashboard_widget' );

function hajz_pro_dashboard_widget_html() {
	$today = current_time( 'Y-m-d' );
	$today_ids = get_posts( array(
		'post_type'      => 'appointment',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'meta_key'       => '_hajz_date',
		'meta_value'     => $today,
		'fields'         => 'ids',
	) );
	$today_count = 0;
	foreach ( $today_ids as $id ) {
		if ( 'cancelled' !== get_post_meta( $id, '_hajz_status', true ) ) {
			$today_count++;
		}
	}
	$services     = (int) wp_count_posts( 'service' )->publish;
	$doctors      = (int) wp_count_posts( 'doctor' )->publish;
	$appointments = (int) wp_count_posts( 'appointment' )->publish;
	?>
	<p><strong><?php esc_html_e( 'أهلاً بك في حجز برو!', 'hajz-pro' ); ?></strong> <?php esc_html_e( 'قالب العيادة مع نظام حجز المواعيد جاهز للعمل.', 'hajz-pro' ); ?></p>
	<ul>
		<li><?php /* translators: %d: number of appointments today */ printf( esc_html__( 'حجوزات اليوم: %d', 'hajz-pro' ), $today_count ); ?></li>
		<li><?php /* translators: %d: number of services */ printf( esc_html__( 'الخدمات: %d', 'hajz-pro' ), $services ); ?></li>
		<li><?php /* translators: %d: number of doctors */ printf( esc_html__( 'الأطباء: %d', 'hajz-pro' ), $doctors ); ?></li>
		<li><?php /* translators: %d: total appointments */ printf( esc_html__( 'إجمالي الحجوزات: %d', 'hajz-pro' ), $appointments ); ?></li>
	</ul>
	<p>
		<a class="button button-primary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=appointment' ) ); ?>"><?php esc_html_e( 'عرض الحجوزات', 'hajz-pro' ); ?></a>
		<a class="button" href="<?php echo esc_url( admin_url( 'themes.php?page=hajz-pro-options' ) ); ?>"><?php esc_html_e( 'خيارات القالب', 'hajz-pro' ); ?></a>
		<a class="button" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'صفحة الحجز', 'hajz-pro' ); ?></a>
	</p>
	<hr>
	<p><strong>Hisham Ramadan</strong><br>
		<a href="https://wa.me/201002204213" target="_blank" rel="noopener"><?php esc_html_e( 'واتساب', 'hajz-pro' ); ?></a> ·
		<a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener"><?php esc_html_e( 'لينكدإن', 'hajz-pro' ); ?></a> ·
		<a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a><br>
		<a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">https://hisham-6wn.pages.dev</a><br>
		<a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener"><?php esc_html_e( 'يوتيوب: ليش كذا؟', 'hajz-pro' ); ?></a> ·
		<a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener"><?php esc_html_e( 'القصة الكاملة', 'hajz-pro' ); ?></a>
	</p>
	<?php
}

/* ============================================================
   11) تعديلات صغيرة: طول المقتطف + إعادة توجيه صفحة الحجز
   ============================================================ */
function hajz_pro_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'hajz_pro_excerpt_length' );

/* إعادة كتابة الروابط عند تفعيل القالب. */
function hajz_pro_after_switch_theme() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hajz_pro_after_switch_theme' );
