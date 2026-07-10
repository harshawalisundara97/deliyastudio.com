<?php
/**
 * Site header.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
	( function () {
		try {
			var stored = localStorage.getItem( 'deliya-theme' );
			if ( stored === 'light' || stored === 'dark' ) {
				document.documentElement.setAttribute( 'data-theme', stored );
			}
		} catch ( e ) {}
	} )();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="preloader" id="preloader">
	<div class="preloader-mark">Deliya<span>Studio</span></div>
</div>
<noscript><style>#preloader{display:none}</style></noscript>

<div class="scroll-progress" id="scroll-progress"></div>

<div class="page-transition" id="page-transition"></div>

<div class="site-wrapper">

	<a class="skip-link screen-reader-text" href="#main-content">Skip to content</a>

	<header class="site-header" id="site-header">
		<div class="container header-inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="logo-text">Deliya<span class="logo-accent">Studio</span></span>
				<?php endif; ?>
			</a>

			<nav class="site-nav" aria-label="Primary">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-menu',
					'fallback_cb'    => 'deliya_fallback_menu',
				) );
				?>
			</nav>

			<div class="header-actions">
				<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-outline header-book-btn">Book a Session</a>
				<button class="menu-toggle" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>
	</header>

	<div class="mobile-menu" id="mobile-menu">
		<div class="mobile-menu-glass">
			<nav aria-label="Mobile">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'mobile-nav-menu',
					'fallback_cb'    => 'deliya_fallback_menu',
				) );
				?>
			</nav>
			<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-primary mobile-book-btn">Book a Session</a>
			<div class="mobile-menu-socials">
				<?php deliya_social_links(); ?>
			</div>
		</div>
	</div>

	<main id="main-content" class="site-main">
