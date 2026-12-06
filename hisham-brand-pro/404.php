<?php
/**
 * 404 template.
 *
 * @package Hisham_Brand_Pro
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<h1><?php esc_html_e( '404 — الصفحة غير موجودة', 'hisham-brand-pro' ); ?></h1>
		<p><?php esc_html_e( 'يبدو أن الصفحة التي تبحث عنها غير موجودة أو تم نقلها.', 'hisham-brand-pro' ); ?></p>
	</div>
</section>
<div class="content-area">
	<div class="container" style="max-width:720px; text-align:center;">
		<p style="font-size:5rem; line-height:1; margin:0;">🔍</p>
		<p><?php esc_html_e( 'جرّب البحث في الموقع، أو عد إلى الصفحة الرئيسية لتصفح الأعمال والمقالات.', 'hisham-brand-pro' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:1.5rem;">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة إلى الرئيسية', 'hisham-brand-pro' ); ?></a>
			<a class="btn btn-outline-dark" href="<?php echo esc_url( get_post_type_archive_link( 'hisham_portfolio' ) ); ?>"><?php esc_html_e( 'تصفح الأعمال', 'hisham-brand-pro' ); ?></a>
		</p>
		<h2 style="margin-top:2.5rem;"><?php esc_html_e( 'أحدث المقالات', 'hisham-brand-pro' ); ?></h2>
		<ul style="text-align:start;">
			<?php
			$recent = new WP_Query( array( 'posts_per_page' => 5 ) );
			if ( $recent->have_posts() ) :
				while ( $recent->have_posts() ) :
					$recent->the_post();
					?>
					<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</ul>
	</div>
</div>
<?php
get_footer();
