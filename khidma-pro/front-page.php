<?php
/**
 * Khidma Pro — front-page.php
 * Hero, trusted-by, services (CPT + filter), process, pricing
 * (CPT + monthly/yearly toggle), team, testimonials, FAQ,
 * quote form, latest blog, contact CTA.
 *
 * @package Khidma_Pro
 */

get_header();

$show_services     = get_theme_mod( 'khidma_show_services', true );
$show_pricing      = get_theme_mod( 'khidma_show_pricing', true );
$show_team         = get_theme_mod( 'khidma_show_team', true );
$show_process      = get_theme_mod( 'khidma_show_process', true );
$show_testimonials = get_theme_mod( 'khidma_show_testimonials', true );
$show_faq          = get_theme_mod( 'khidma_show_faq', true );
$show_blog         = get_theme_mod( 'khidma_show_blog', true );
?>

<!-- ============ HERO ============ -->
<section class="hero">
	<div class="container hero-inner">
		<div class="reveal visible">
			<h1><?php echo esc_html( get_theme_mod( 'khidma_hero_title', 'نبني حضورك الرقمي.. ونحوّل الزوار إلى عملاء' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( get_theme_mod( 'khidma_hero_text', 'شركة خدمات رقمية تقدّم تصميم المواقع، التسويق، وإدارة المحتوى بجودة احترافية وأسعار واضحة.' ) ); ?></p>
			<div class="hero-actions">
				<a class="btn btn-white" href="<?php echo esc_url( get_theme_mod( 'khidma_hero_button_url', '#quote' ) ); ?>"><?php echo esc_html( get_theme_mod( 'khidma_hero_button_text', 'اطلب عرض سعر' ) ); ?></a>
				<a class="btn btn-outline" style="border-color:#fff;color:#fff;" href="<?php echo esc_url( get_theme_mod( 'khidma_hero_secondary_url', '#services' ) ); ?>"><?php echo esc_html( get_theme_mod( 'khidma_hero_secondary_text', 'تصفّح خدماتنا' ) ); ?></a>
			</div>
			<div class="hero-stats">
				<div class="hero-stat"><strong><span class="counter" data-target="120" data-suffix="+">0</span></strong><span>مشروع منجز</span></div>
				<div class="hero-stat"><strong><span class="counter" data-target="85" data-suffix="+">0</span></strong><span>عميل سعيد</span></div>
				<div class="hero-stat"><strong><span class="counter" data-target="7" data-suffix="">0</span></strong><span>سنوات خبرة</span></div>
			</div>
		</div>
		<div class="hero-card reveal visible">
			<h3>لماذا يختارنا العملاء؟</h3>
			<p>نعمل بشفافية كاملة: خطة واضحة، جدول زمني محدد، وتقارير دورية.</p>
			<ul>
				<li>أسعار واضحة بدون تكاليف خفية</li>
				<li>تسليم في الموعد المتفق عليه</li>
				<li>دعم فني بعد الإطلاق</li>
				<li>فريق واحد لكل مشروعك</li>
			</ul>
			<p style="margin-top:18px;"><a class="btn btn-accent" href="#quote">ابدأ مشروعك الآن</a></p>
		</div>
	</div>
</section>

<!-- ============ TRUSTED BY ============ -->
<section class="trusted">
	<div class="container trusted-inner">
		<span class="label">يثق بنا عملاء من قطاعات مختلفة:</span>
		<span class="brand">متجر النخبة</span>
		<span class="brand">عيادات الشفاء</span>
		<span class="brand">مطاعم المذاق</span>
		<span class="brand">أكاديمية المعرفة</span>
		<span class="brand">شركة البناء الحديث</span>
	</div>
</section>

<?php if ( $show_services ) : ?>
<!-- ============ SERVICES ============ -->
<section id="services" class="section">
	<div class="container">
		<span class="section-kicker">خدماتنا</span>
		<h2 class="section-title">خدمات رقمية متكاملة لنمو مشروعك</h2>
		<p class="section-sub">اختر الخدمة المناسبة، أو اطلب عرض سعر مخصّص يجمع أكثر من خدمة في باقة واحدة.</p>

		<?php
		$terms = get_terms( array(
			'taxonomy'   => 'service_category',
			'hide_empty' => true,
		) );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
			?>
			<div class="filter-bar" role="group" aria-label="تصفية الخدمات">
				<button type="button" class="filter-btn active" data-filter="all">الكل</button>
				<?php foreach ( $terms as $term ) : ?>
					<button type="button" class="filter-btn" data-filter="cat-<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="grid grid-3">
			<?php
			$services = new WP_Query( array(
				'post_type'      => 'service',
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			) );
			if ( $services->have_posts() ) :
				while ( $services->have_posts() ) :
					$services->the_post();
					$icon     = get_post_meta( get_the_ID(), '_khidma_service_icon', true );
					$short    = get_post_meta( get_the_ID(), '_khidma_service_short', true );
					$price    = get_post_meta( get_the_ID(), '_khidma_service_price', true );
					$featured = get_post_meta( get_the_ID(), '_khidma_service_featured', true );
					$cats     = get_the_terms( get_the_ID(), 'service_category' );
					$cat_slugs = array();
					if ( $cats && ! is_wp_error( $cats ) ) {
						foreach ( $cats as $cat ) {
							$cat_slugs[] = 'cat-' . $cat->slug;
						}
					}
					?>
					<article class="card service-card service-item reveal" data-cats="<?php echo esc_attr( implode( ' ', $cat_slugs ) ); ?>">
						<?php if ( '1' === $featured ) : ?><span class="badge-featured">خدمة مميزة</span><?php endif; ?>
						<div class="service-icon"><?php echo esc_html( $icon ? $icon : '⚙️' ); ?></div>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( $short ? $short : wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						<?php if ( $price ) : ?>
							<p class="service-price">يبدأ من <?php echo esc_html( number_format_i18n( (int) $price ) ); ?> جنيه <small>/ للمشروع</small></p>
						<?php endif; ?>
						<p><a href="<?php the_permalink(); ?>">اعرف المزيد ←</a></p>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p>لا توجد خدمات منشورة بعد. أضف خدماتك من لوحة التحكم ← الخدمات، أو ثبّت المحتوى التجريبي من خيارات القالب.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $show_process ) : ?>
<!-- ============ PROCESS ============ -->
<section class="section section-alt">
	<div class="container">
		<span class="section-kicker">كيف نعمل؟</span>
		<h2 class="section-title">خطوات واضحة من الفكرة إلى الإطلاق</h2>
		<p class="section-sub">أربع خطوات بسيطة، تعرف في كل منها ماذا يحدث ومتى.</p>
		<div class="grid grid-4 process-steps">
			<div class="card process-step reveal">
				<h3>الاستشارة</h3>
				<p>نستمع لاحتياجك وأهدافك، ونفهم جمهورك ومنافسيك قبل أي اقتراح.</p>
			</div>
			<div class="card process-step reveal">
				<h3>الخطة والعرض</h3>
				<p>نرسل لك خطة عمل وسعراً واضحاً وجدولاً زمنياً محدداً — بدون مفاجآت.</p>
			</div>
			<div class="card process-step reveal">
				<h3>التنفيذ</h3>
				<p>ننفّذ العمل على مراحل، ونرسل لك نماذج للمراجعة في كل مرحلة.</p>
			</div>
			<div class="card process-step reveal">
				<h3>الإطلاق والدعم</h3>
				<p>نطلق مشروعك، ونبقى معك بالدعم والمتابعة بعد الإطلاق.</p>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $show_pricing ) : ?>
<!-- ============ PRICING ============ -->
<section id="pricing" class="section">
	<div class="container">
		<span class="section-kicker">باقات الأسعار</span>
		<h2 class="section-title">اختر الباقة المناسبة لمشروعك</h2>
		<p class="section-sub">أسعار واضحة بالجنيه المصري، ويمكنك الترقية أو طلب باقة مخصّصة في أي وقت.</p>

		<div class="billing-toggle">
			<span class="billing-label-monthly">شهري</span>
			<button type="button" class="toggle-switch" aria-pressed="false" aria-label="التبديل بين الدفع الشهري والسنوي"></button>
			<span class="billing-label-yearly" style="opacity:0.5;">سنوي (وفّر 20%)</span>
		</div>

		<div class="grid grid-3">
			<?php
			$plans = new WP_Query( array(
				'post_type'      => 'pricing_plan',
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			) );
			if ( $plans->have_posts() ) :
				while ( $plans->have_posts() ) :
					$plans->the_post();
					$price    = (int) get_post_meta( get_the_ID(), '_khidma_plan_price', true );
					$period   = get_post_meta( get_the_ID(), '_khidma_plan_period', true );
					$features = get_post_meta( get_the_ID(), '_khidma_plan_features', true );
					$popular  = get_post_meta( get_the_ID(), '_khidma_plan_popular', true );
					$cta_text = get_post_meta( get_the_ID(), '_khidma_plan_cta_text', true );
					$cta_url  = get_post_meta( get_the_ID(), '_khidma_plan_cta_url', true );
					$yearly_price = $price ? (int) round( $price * 12 * 0.8 ) : 0;
					$period_label = ( 'yearly' === $period ) ? 'سنوياً' : ( ( 'once' === $period ) ? 'مرة واحدة' : 'شهرياً' );
					?>
					<article class="card pricing-card reveal <?php echo ( '1' === $popular ) ? 'popular' : ''; ?>">
						<?php if ( '1' === $popular ) : ?><span class="popular-ribbon">الأكثر طلباً</span><?php endif; ?>
						<h3><?php the_title(); ?></h3>
						<?php if ( $price ) : ?>
							<p class="price-amount">
								<span class="price-monthly"><?php echo esc_html( number_format_i18n( $price ) ); ?> <small>جنيه</small></span>
								<span class="price-yearly" style="display:none;"><?php echo esc_html( number_format_i18n( $yearly_price ) ); ?> <small>جنيه</small></span>
							</p>
							<p class="price-period" data-monthly="شهرياً" data-yearly="سنوياً"><?php echo esc_html( $period_label ); ?></p>
						<?php endif; ?>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
						<?php if ( $features ) : ?>
							<ul class="pricing-features">
								<?php
								$lines = array_filter( array_map( 'trim', explode( "\n", $features ) ) );
								foreach ( $lines as $line ) {
									echo '<li>' . esc_html( $line ) . '</li>';
								}
								?>
							</ul>
						<?php endif; ?>
						<a class="btn <?php echo ( '1' === $popular ) ? 'btn-primary' : 'btn-outline'; ?> btn-block" href="<?php echo esc_url( $cta_url ? $cta_url : '#quote' ); ?>"><?php echo esc_html( $cta_text ? $cta_text : 'اختر هذه الباقة' ); ?></a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p>لا توجد باقات منشورة بعد. أضف باقاتك من لوحة التحكم ← باقات الأسعار، أو ثبّت المحتوى التجريبي من خيارات القالب.</p>
			<?php endif; ?>
		</div>
		<p style="text-align:center;margin-top:24px;">تحتاج شيئاً مختلفاً؟ <a href="#quote"><strong>اطلب عرض سعر مخصّص</strong></a></p>
	</div>
</section>
<?php endif; ?>

<?php if ( $show_team ) : ?>
<!-- ============ TEAM ============ -->
<section class="section section-alt">
	<div class="container">
		<span class="section-kicker">فريق العمل</span>
		<h2 class="section-title">تعرّف على الفريق الذي يعمل على مشروعك</h2>
		<p class="section-sub">فريق صغير متعدد التخصصات، يعرف كل عضو فيه مشروعك بالاسم.</p>
		<div class="grid grid-4">
			<?php
			$team = new WP_Query( array(
				'post_type'      => 'team_member',
				'posts_per_page' => -1,
				'post_status'    => 'publish',
			) );
			if ( $team->have_posts() ) :
				while ( $team->have_posts() ) :
					$team->the_post();
					$role     = get_post_meta( get_the_ID(), '_khidma_team_role', true );
					$linkedin = get_post_meta( get_the_ID(), '_khidma_team_linkedin', true );
					$initial  = mb_substr( get_the_title(), 0, 1, 'UTF-8' );
					?>
					<article class="card team-card reveal">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'khidma-team', array( 'class' => 'team-photo' ) ); ?>
						<?php else : ?>
							<div class="team-photo-placeholder" aria-hidden="true"><?php echo esc_html( $initial ); ?></div>
						<?php endif; ?>
						<h3><?php the_title(); ?></h3>
						<?php if ( $role ) : ?><p class="team-role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
						<?php if ( $linkedin ) : ?>
							<p><a class="team-linkedin" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener">لينكدإن ←</a></p>
						<?php endif; ?>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p>لا يوجد أعضاء فريق منشورون بعد. أضفهم من لوحة التحكم ← فريق العمل، أو ثبّت المحتوى التجريبي من خيارات القالب.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $show_testimonials ) : ?>
