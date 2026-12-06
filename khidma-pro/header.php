<?php
/**
 * Khidma Pro — header.php
 *
 * @package Khidma_Pro
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'تخطَّ إلى المحتوى', 'khidma-pro' ); ?></a>

<header class="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<div class="site-logo"><?php the_custom_logo(); ?></div>
			<?php endif; ?>
			<div class="site-identity">
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
				$description = get_bloginfo( 'description', 'display' );
				if ( $description ) :
					?>
					<p class="site-tagline"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">☰ <?php esc_html_e( 'القائمة', 'khidma-pro' ); ?></button>

		<nav id="primary-menu" class="main-nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'khidma-pro' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu-list',
				'fallback_cb'    => 'khidma_pro_fallback_menu',
			) );
			?>
		</nav>

		<div class="header-cta">
			<a class="btn btn-primary" href="<?php echo esc_url( get_theme_mod( 'khidma_hero_button_url', '#quote' ) ); ?>"><?php echo esc_html( get_theme_mod( 'khidma_hero_button_text', 'اطلب عرض سعر' ) ); ?></a>
		</div>
	</div>
</header>

<main id="primary" class="site-main">
<?php
/**
 * Fallback menu when no menu is assigned: Home + pages.
 */
function khidma_pro_fallback_menu() {
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'khidma-pro' ) . '</a></li>';
	wp_list_pages( array(
		'title_li' => '',
		'depth'    => 1,
	) );
	echo '</ul>';
}
