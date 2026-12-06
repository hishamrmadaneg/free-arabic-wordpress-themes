<?php
/**
 * Archive template (categories, tags, portfolio archive, dates).
 *
 * @package Hisham_Brand_Pro
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p>', '</p>' ); ?>
		<p class="breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'hisham-brand-pro' ); ?></a> / <?php the_archive_title(); ?></p>
	</div>
</section>
<div class="content-area">
	<div class="container layout">
		<div class="archive-list">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'hbp-card' ); ?></a>
						<?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="post-meta">
							<?php echo esc_html( get_the_date() ); ?>
							<?php
							if ( 'hisham_portfolio' === get_post_type() ) {
								$terms = get_the_terms( get_the_ID(), 'hisham_portfolio_type' );
								if ( $terms && ! is_wp_error( $terms ) ) {
									echo ' · ' . esc_html( implode( '، ', wp_list_pluck( $terms, 'name' ) ) );
								}
								$year = get_post_meta( get_the_ID(), '_hbp_year', true );
								if ( $year ) {
									echo ' · ' . esc_html( $year );
								}
							} else {
								echo ' · ';
								the_category( '، ' );
							}
							?>
						</p>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
						<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد ←', 'hisham-brand-pro' ); ?></a>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => esc_html__( 'السابق', 'hisham-brand-pro' ), 'next_text' => esc_html__( 'التالي', 'hisham-brand-pro' ) ) ); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'لا توجد عناصر في هذا القسم بعد.', 'hisham-brand-pro' ); ?></p>
				<?php get_search_form(); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
