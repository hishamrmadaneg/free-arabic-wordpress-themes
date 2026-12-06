<?php
/**
 * Front page template.
 *
 * @package Hisham_Brand_Pro
 */

get_header();
?>

<!-- Hero -->
<section class="hero">
	<div class="container">
		<div class="hero-inner reveal">
			<div>
				<h1><?php echo esc_html( get_theme_mod( 'hbp_hero_title', esc_html__( 'أبني حضوراً رقمياً يليق بخبرتك', 'hisham-brand-pro' ) ) ); ?></h1>
				<p class="lead"><?php echo esc_html( get_theme_mod( 'hbp_hero_subtitle', esc_html__( 'محتوى رقمي وتسويق ومواقع إلكترونية — بخبرة تتجاوز خمسة عشر عاماً في صناعة المحتوى وبناء العلامات الشخصية.', 'hisham-brand-pro' ) ) ); ?></p>
				<div class="hero-actions">
					<a class="btn btn-gold" href="<?php echo esc_url( get_theme_mod( 'hbp_hero_btn1_url', '#portfolio' ) ); ?>"><?php echo esc_html( get_theme_mod( 'hbp_hero_btn1', esc_html__( 'شاهد أعمالي', 'hisham-brand-pro' ) ) ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( get_theme_mod( 'hbp_hero_btn2_url', '#contact' ) ); ?>"><?php echo esc_html( get_theme_mod( 'hbp_hero_btn2', esc_html__( 'تواصل معي', 'hisham-brand-pro' ) ) ); ?></a>
				</div>
			</div>
			<div class="hero-card">
				<h3><?php esc_html_e( 'ماذا أقدم لك؟', 'hisham-brand-pro' ); ?></h3>
				<p><?php esc_html_e( 'حلول رقمية متكاملة تساعدك على الظهور والوصول إلى جمهورك بثقة.', 'hisham-brand-pro' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'تصميم مواقع سريعة ومتجاوبة', 'hisham-brand-pro' ); ?></li>
					<li><?php esc_html_e( 'محتوى يبني الثقة ويجذب العملاء', 'hisham-brand-pro' ); ?></li>
					<li><?php esc_html_e( 'تسويق رقمي قابل للقياس', 'hisham-brand-pro' ); ?></li>
				</ul>
				<a class="btn btn-primary" href="<?php echo esc_url( HBP_CONTACT_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'راسلني واتساب', 'hisham-brand-pro' ); ?></a>
			</div>
		</div>
		<div class="stats-row reveal">
			<?php
			$portfolio_count = wp_count_posts( 'hisham_portfolio' );
			$portfolio_n     = isset( $portfolio_count->publish ) ? (int) $portfolio_count->publish : 0;
			$stats = array(
				array( 'number' => $portfolio_n > 0 ? $portfolio_n : 120, 'suffix' => '+', 'label' => esc_html__( 'مشروع منجز', 'hisham-brand-pro' ) ),
				array( 'number' => 15, 'suffix' => '+', 'label' => esc_html__( 'سنة خبرة', 'hisham-brand-pro' ) ),
				array( 'number' => 85, 'suffix' => '+', 'label' => esc_html__( 'عميل سعيد', 'hisham-brand-pro' ) ),
				array( 'number' => 98, 'suffix' => '%', 'label' => esc_html__( 'رضا العملاء', 'hisham-brand-pro' ) ),
			);
			foreach ( $stats as $stat ) :
				?>
				<div class="stat"><div class="stat-number"><span class="counter" data-target="<?php echo esc_attr( $stat['number'] ); ?>">0</span><?php echo esc_html( $stat['suffix'] ); ?></div><div class="stat-label"><?php echo esc_html( $stat['label'] ); ?></div></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- About -->
<section class="section" id="about">
	<div class="container about-grid">
		<div class="about-photo reveal" aria-hidden="true">هـ</div>
		<div class="reveal">
			<span class="section-kicker"><?php esc_html_e( 'عنّي', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'خبرة تصنع الفرق', 'hisham-brand-pro' ); ?></h2>
			<p><?php echo esc_html( get_theme_mod( 'hbp_about_text', esc_html__( 'أعمل في المحتوى الرقمي والتسويق وبناء المواقع منذ سنوات طويلة، وأساعد الأفراد والشركات على الظهور بشكل احترافي والوصول إلى جمهورهم بثقة.', 'hisham-brand-pro' ) ) ); ?></p>
			<ul class="about-list">
				<li><?php esc_html_e( 'إدارة المحتوى والمنصات الرقمية', 'hisham-brand-pro' ); ?></li>
				<li><?php esc_html_e( 'تصميم وتطوير المواقع الإلكترونية', 'hisham-brand-pro' ); ?></li>
				<li><?php esc_html_e( 'التسويق بالمحتوى والإعلانات', 'hisham-brand-pro' ); ?></li>
				<li><?php esc_html_e( 'بناء العلامة الشخصية', 'hisham-brand-pro' ); ?></li>
			</ul>
			<?php $about_page = get_page_by_path( 'about' ); $about_url = $about_page ? get_permalink( $about_page ) : home_url( '/about/' ); ?>
			<a class="btn btn-primary" href="<?php echo esc_url( $about_url ); ?>"><?php esc_html_e( 'اقرأ المزيد عنّي', 'hisham-brand-pro' ); ?></a>
		</div>
	</div>
</section>

<!-- Services -->
<section class="section section-alt" id="services">
	<div class="container">
		<div class="section-head reveal">
			<span class="section-kicker"><?php esc_html_e( 'خدماتي', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'كيف أساعدك؟', 'hisham-brand-pro' ); ?></h2>
			<p><?php esc_html_e( 'خدمات عملية واضحة النتائج، مصممة لتناسب احتياجك وميزانيتك.', 'hisham-brand-pro' ); ?></p>
		</div>
		<div class="grid-3">
			<article class="card reveal"><div class="icon">🌐</div><h3><?php esc_html_e( 'تصميم المواقع', 'hisham-brand-pro' ); ?></h3><p><?php esc_html_e( 'مواقع سريعة ومتجاوبة تعرض عملك بأفضل صورة وتحوّل الزائر إلى عميل.', 'hisham-brand-pro' ); ?></p><p class="price"><?php esc_html_e( 'يبدأ من 1500 جنيه', 'hisham-brand-pro' ); ?></p></article>
			<article class="card reveal"><div class="icon">✍️</div><h3><?php esc_html_e( 'صناعة المحتوى', 'hisham-brand-pro' ); ?></h3><p><?php esc_html_e( 'مقالات وفيديوهات ومنشورات تبني ثقة جمهورك وتظهر خبرتك الحقيقية.', 'hisham-brand-pro' ); ?></p><p class="price"><?php esc_html_e( 'يبدأ من 800 جنيه', 'hisham-brand-pro' ); ?></p></article>
			<article class="card reveal"><div class="icon">📈</div><h3><?php esc_html_e( 'التسويق الرقمي', 'hisham-brand-pro' ); ?></h3><p><?php esc_html_e( 'حملات إعلانية وتحسين ظهورك في محركات البحث مع تقارير أداء واضحة.', 'hisham-brand-pro' ); ?></p><p class="price"><?php esc_html_e( 'يبدأ من 1200 جنيه', 'hisham-brand-pro' ); ?></p></article>
			<article class="card reveal"><div class="icon">🎯</div><h3><?php esc_html_e( 'العلامة الشخصية', 'hisham-brand-pro' ); ?></h3><p><?php esc_html_e( 'خطة متكاملة لبناء اسمك على الإنترنت: هوية ومحتوى وحضور ثابت.', 'hisham-brand-pro' ); ?></p><p class="price"><?php esc_html_e( 'يبدأ من 2000 جنيه', 'hisham-brand-pro' ); ?></p></article>
			<article class="card reveal"><div class="icon">🛒</div><h3><?php esc_html_e( 'المتاجر الإلكترونية', 'hisham-brand-pro' ); ?></h3><p><?php esc_html_e( 'متجر كامل ببوابات دفع وشحن وتجربة شراء سهلة ترفع مبيعاتك.', 'hisham-brand-pro' ); ?></p><p class="price"><?php esc_html_e( 'يبدأ من 3000 جنيه', 'hisham-brand-pro' ); ?></p></article>
			<article class="card reveal"><div class="icon">📊</div><h3><?php esc_html_e( 'استشارات رقمية', 'hisham-brand-pro' ); ?></h3><p><?php esc_html_e( 'جلسة استشارية لتحليل حضورك الرقمي وخطة عملية واضحة للخطوات التالية.', 'hisham-brand-pro' ); ?></p><p class="price"><?php esc_html_e( 'يبدأ من 500 جنيه', 'hisham-brand-pro' ); ?></p></article>
		</div>
	</div>
</section>

<?php if ( get_theme_mod( 'hbp_show_portfolio', true ) ) : ?>
<!-- Portfolio -->
<section class="section" id="portfolio">
	<div class="container">
		<div class="section-head reveal">
			<span class="section-kicker"><?php esc_html_e( 'أعمالي', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'مختارات من أعمالي', 'hisham-brand-pro' ); ?></h2>
			<p><?php esc_html_e( 'مشاريع حقيقية نفذتها لعملاء في مجالات مختلفة — اضغط على أي نوع لتصفية العرض.', 'hisham-brand-pro' ); ?></p>
		</div>
		<?php
		$terms = get_terms( array( 'taxonomy' => 'hisham_portfolio_type', 'hide_empty' => true ) );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
			?>
			<div class="filter-bar" role="group" aria-label="<?php esc_attr_e( 'تصفية الأعمال', 'hisham-brand-pro' ); ?>">
				<button class="filter-btn active" data-filter="all"><?php esc_html_e( 'الكل', 'hisham-brand-pro' ); ?></button>
				<?php foreach ( $terms as $term ) : ?>
					<button class="filter-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="portfolio-grid">
			<?php
			$works = new WP_Query( array(
				'post_type'      => 'hisham_portfolio',
				'posts_per_page' => 6,
			) );
			if ( $works->have_posts() ) :
				while ( $works->have_posts() ) :
					$works->the_post();
					$work_terms = get_the_terms( get_the_ID(), 'hisham_portfolio_type' );
					$slugs      = array();
					$names      = array();
					if ( $work_terms && ! is_wp_error( $work_terms ) ) {
						foreach ( $work_terms as $t ) {
							$slugs[] = $t->slug;
							$names[] = $t->name;
						}
					}
					$year = get_post_meta( get_the_ID(), '_hbp_year', true );
					?>
					<article class="portfolio-item reveal" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
						<div class="portfolio-thumb">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'hbp-portfolio' ); ?>
							<?php else : ?>
								<span aria-hidden="true">🖼️</span>
							<?php endif; ?>
						</div>
						<div class="portfolio-body">
							<?php if ( $names ) : ?><span class="portfolio-cat"><?php echo esc_html( implode( '، ', $names ) ); ?></span><?php endif; ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="portfolio-meta">
								<?php
								$client = get_post_meta( get_the_ID(), '_hbp_client', true );
								if ( $client ) {
									echo esc_html__( 'العميل: ', 'hisham-brand-pro' ) . esc_html( $client ) . ' · ';
								}
								if ( $year ) {
									echo esc_html( $year );
								}
								?>
							</p>
							<?php the_excerpt(); ?>
							<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'عرض التفاصيل ←', 'hisham-brand-pro' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p><?php esc_html_e( 'لا توجد أعمال بعد — أضف أول عمل من لوحة التحكم ← أعمال.', 'hisham-brand-pro' ); ?></p>
			<?php endif; ?>
		</div>
		<p style="text-align:center; margin-top:2rem;"><a class="btn btn-outline-dark" href="<?php echo esc_url( get_post_type_archive_link( 'hisham_portfolio' ) ); ?>"><?php esc_html_e( 'عرض كل الأعمال', 'hisham-brand-pro' ); ?></a></p>
	</div>
