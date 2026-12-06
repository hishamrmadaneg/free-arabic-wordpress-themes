<?php
/**
 * Khidma Pro — archive.php (services, pricing, team, categories, tags)
 *
 * @package Khidma_Pro
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p>', '</p>' ); ?>
	</div>
</section>

<div class="container content-area">
	<?php if ( have_posts() ) : ?>
		<div class="grid grid-3">
			<?php
			while ( have_posts() ) :
				the_post();
				$type = get_post_type();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'card post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="post-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'khidma-card' ); ?></a>
					<?php endif; ?>
					<div class="post-card-body">
						<?php if ( 'service' === $type ) : ?>
							<?php
							$icon  = get_post_meta( get_the_ID(), '_khidma_service_icon', true );
							$price = get_post_meta( get_the_ID(), '_khidma_service_price', true );
							?>
							<div class="service-icon"><?php echo esc_html( $icon ? $icon : '⚙️' ); ?></div>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php the_excerpt(); ?></p>
							<?php if ( $price ) : ?>
								<p class="service-price">يبدأ من <?php echo esc_html( number_format_i18n( (int) $price ) ); ?> جنيه</p>
							<?php endif; ?>
						<?php elseif ( 'pricing_plan' === $type ) : ?>
							<?php
							$price   = (int) get_post_meta( get_the_ID(), '_khidma_plan_price', true );
							$popular = get_post_meta( get_the_ID(), '_khidma_plan_popular', true );
							?>
							<?php if ( '1' === $popular ) : ?><span class="badge-featured">الأكثر طلباً</span><?php endif; ?>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ( $price ) : ?>
								<p class="price-amount"><?php echo esc_html( number_format_i18n( $price ) ); ?> <small>جنيه / شهرياً</small></p>
							<?php endif; ?>
							<p><?php the_excerpt(); ?></p>
						<?php elseif ( 'team_member' === $type ) : ?>
							<?php $role = get_post_meta( get_the_ID(), '_khidma_team_role', true ); ?>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ( $role ) : ?><p class="team-role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
							<p><?php the_excerpt(); ?></p>
						<?php else : ?>
							<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> — <?php the_category( '، ' ); ?></p>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php the_excerpt(); ?></p>
						<?php endif; ?>
						<p><a class="read-more" href="<?php the_permalink(); ?>">اعرف المزيد ←</a></p>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
		<div class="pagination">
			<?php
			echo paginate_links( array(
				'prev_text' => '→ السابق',
				'next_text' => 'التالي ←',
			) );
			?>
		</div>
	<?php else : ?>
		<div class="entry-content">
			<h2>لا توجد عناصر في هذا القسم بعد</h2>
			<p>جرّب قسماً آخر، أو عُد إلى الصفحة الرئيسية.</p>
			<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للرئيسية</a></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
