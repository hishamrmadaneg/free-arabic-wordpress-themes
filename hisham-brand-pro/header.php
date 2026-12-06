<?php
/**
 * Header template.
 *
 * @package Hisham_Brand_Pro
 */

function hbp_fallback_menu() {
	echo '<ul id="primary-menu-list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li><a href="#about">' . esc_html__( 'عنّي', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li><a href="#portfolio">' . esc_html__( 'الأعمال', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li><a href="#blog">' . esc_html__( 'المدونة', 'hisham-brand-pro' ) . '</a></li>';
	echo '<li><a href="#contact">' . esc_html__( 'تواصل', 'hisham-brand-pro' ) . '</a></li>';
	echo '</ul>';
}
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
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'تخطَّ إلى المحتوى', 'hisham-brand-pro' ); ?></a>
<header class="site-header" id="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php elseif ( get_theme_mod( 'hbp_logo' ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img class="custom-logo" src="<?php echo esc_url( get_theme_mod( 'hbp_logo' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></a>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><span class="logo-mark">هـ</span><span><?php bloginfo( 'name' ); ?></span></a>
			<?php endif; ?>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="site-description"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>
		<button class="menu-toggle" id="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'القائمة', 'hisham-brand-pro' ); ?> ☰</button>
		<nav class="main-nav" id="primary-menu" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'hisham-brand-pro' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu-list',
				'fallback_cb'    => 'hbp_fallback_menu',
				'container'      => false,
			) );
			?>
		</nav>
	</div>
</header>
<main id="primary" class="site-main">