<!-- ============ TESTIMONIALS ============ -->
<section class="section">
	<div class="container">
		<span class="section-kicker">آراء عملائنا</span>
		<h2 class="section-title">ماذا يقول عملاؤنا عنا؟</h2>
		<div class="testimonial-slider reveal">
			<div class="testimonial-slide active">
				<p class="stars" aria-label="5 من 5">★★★★★</p>
				<blockquote>«تعاملنا مع الفريق في تصميم موقعنا الجديد، وكانت التجربة واضحة من أول يوم: خطة، مواعيد، وتواصل مستمر حتى الإطلاق.»</blockquote>
				<cite>— صاحب متجر إلكتروني</cite>
			</div>
			<div class="testimonial-slide">
				<p class="stars" aria-label="5 من 5">★★★★★</p>
				<blockquote>«بعد ثلاثة أشهر من إدارة حملاتنا، تضاعفت طلبات التواصل من الموقع، والتقارير الشهرية كانت تشرح كل جنيه أين ذهب.»</blockquote>
				<cite>— مديرة عيادات</cite>
			</div>
			<div class="testimonial-slide">
				<p class="stars" aria-label="5 من 5">★★★★★</p>
				<blockquote>«أكثر ما أعجبني هو الصدق في التوقعات: قالوا لنا ماذا سيحدث ومتى، والتزموا به. أنصح بهم أي صاحب مشروع جاد.»</blockquote>
				<cite>— صاحب مطعم</cite>
			</div>
			<div class="slider-nav">
				<button type="button" class="slider-arrow prev" aria-label="السابق">‹</button>
				<button type="button" class="slider-dot active" aria-label="الرأي الأول"></button>
				<button type="button" class="slider-dot" aria-label="الرأي الثاني"></button>
				<button type="button" class="slider-dot" aria-label="الرأي الثالث"></button>
				<button type="button" class="slider-arrow next" aria-label="التالي">›</button>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $show_faq ) : ?>
