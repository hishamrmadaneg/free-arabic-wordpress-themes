<?php
/**
 * Template Name: صفحة طلب عرض السعر
 * Template Post Type: page
 *
 * Khidma Pro — page-quote.php
 * Dedicated quote-request page: page content + the quote form.
 *
 * @package Khidma_Pro
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<p>املأ النموذج وسنرد عليك بعرض سعر واضح خلال يوم عمل واحد.</p>
	</div>
</section>

<div class="container content-area">
	<div class="content-with-sidebar">
		<div>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>

			<section id="quote" class="section" style="padding-top:32px;">
				<h2 style="text-align:center;">نموذج طلب عرض السعر</h2>
				<?php echo do_shortcode( '[khidma_quote_form]' ); ?>
			</section>

			<div class="card" style="margin-top:24px;">
				<h3>طرق تواصل أخرى</h3>
				<ul>
					<li>واتساب: <a href="https://wa.me/201002204213" target="_blank" rel="noopener">201002204213</a></li>
					<li>البريد: <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
					<li>لينكدإن: <a href="https://linkedin.com/in/hishamrmadan" target="_blank" rel="noopener">linkedin.com/in/hishamrmadan</a></li>
				</ul>
			</div>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
