<?php
/**
 * Single portfolio item template.
 *
 * @package Hisham_Brand_Pro
 */

get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero">
	<div class="container">
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<?php
		$terms = get_the_terms( get_the_ID(), 'hisham_portfolio_type' );
		if ( $terms && ! is_wp_error( $terms ) ) :
			$names = wp_list_pluck( $terms, 'name' );
			?>
			<p><?php echo esc_html( implode( '، ', $names ) ); ?></p>
		<?php endif; ?>
		<p class="breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'hisham-brand-pro' ); ?></a> / <a href="<?php echo esc_url( get_post_type_archive_link( 'hisham_portfolio' ) ); ?>"><?php esc_html_e( 'الأعمال', 'hisham-brand-pro' ); ?></a> / <?php the_title(); ?></p>
	</div>
</section>
<div class="content-area">
	<div class="container layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<div class="card" style="margin-top:1.5rem;">
				<h3><?php esc_html_e( 'تفاصيل المشروع', 'hisham-brand-pro' ); ?></h3>
				<ul>
					<?php $client = get_post_meta( get_the_ID(), '_hbp_client', true ); ?>
					<?php if ( $client ) : ?><li><strong><?php esc_html_e( 'العميل:', 'hisham-brand-pro' ); ?></strong> <?php echo esc_html( $client ); ?></li><?php endif; ?>
					<?php $year = get_post_meta( get_the_ID(), '_hbp_year', true ); ?>
					<?php if ( $year ) : ?><li><strong><?php esc_html_e( 'سنة الإنجاز:', 'hisham-brand-pro' ); ?></strong> <?php echo esc_html( $year ); ?></li><?php endif; ?>
					<?php $url = get_post_meta( get_the_ID(), '_hbp_project_url', true ); ?>
					<?php if ( $url ) : ?><li><strong><?php esc_html_e( 'رابط المشروع:', 'hisham-brand-pro' ); ?></strong> <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $url ); ?></a></li><?php endif; ?>
				</ul>
			</div>
			<?php the_post_navigation( array(
				'prev_text' => esc_html__( '← العمل السابق: %title', 'hisham-brand-pro' ),
				'next_text' => esc_html__( 'العمل التالي: %title →', 'hisham-brand-pro' ),
			) ); ?>
		</article>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php endwhile; ?>
<?php
get_footer();