<!-- ============ FAQ ============ -->
<section class="section section-alt">
	<div class="container">
		<span class="section-kicker">الأسئلة الشائعة</span>
		<h2 class="section-title">أسئلة تتكرر قبل بدء أي مشروع</h2>
		<div class="faq-list">
			<div class="faq-item">
				<button type="button" class="faq-question" aria-expanded="false">كم يستغرق تنفيذ موقع إلكتروني؟</button>
				<div class="faq-answer"><p>الموقع التعريفي يستغرق عادة من أسبوعين إلى ثلاثة أسابيع، والمتجر الإلكتروني من أربعة إلى ستة أسابيع، حسب حجم المحتوى والمتطلبات. نحدد الموعد النهائي في العرض قبل البدء.</p></div>
			</div>
			<div class="faq-item">
				<button type="button" class="faq-question" aria-expanded="false">هل الأسعار تشمل الاستضافة والنطاق؟</button>
				<div class="faq-answer"><p>أسعار الباقات تشمل التصميم والتطوير والإطلاق. الاستضافة والنطاق لهما تكلفة سنوية منفصلة نوضحها لك في العرض، ويمكننا إدارتها نيابة عنك إن رغبت.</p></div>
			</div>
			<div class="faq-item">
				<button type="button" class="faq-question" aria-expanded="false">هل أستطيع تعديل موقعي بنفسي بعد التسليم؟</button>
				<div class="faq-answer"><p>نعم. نسلّمك لوحة تحكم سهلة، مع شرح مصوّر لتعديل النصوص والصور وإضافة المقالات، ونبقى متاحين للدعم عند الحاجة.</p></div>
			</div>
			<div class="faq-item">
				<button type="button" class="faq-question" aria-expanded="false">كيف تتم المحاسبة والدفع؟</button>
				<div class="faq-answer"><p>ندفع على مراحل مرتبطة بالتسليم: دفعة عند الاتفاق، ودفعة عند اعتماد التصميم، والباقي عند الإطلاق. كل مرحلة موثقة في العرض المكتوب.</p></div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ============ QUOTE FORM ============ -->