</section>
<?php endif; ?>

<?php if ( get_theme_mod( 'hbp_show_experience', true ) ) : ?>
<!-- Experience timeline -->
<section class="section section-alt" id="experience">
	<div class="container">
		<div class="section-head reveal">
			<span class="section-kicker"><?php esc_html_e( 'خبراتي', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'رحلتي المهنية', 'hisham-brand-pro' ); ?></h2>
			<p><?php esc_html_e( 'محطات مهمة في مسيرتي المهنية، من أول خطوة حتى اليوم.', 'hisham-brand-pro' ); ?></p>
		</div>
		<div class="timeline">
			<?php
			$jobs = new WP_Query( array(
				'post_type'      => 'hisham_experience',
				'posts_per_page' => -1,
				'meta_key'       => '_hbp_start_year',
				'orderby'        => 'meta_value_num',
				'order'          => 'DESC',
			) );
			if ( $jobs->have_posts() ) :
				while ( $jobs->have_posts() ) :
					$jobs->the_post();
					$company = get_post_meta( get_the_ID(), '_hbp_company', true );
					$role    = get_post_meta( get_the_ID(), '_hbp_role', true );
					$start   = get_post_meta( get_the_ID(), '_hbp_start_year', true );
					$end     = get_post_meta( get_the_ID(), '_hbp_end_year', true );
					$current = get_post_meta( get_the_ID(), '_hbp_current', true );
					$range   = $start ? $start . ' — ' . ( '1' === $current ? esc_html__( 'حتى الآن', 'hisham-brand-pro' ) : ( $end ? $end : '' ) ) : '';
					?>
					<div class="timeline-item reveal">
						<?php if ( $range ) : ?><span class="years"><?php echo esc_html( $range ); ?></span><?php endif; ?>
						<h3><?php echo esc_html( $role ? $role : get_the_title() ); ?></h3>
						<?php if ( $company ) : ?><p class="company"><?php echo esc_html( $company ); ?></p><?php endif; ?>
						<?php the_content(); ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p><?php esc_html_e( 'لا توجد خبرات بعد — أضف أول خبرة من لوحة التحكم ← خبرات.', 'hisham-brand-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( get_theme_mod( 'hbp_show_testimonials', true ) ) : ?>
<!-- Testimonials -->
<section class="section" id="testimonials">
	<div class="container">
		<div class="section-head reveal">
			<span class="section-kicker"><?php esc_html_e( 'آراء العملاء', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'ماذا يقول عملائي؟', 'hisham-brand-pro' ); ?></h2>
		</div>
		<?php
		$quotes = new WP_Query( array(
			'post_type'      => 'hisham_testimonial',
			'posts_per_page' => -1,
		) );
		if ( $quotes->have_posts() ) :
			?>
			<div class="testimonial-slider reveal" id="testimonial-slider">
				<div class="testimonial-track">
					<?php while ( $quotes->have_posts() ) : $quotes->the_post(); ?>
						<div class="testimonial-slide">
							<div class="testimonial-card">
								<?php echo hbp_stars( get_post_meta( get_the_ID(), '_hbp_rating', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<blockquote><?php the_content(); ?></blockquote>
								<p class="who"><?php the_title(); ?></p>
								<?php $t_role = get_post_meta( get_the_ID(), '_hbp_client_role', true ); ?>
								<?php if ( $t_role ) : ?><p class="role"><?php echo esc_html( $t_role ); ?></p><?php endif; ?>
							</div>
						</div>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
				<div class="slider-nav">
					<button type="button" id="slider-prev" aria-label="<?php esc_attr_e( 'السابق', 'hisham-brand-pro' ); ?>">→</button>
					<button type="button" id="slider-next" aria-label="<?php esc_attr_e( 'التالي', 'hisham-brand-pro' ); ?>">←</button>
				</div>
				<div class="slider-dots" id="slider-dots"></div>
			</div>
		<?php else : ?>
			<p style="text-align:center;"><?php esc_html_e( 'لا توجد آراء بعد — أضف أول رأي من لوحة التحكم ← آراء العملاء.', 'hisham-brand-pro' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( get_theme_mod( 'hbp_show_blog', true ) ) : ?>
<!-- Latest blog posts -->
<section class="section section-alt" id="blog">
	<div class="container">
		<div class="section-head reveal">
			<span class="section-kicker"><?php esc_html_e( 'المدونة', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'أحدث المقالات', 'hisham-brand-pro' ); ?></h2>
			<p><?php esc_html_e( 'نصائح وأفكار عملية في المحتوى والتسويق وبناء الحضور الرقمي.', 'hisham-brand-pro' ); ?></p>
		</div>
		<div class="grid-3">
			<?php
			$latest = new WP_Query( array( 'posts_per_page' => 3 ) );
			if ( $latest->have_posts() ) :
				while ( $latest->have_posts() ) :
					$latest->the_post();
					?>
					<article class="post-card reveal">
						<div class="post-thumb">
							<?php if ( has_post_thumbnail() ) : ?><?php the_post_thumbnail( 'hbp-card' ); ?><?php else : ?><span aria-hidden="true">📝</span><?php endif; ?>
						</div>
						<div class="post-body">
							<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( '، ' ); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="excerpt"><?php the_excerpt(); ?></p>
							<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المقال ←', 'hisham-brand-pro' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p><?php esc_html_e( 'لا توجد مقالات بعد.', 'hisham-brand-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- FAQ -->
<section class="section" id="faq">
	<div class="container" style="max-width:820px;">
		<div class="section-head reveal">
			<span class="section-kicker"><?php esc_html_e( 'أسئلة شائعة', 'hisham-brand-pro' ); ?></span>
			<h2><?php esc_html_e( 'عندك سؤال؟', 'hisham-brand-pro' ); ?></h2>
		</div>
		<div class="faq-item reveal">
			<button type="button" class="faq-question"><?php esc_html_e( 'كم تستغرق مدة تنفيذ الموقع؟', 'hisham-brand-pro' ); ?></button>
			<div class="faq-answer"><p><?php esc_html_e( 'الموقع التعريفي عادة من أسبوع إلى أسبوعين، والمتجر الإلكتروني من ثلاثة إلى أربعة أسابيع حسب حجم المحتوى والمتطلبات.', 'hisham-brand-pro' ); ?></p></div>
		</div>
		<div class="faq-item reveal">
			<button type="button" class="faq-question"><?php esc_html_e( 'هل تقدم دعماً بعد التسليم؟', 'hisham-brand-pro' ); ?></button>
			<div class="faq-answer"><p><?php esc_html_e( 'نعم، يشمل كل مشروع فترة دعم مجانية بعد التسليم، مع إمكانية التعاقد على صيانة شهرية.', 'hisham-brand-pro' ); ?></p></div>
		</div>
		<div class="faq-item reveal">
			<button type="button" class="faq-question"><?php esc_html_e( 'كيف نبدأ العمل معاً؟', 'hisham-brand-pro' ); ?></button>
			<div class="faq-answer"><p><?php esc_html_e( 'راسلني واتساب أو بالبريد، أخبرني بفكرتك، وسنحدد مكالمة قصيرة للاتفاق على التفاصيل والتكلفة والمواعيد.', 'hisham-brand-pro' ); ?></p></div>
		</div>
	</div>
</section>

<!-- Contact CTA -->
<section class="cta-band" id="contact">
	<div class="container reveal">
		<h2><?php esc_html_e( 'عندك فكرة مشروع؟ لننفذها معاً', 'hisham-brand-pro' ); ?></h2>
		<p><?php esc_html_e( 'راسلني الآن وسأرد عليك في أقرب وقت — أول استشارة مجانية.', 'hisham-brand-pro' ); ?></p>
		<a class="btn btn-gold" href="<?php echo esc_url( HBP_CONTACT_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'تواصل واتساب', 'hisham-brand-pro' ); ?></a>
		<a class="btn btn-outline" href="mailto:<?php echo esc_attr( HBP_CONTACT_EMAIL ); ?>"><?php echo esc_html( HBP_CONTACT_EMAIL ); ?></a>
		<div style="max-width:640px; margin:2.5rem auto 0; text-align:start;">
			<form class="contact-form" id="contact-form" novalidate>
				<div class="form-success" id="form-success"><?php esc_html_e( 'شكراً لتواصلك! تم استلام رسالتك وسأرد عليك قريباً.', 'hisham-brand-pro' ); ?></div>
				<label for="cf-name"><?php esc_html_e( 'الاسم', 'hisham-brand-pro' ); ?></label>
				<input type="text" id="cf-name" name="name" required>
				<p class="field-msg" data-for="cf-name"><?php esc_html_e( 'من فضلك أدخل اسمك.', 'hisham-brand-pro' ); ?></p>
				<label for="cf-email"><?php esc_html_e( 'البريد الإلكتروني', 'hisham-brand-pro' ); ?></label>
				<input type="email" id="cf-email" name="email" required>
				<p class="field-msg" data-for="cf-email"><?php esc_html_e( 'من فضلك أدخل بريداً إلكترونياً صحيحاً.', 'hisham-brand-pro' ); ?></p>
				<label for="cf-message"><?php esc_html_e( 'رسالتك', 'hisham-brand-pro' ); ?></label>
				<textarea id="cf-message" name="message" rows="4" required></textarea>
				<p class="field-msg" data-for="cf-message"><?php esc_html_e( 'من فضلك اكتب رسالتك.', 'hisham-brand-pro' ); ?></p>
				<button type="submit" class="btn btn-gold"><?php esc_html_e( 'إرسال الرسالة', 'hisham-brand-pro' ); ?></button>
			</form>
			<p style="font-size:.9rem; color:#D1D5DB; margin-top:1rem;"><?php esc_html_e( 'ملاحظة: هذا النموذج تجريبي للعرض — اربطه بإضافة نماذج مثل Contact Form 7 لاستقبال الرسائل فعلياً.', 'hisham-brand-pro' ); ?></p>
		</div>
	</div>
</section>

<?php
get_footer();
