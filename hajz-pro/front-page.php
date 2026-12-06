<?php
/**
 * Front Page — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">

	<!-- Hero + بطاقة حجز سريع -->
	<section class="hero">
		<div class="container hero-grid">
			<div class="hero-text">
				<h1><?php echo esc_html( get_theme_mod( 'hajz_hero_title', 'احجز موعدك الطبي بسهولة وفي دقائق' ) ); ?></h1>
				<p class="lead"><?php echo esc_html( get_theme_mod( 'hajz_hero_text', 'فريق طبي متميز، خدمات شاملة، وحجز إلكتروني سريع بدون انتظار. اختر الخدمة والطبيب والوقت المناسب لك.' ) ); ?></p>
				<div class="hero-actions">
					<a class="btn" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php echo esc_html( get_theme_mod( 'hajz_hero_button', 'احجز موعدك الآن' ) ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"><?php esc_html_e( 'تصفح الخدمات', 'hajz-pro' ); ?></a>
				</div>
				<ul class="hero-features">
					<li><?php esc_html_e( 'حجز إلكتروني في أقل من دقيقة', 'hajz-pro' ); ?></li>
					<li><?php esc_html_e( 'أطباء بخبرة طويلة', 'hajz-pro' ); ?></li>
					<li><?php esc_html_e( 'أسعار واضحة بالجنيه المصري', 'hajz-pro' ); ?></li>
				</ul>
			</div>
			<div class="hero-card">
				<h2><?php esc_html_e( 'حجز سريع', 'hajz-pro' ); ?></h2>
				<?php if ( function_exists( 'hajz_pro_booking_form' ) ) { hajz_pro_booking_form(); } ?>
			</div>
		</div>
	</section>

	<!-- الخدمات -->
	<?php if ( get_theme_mod( 'hajz_show_services', true ) ) : ?>
	<section class="section" id="services">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'خدماتنا', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'خدمات طبية شاملة تحت سقف واحد', 'hajz-pro' ); ?></h2>
				<p><?php esc_html_e( 'اختر الخدمة المناسبة لك، واعرف مدتها وسعرها بوضوح قبل الحجز.', 'hajz-pro' ); ?></p>
			</div>
			<?php
			$services = new WP_Query( array(
				'post_type'      => 'service',
				'posts_per_page' => 6,
				'meta_key'       => '_hajz_featured',
				'orderby'        => array( 'meta_value' => 'DESC', 'title' => 'ASC' ),
			) );
			?>
			<?php if ( $services->have_posts() ) : ?>
				<div class="cards-grid">
					<?php while ( $services->have_posts() ) : $services->the_post(); ?>
						<?php
						$price    = get_post_meta( get_the_ID(), '_hajz_price', true );
						$duration = get_post_meta( get_the_ID(), '_hajz_duration', true );
						$featured = get_post_meta( get_the_ID(), '_hajz_featured', true );
						?>
						<article class="card">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-thumb"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'hajz-service' ); ?></a></div>
							<?php endif; ?>
							<?php if ( $featured ) : ?><span class="badge-featured"><?php esc_html_e( 'مميزة', 'hajz-pro' ); ?></span><?php endif; ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<p>
								<?php if ( $duration ) : ?><span class="service-duration">⏱ <?php echo esc_html( $duration ); ?> <?php esc_html_e( 'دقيقة', 'hajz-pro' ); ?></span><?php endif; ?>
								<?php if ( $price ) : ?><span class="service-price"><?php echo esc_html( $price ); ?> <small><?php esc_html_e( 'جنيه', 'hajz-pro' ); ?></small></span><?php endif; ?>
							</p>
							<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز هذه الخدمة', 'hajz-pro' ); ?></a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
				<p style="text-align:center; margin-top:2rem;"><a class="btn" href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"><?php esc_html_e( 'عرض كل الخدمات', 'hajz-pro' ); ?></a></p>
			<?php else : ?>
				<p style="text-align:center;"><?php esc_html_e( 'ستُضاف الخدمات قريباً — يمكنك تثبيت المحتوى التجريبي من خيارات القالب.', 'hajz-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- كيف تحجز؟ -->
	<section class="section section-mint">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'خطوات بسيطة', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'كيف تحجز موعدك؟', 'hajz-pro' ); ?></h2>
			</div>
			<div class="steps-grid">
				<div class="step"><div class="step-number">1</div><h3><?php esc_html_e( 'اختر الخدمة', 'hajz-pro' ); ?></h3><p><?php esc_html_e( 'تصفح الخدمات واختر ما يناسب حالتك.', 'hajz-pro' ); ?></p></div>
				<div class="step"><div class="step-number">2</div><h3><?php esc_html_e( 'اختر الطبيب والوقت', 'hajz-pro' ); ?></h3><p><?php esc_html_e( 'حدد الطبيب والتاريخ، واختر وقتاً متاحاً من المواعيد المعروضة.', 'hajz-pro' ); ?></p></div>
				<div class="step"><div class="step-number">3</div><h3><?php esc_html_e( 'أكّد بياناتك', 'hajz-pro' ); ?></h3><p><?php esc_html_e( 'أدخل اسمك ورقم هاتفك، وستحصل على مرجع حجز خاص بك.', 'hajz-pro' ); ?></p></div>
				<div class="step"><div class="step-number">4</div><h3><?php esc_html_e( 'نتصل بك للتأكيد', 'hajz-pro' ); ?></h3><p><?php esc_html_e( 'مكالمة سريعة لتأكيد الموعد، ثم تحضر في وقتك دون انتظار.', 'hajz-pro' ); ?></p></div>
			</div>
		</div>
	</section>

	<!-- الأطباء -->
	<?php if ( get_theme_mod( 'hajz_show_doctors', true ) ) : ?>
	<section class="section" id="doctors">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'فريقنا الطبي', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'أطباء تثق بهم', 'hajz-pro' ); ?></h2>
				<p><?php esc_html_e( 'فريق من الأطباء المتميزين في تخصصات مختلفة، بخبرة عملية طويلة.', 'hajz-pro' ); ?></p>
			</div>
			<?php
			$doctors = new WP_Query( array( 'post_type' => 'doctor', 'posts_per_page' => 4, 'orderby' => 'title', 'order' => 'ASC' ) );
			?>
			<?php if ( $doctors->have_posts() ) : ?>
				<div class="cards-grid">
					<?php while ( $doctors->have_posts() ) : $doctors->the_post(); ?>
						<?php
						$spec  = get_post_meta( get_the_ID(), '_hajz_doctor_specialty', true );
						$days  = get_post_meta( get_the_ID(), '_hajz_working_days', true );
						$exp   = get_post_meta( get_the_ID(), '_hajz_experience', true );
						?>
						<article class="card">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'hajz-doctor', array( 'class' => 'doctor-avatar' ) ); ?>
							<?php else : ?>
								<div class="doctor-avatar-fallback">🩺</div>
							<?php endif; ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php if ( $spec ) : ?><p class="doctor-specialty"><?php echo esc_html( $spec ); ?></p><?php endif; ?>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<p class="doctor-exp">
								<?php if ( $exp ) : ?><?php /* translators: %d: years of experience */ printf( esc_html__( 'خبرة %d سنوات', 'hajz-pro' ), (int) $exp ); ?><?php endif; ?>
								<?php if ( $days ) : ?> · <?php echo esc_html( $days ); ?><?php endif; ?>
							</p>
							<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز مع هذا الطبيب', 'hajz-pro' ); ?></a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p style="text-align:center;"><?php esc_html_e( 'سيُضاف الأطباء قريباً — يمكنك تثبيت المحتوى التجريبي من خيارات القالب.', 'hajz-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- ساعات العمل + الحجز -->
	<?php if ( get_theme_mod( 'hajz_show_booking', true ) ) : ?>
	<section class="section section-mint" id="booking">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'احجز الآن', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'ساعات العمل والحجز', 'hajz-pro' ); ?></h2>
			</div>
			<div class="hours-wrap">
				<div>
					<table class="hours-table">
						<thead><tr><th><?php esc_html_e( 'اليوم', 'hajz-pro' ); ?></th><th><?php esc_html_e( 'المواعيد', 'hajz-pro' ); ?></th></tr></thead>
						<tbody>
							<tr><td><?php esc_html_e( 'السبت – الخميس', 'hajz-pro' ); ?></td><td>9:00 <?php esc_html_e( 'صباحاً', 'hajz-pro' ); ?> – 9:00 <?php esc_html_e( 'مساءً', 'hajz-pro' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'الجمعة', 'hajz-pro' ); ?></td><td><?php esc_html_e( 'مغلق', 'hajz-pro' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'استراحة الغداء', 'hajz-pro' ); ?></td><td>1:00 – 2:00 <?php esc_html_e( 'ظهراً', 'hajz-pro' ); ?></td></tr>
						</tbody>
					</table>
					<div class="hours-note" style="margin-top:1.2rem;">
						<p><?php echo esc_html( get_theme_mod( 'hajz_working_hours', 'السبت – الخميس: 9:00 صباحاً – 9:00 مساءً | الجمعة: مغلق' ) ); ?></p>
						<p><?php esc_html_e( 'المواعيد المتاحة كل 30 دقيقة. المواعيد المحجوزة تظهر معطّلة تلقائياً في النموذج.', 'hajz-pro' ); ?></p>
					</div>
				</div>
				<div class="hero-card">
					<h2><?php esc_html_e( 'نموذج الحجز', 'hajz-pro' ); ?></h2>
					<?php if ( function_exists( 'hajz_pro_booking_form' ) ) { hajz_pro_booking_form(); } ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- آراء المرضى -->
	<?php if ( get_theme_mod( 'hajz_show_testimonials', true ) ) : ?>
	<section class="section testimonials">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'قالوا عنا', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'آراء مرضانا', 'hajz-pro' ); ?></h2>
			</div>
			<div class="testimonial-slider" id="testimonial-slider">
				<div class="testimonial active">
					<div class="stars">★★★★★</div>
					<blockquote>«حجزت موعدي إلكترونياً في أقل من دقيقة، ووصلت فوجدت كل شيء جاهزاً. تجربة مريحة فعلاً.»</blockquote>
					<cite>— أ. محمد، مريض</cite>
				</div>
				<div class="testimonial">
					<div class="stars">★★★★★</div>
					<blockquote>«الطبيب استمع لي بهدوء وشرح حالتي بالتفصيل. شعرت بالاطمئنان من أول زيارة.»</blockquote>
					<cite>— أ. سارة، مريضة</cite>
				</div>
				<div class="testimonial">
					<div class="stars">★★★★★</div>
					<blockquote>«أسعار واضحة، مواعيد ملتزمة، وطاقم محترم. أنصح بهذه العيادة لكل من يبحث عن رعاية طبية جيدة.»</blockquote>
					<cite>— أ. أحمد، مريض</cite>
				</div>
				<div class="slider-nav">
					<button class="slider-arrow prev" data-slide="prev" aria-label="<?php esc_attr_e( 'السابق', 'hajz-pro' ); ?>">‹</button>
					<button class="slider-dot active" data-slide="0" aria-label="<?php esc_attr_e( 'الرأي الأول', 'hajz-pro' ); ?>"></button>
					<button class="slider-dot" data-slide="1" aria-label="<?php esc_attr_e( 'الرأي الثاني', 'hajz-pro' ); ?>"></button>
					<button class="slider-dot" data-slide="2" aria-label="<?php esc_attr_e( 'الرأي الثالث', 'hajz-pro' ); ?>"></button>
					<button class="slider-arrow next" data-slide="next" aria-label="<?php esc_attr_e( 'التالي', 'hajz-pro' ); ?>">›</button>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- الأسئلة الشائعة -->
	<?php if ( get_theme_mod( 'hajz_show_faq', true ) ) : ?>
	<section class="section section-mint" id="faq">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'عندك سؤال؟', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'الأسئلة الشائعة', 'hajz-pro' ); ?></h2>
			</div>
			<div class="faq-list">
				<div class="faq-item">
					<button class="faq-question" type="button"><?php esc_html_e( 'كيف أحجز موعداً؟', 'hajz-pro' ); ?></button>
					<div class="faq-answer"><p><?php esc_html_e( 'املأ نموذج الحجز أعلاه: اختر الخدمة والطبيب والتاريخ والوقت، ثم أدخل اسمك ورقم هاتفك. ستحصل على مرجع حجز، وسنتصل بك لتأكيد الموعد.', 'hajz-pro' ); ?></p></div>
				</div>
				<div class="faq-item">
					<button class="faq-question" type="button"><?php esc_html_e( 'هل يمكنني إلغاء أو تغيير موعدي؟', 'hajz-pro' ); ?></button>
					<div class="faq-answer"><p><?php esc_html_e( 'نعم، اتصل بنا أو راسلنا عبر واتساب مع ذكر مرجع الحجز الخاص بك، وسنساعدك في التغيير أو الإلغاء.', 'hajz-pro' ); ?></p></div>
				</div>
				<div class="faq-item">
					<button class="faq-question" type="button"><?php esc_html_e( 'ما طرق الدفع المتاحة؟', 'hajz-pro' ); ?></button>
					<div class="faq-answer"><p><?php esc_html_e( 'الدفع نقداً في العيادة، وتُعرض أسعار كل خدمة بالجنيه المصري بوضوح قبل الحجز.', 'hajz-pro' ); ?></p></div>
				</div>
				<div class="faq-item">
					<button class="faq-question" type="button"><?php esc_html_e( 'هل أحتاج إلى إحضار أي أوراق؟', 'hajz-pro' ); ?></button>
					<div class="faq-answer"><p><?php esc_html_e( 'يكفي أن تحضر في موعدك مع بطاقة الهوية، وأي تحاليل أو تقارير طبية سابقة إن وُجدت.', 'hajz-pro' ); ?></p></div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- آخر المقالات -->
	<?php if ( get_theme_mod( 'hajz_show_blog', true ) ) : ?>
	<section class="section" id="blog">
		<div class="container">
			<div class="section-head">
				<span class="section-kicker"><?php esc_html_e( 'المدونة', 'hajz-pro' ); ?></span>
				<h2><?php esc_html_e( 'نصائح صحية ومقالات مفيدة', 'hajz-pro' ); ?></h2>
			</div>
			<?php
			$posts_query = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3 ) );
			?>
			<?php if ( $posts_query->have_posts() ) : ?>
				<div class="cards-grid">
					<?php while ( $posts_query->have_posts() ) : $posts_query->the_post(); ?>
						<article class="card post-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-thumb"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'hajz-card' ); ?></a></div>
							<?php endif; ?>
							<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد ←', 'hajz-pro' ); ?></a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p style="text-align:center;"><?php esc_html_e( 'ستُنشر المقالات قريباً.', 'hajz-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- دعوة للحجز -->
	<section class="cta-band">
		<div class="container">
			<h2><?php esc_html_e( 'صحتك تستحق الاهتمام — احجز موعدك اليوم', 'hajz-pro' ); ?></h2>
			<p><?php esc_html_e( 'لا تنتظر حتى تتفاقم الأعراض. احجز الآن وسيتصل بك فريقنا للتأكيد.', 'hajz-pro' ); ?></p>
			<a class="btn btn-white" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز موعدك الآن', 'hajz-pro' ); ?></a>
		</div>
	</section>

</main>

<?php
get_footer();
