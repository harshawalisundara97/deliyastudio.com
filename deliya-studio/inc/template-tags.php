<?php
/**
 * Reusable template helper functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output social links from customizer.
 */
function deliya_social_links() {
	$socials = array(
		'facebook'  => array( 'deliya_facebook', 'Facebook' ),
		'instagram' => array( 'deliya_instagram', 'Instagram' ),
		'tiktok'    => array( 'deliya_tiktok', 'TikTok' ),
		'youtube'   => array( 'deliya_youtube', 'YouTube' ),
	);
	foreach ( $socials as $key => $data ) {
		$url = get_theme_mod( $data[0] );
		if ( $url ) {
			printf(
				'<a href="%1$s" class="social-link social-%2$s" target="_blank" rel="noopener noreferrer" aria-label="%3$s">%3$s</a>',
				esc_url( $url ),
				esc_attr( $key ),
				esc_html( $data[1] )
			);
		}
	}
}

/**
 * Studio phone/whatsapp helpers.
 */
function deliya_phone() {
	return get_theme_mod( 'deliya_phone', '+94 77 123 4567' );
}

function deliya_whatsapp_url() {
	$number = get_theme_mod( 'deliya_whatsapp', '94771234567' );
	return 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $number );
}

function deliya_email_address() {
	return get_theme_mod( 'deliya_email', 'hello@deliyastudio.com' );
}

/**
 * Render a partner/university logo marquee.
 */
function deliya_partner_marquee() {
	$partners = get_posts( array(
		'post_type'      => 'deliya_partner',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	) );

	if ( empty( $partners ) ) {
		return;
	}

	echo '<div class="marquee-track">';
	// Duplicate list twice for a seamless loop.
	for ( $i = 0; $i < 2; $i++ ) {
		foreach ( $partners as $partner ) {
			$logo = get_the_post_thumbnail( $partner->ID, 'medium', array( 'loading' => 'lazy' ) );
			if ( $logo ) {
				echo '<div class="marquee-item">' . $logo . '</div>';
			} else {
				echo '<div class="marquee-item marquee-text">' . esc_html( $partner->post_title ) . '</div>';
			}
		}
	}
	echo '</div>';
}

/**
 * Shoot category badge list for a gallery/portfolio post.
 */
function deliya_category_badges( $post_id ) {
	$terms = get_the_terms( $post_id, 'deliya_category' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return;
	}
	echo '<div class="badge-list">';
	foreach ( $terms as $term ) {
		echo '<span class="badge">' . esc_html( $term->name ) . '</span>';
	}
	echo '</div>';
}

/**
 * Breadcrumb-style page header.
 */
function deliya_page_header( $eyebrow, $title, $subtitle = '' ) {
	?>
	<header class="page-header reveal-up">
		<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $subtitle ) : ?>
			<p class="page-subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</header>
	<?php
}
