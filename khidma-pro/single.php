<?php
/**
 * Khidma Pro — single.php
 *
 * @package Khidma_Pro
 */

get_header();
?>

<div class="container content-area">
	<div class="content-with-sidebar">
		<div>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div style="margin-bottom:24px;border-radius:14px;overflow:hidden;"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<p class="post-meta">
						<?php echo esc_html( get_the_date() ); ?> — <?php the_author(); ?>
						<?php if ( has_category() ) : ?> — <?php the_category( '، ' ); ?><?php endif; ?>
						<?php if ( has_tag() ) : ?> — <?php the_tags( '', '، ' ); ?><?php endif; ?>
					</p>
					<div class="entry-content">
						<?php the_content(); ?>
						<?php
						wp_link_pages( array(
							'before' => '<p class="page-links">الصفحات: ',
							'after'  => '</p>',
						) );
						?>
					</div>

					<?php if ( 'service' === get_post_type() ) : ?>
						<?php
						$price    = get_post_meta( get_the_ID(), '_khidma_service_price', true );
						$featured = get_post_meta( get_the_ID(), '_khidma_service_featured', true );
						?>
						<div class="card" style="margin-top:24px;">
							<?php if ( '1' === $featured ) : ?><span class="badge-featured">خدمة مميزة</span><?php endif; ?>
							<?php if ( $price ) : ?>
								<p class="service-price">يبدأ من <?php echo esc_html( number_format_i18n( (int) $price ) ); ?> جنيه <small>/ للمشروع</small></p>
							<?php endif; ?>
							<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">اطلب عرض سعر لهذه الخدمة</a></p>
						</div>
					<?php endif; ?>

					<?php if ( 'team_member' === get_post_type() ) : ?>
						<?php
						$role     = get_post_meta( get_the_ID(), '_khidma_team_role', true );
						$linkedin = get_post_meta( get_the_ID(), '_khidma_team_linkedin', true );
						?>
						<div class="card" style="margin-top:24px;">
							<?php if ( $role ) : ?><p class="team-role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
							<?php if ( $linkedin ) : ?><p><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener">الملف على لينكدإن ←</a></p><?php endif; ?>
						</div>
					<?php endif; ?>

					<nav style="display:flex;justify-content:space-between;gap:16px;margin-top:24px;">
						<span><?php previous_post_link( '%link', '→ المقال السابق' ); ?></span>
						<span><?php next_post_link( '%link', 'المقال التالي ←' ); ?></span>
					</nav>
				</article>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