<section id="quote" class="section">
	<div class="container">
		<span class="section-kicker">اطلب عرض سعر</span>
		<h2 class="section-title">أخبرنا عن مشروعك</h2>
		<p class="section-sub">املأ النموذج، وسنرد عليك بعرض سعر واضح خلال يوم عمل واحد.</p>
		<?php echo do_shortcode( '[khidma_quote_form]' ); ?>
	</div>
</section>

<?php if ( $show_blog ) : ?>
<!-- ============ LATEST BLOG ============ -->
<section class="section section-alt">
	<div class="container">
		<span class="section-kicker">المدونة</span>
		<h2 class="section-title">أحدث المقالات</h2>
		<p class="section-sub">نصائح عملية في التسويق والمواقع والتجارة الإلكترونية.</p>
		<div class="grid grid-3">
			<?php
			$latest = new WP_Query( array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'post_status'    => 'publish',
			) );
			if ( $latest->have_posts() ) :
				while ( $latest->have_posts() ) :
					$latest->the_post();
					?>
					<article class="card post-card reveal">
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'khidma-card' ); ?></a>
						<?php endif; ?>
						<div class="post-card-body">
							<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> — <?php the_category( '، ' ); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<p><a class="read-more" href="<?php the_permalink(); ?>">اقرأ المقال ←</a></p>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p>لا توجد مقالات منشورة بعد. أضف مقالاتك من لوحة التحكم ← المقالات، أو ثبّت المحتوى التجريبي من خيارات القالب.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ============ CONTACT CTA ============ -->
<section class="section cta-band">
	<div class="container">
		<h2>جاهز تبدأ مشروعك؟</h2>
		<p>تواصل معنا اليوم، ودعنا نحوّل فكرتك إلى حضور رقمي حقيقي.</p>
		<a class="btn btn-white" href="#quote">اطلب عرض سعر مجاني</a>
		<a class="btn btn-outline" style="border-color:#fff;color:#fff;" href="https://wa.me/201002204213" target="_blank" rel="noopener">راسلنا واتساب</a>
	</div>
</section>

<?php
get_footer();
