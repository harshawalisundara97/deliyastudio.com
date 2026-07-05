<?php
/**
 * Deliya Studio theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DELIYA_VERSION', '1.0.0' );
define( 'DELIYA_DIR', get_template_directory() );
define( 'DELIYA_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function deliya_setup() {
	load_theme_textdomain( 'deliya-studio', DELIYA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'deliya-studio' ),
		'footer'  => __( 'Footer Menu', 'deliya-studio' ),
	) );

	set_post_thumbnail_size( 1200, 800, true );
	add_image_size( 'deliya-gallery-thumb', 700, 900, true );
	add_image_size( 'deliya-portfolio-cover', 1600, 1000, true );
}
add_action( 'after_setup_theme', 'deliya_setup' );

/**
 * Enqueue styles and scripts.
 */
function deliya_assets() {
	wp_enqueue_style( 'deliya-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&family=Jost:wght@300;400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'deliya-style', get_stylesheet_uri(), array(), DELIYA_VERSION );
	wp_enqueue_style( 'deliya-main', DELIYA_URI . '/assets/css/main.css', array( 'deliya-style' ), DELIYA_VERSION );

	wp_enqueue_script( 'deliya-main', DELIYA_URI . '/assets/js/main.js', array(), DELIYA_VERSION, true );

	wp_localize_script( 'deliya-main', 'deliyaData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'deliya_booking_nonce' ),
	) );

	if ( is_singular() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'deliya_assets' );

/**
 * Widget areas.
 */
function deliya_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer Column 1', 'deliya-studio' ),
		'id'            => 'footer-1',
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'deliya_widgets_init' );

/**
 * Includes.
 */
require DELIYA_DIR . '/inc/custom-post-types.php';
require DELIYA_DIR . '/inc/customizer.php';
require DELIYA_DIR . '/inc/booking-handler.php';
require DELIYA_DIR . '/inc/meta-boxes.php';
require DELIYA_DIR . '/inc/template-tags.php';
require DELIYA_DIR . '/inc/dashboard/post-types.php';
require DELIYA_DIR . '/inc/dashboard/roles.php';
require DELIYA_DIR . '/inc/dashboard/admin-menu.php';
require DELIYA_DIR . '/inc/dashboard/event-meta-box.php';
require DELIYA_DIR . '/inc/dashboard/access-control.php';
require DELIYA_DIR . '/inc/dashboard/reservation-numbering.php';
require DELIYA_DIR . '/inc/dashboard/reservation-meta-box.php';
require DELIYA_DIR . '/inc/dashboard/photo-attach-meta-box.php';
require DELIYA_DIR . '/inc/dashboard/reservation-search.php';
require DELIYA_DIR . '/inc/dashboard/reservation-list-columns.php';
require DELIYA_DIR . '/inc/dashboard/review-page.php';
require DELIYA_DIR . '/inc/dashboard/cash-summary.php';

/**
 * Fallback menu when no nav menu is assigned.
 */
function deliya_fallback_menu() {
	echo '<ul class="nav-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/services' ) ) . '">Services</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/gallery' ) ) . '">Gallery</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/portfolio' ) ) . '">Portfolio</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/about' ) ) . '">About</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>';
	echo '</ul>';
}

/**
 * Excerpt length / more.
 */
add_filter( 'excerpt_length', function() { return 20; } );
add_filter( 'excerpt_more', function() { return '&hellip;'; } );
