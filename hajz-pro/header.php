<?php
/**
 * Header — hajz-pro
 *
 * @package Hajz_Pro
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
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'تخطَّ إلى المحتوى', 'hajz-pro' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="logo-mark">✚</span>
					<span>
						<span class="site-title"><?php bloginfo( 'name' ); ?></span>
						<?php $desc = get_bloginfo( 'description', 'display' ); ?>
						<?php if ( $desc ) : ?>
							<span class="site-description"><?php echo esc_html( $desc ); ?></span>
						<?php endif; ?>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<button class="menu-toggle" id="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
			☰ <?php esc_html_e( 'القائمة', 'hajz-pro' ); ?>
		</button>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'hajz-pro' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu',
				'fallback_cb'    => 'hajz_pro_fallback_menu',
			) );
			?>
		</nav>

		<div class="header-cta">
			<?php $phone = get_theme_mod( 'hajz_phone', '01002204213' ); ?>
			<?php if ( $phone ) : ?>
				<a class="header-phone" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">📞 <?php echo esc_html( $phone ); ?></a>
			<?php endif; ?>
			<a class="btn" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز موعدك', 'hajz-pro' ); ?></a>
		</div>
	</div>
</header>

<?php
/** قائمة احتياطية عند عدم تعيين قائمة. */
function hajz_pro_fallback_menu() {
	echo '<ul id="primary-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'hajz-pro' ) . '</a></li>';
	echo '<li><a href="' . esc_url( get_post_type_archive_link( 'service' ) ) . '">' . esc_html__( 'الخدمات', 'hajz-pro' ) . '</a></li>';
	echo '<li><a href="' . esc_url( get_post_type_archive_link( 'doctor' ) ) . '">' . esc_html__( 'الأطباء', 'hajz-pro' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/booking/' ) ) . '">' . esc_html__( 'الحجز', 'hajz-pro' ) . '</a></li></ul>';
}
?>
