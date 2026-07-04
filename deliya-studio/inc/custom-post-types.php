<?php
/**
 * Custom post types & taxonomies for Deliya Studio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_register_post_types() {

	// Gallery — previous work photos.
	register_post_type( 'deliya_gallery', array(
		'labels' => array(
			'name'          => 'Gallery',
			'singular_name' => 'Gallery Photo',
			'add_new_item'  => 'Add New Photo',
			'edit_item'     => 'Edit Photo',
			'menu_name'     => 'Gallery',
		),
		'public'       => true,
		'has_archive'  => 'gallery',
		'rewrite'      => array( 'slug' => 'gallery-item' ),
		'menu_icon'    => 'dashicons-format-gallery',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest' => true,
	) );

	// Portfolio — showcase projects.
	register_post_type( 'deliya_portfolio', array(
		'labels' => array(
			'name'          => 'Portfolio',
			'singular_name' => 'Portfolio Project',
			'add_new_item'  => 'Add New Project',
			'edit_item'     => 'Edit Project',
			'menu_name'     => 'Portfolio',
		),
		'public'       => true,
		'has_archive'  => 'portfolio',
		'rewrite'      => array( 'slug' => 'portfolio' ),
		'menu_icon'    => 'dashicons-camera',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );

	// Bookings — session requests.
	register_post_type( 'deliya_booking', array(
		'labels' => array(
			'name'          => 'Bookings',
			'singular_name' => 'Booking',
			'edit_item'     => 'View Booking',
			'menu_name'     => 'Bookings',
		),
		'public'              => false,
		'show_ui'             => true,
		'menu_icon'           => 'dashicons-calendar-alt',
		'supports'            => array( 'title' ),
		'capability_type'     => 'post',
		'exclude_from_search' => true,
	) );

	// Testimonials.
	register_post_type( 'deliya_testimonial', array(
		'labels' => array(
			'name'          => 'Testimonials',
			'singular_name' => 'Testimonial',
			'add_new_item'  => 'Add New Testimonial',
			'menu_name'     => 'Testimonials',
		),
		'public'       => true,
		'has_archive'  => false,
		'publicly_queryable' => false,
		'menu_icon'    => 'dashicons-format-quote',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest' => true,
	) );

	// Team members.
	register_post_type( 'deliya_team', array(
		'labels' => array(
			'name'          => 'Team',
			'singular_name' => 'Team Member',
			'add_new_item'  => 'Add New Team Member',
			'edit_item'     => 'Edit Team Member',
			'menu_name'     => 'Team',
		),
		'public'             => true,
		'has_archive'        => false,
		'publicly_queryable' => false,
		'menu_icon'          => 'dashicons-businessperson',
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest'       => true,
	) );

	// Partner / university logos.
	register_post_type( 'deliya_partner', array(
		'labels' => array(
			'name'          => 'Partner Logos',
			'singular_name' => 'Partner Logo',
			'add_new_item'  => 'Add New Logo',
			'menu_name'     => 'Partner Logos',
		),
		'public'             => true,
		'has_archive'        => false,
		'publicly_queryable' => false,
		'menu_icon'          => 'dashicons-groups',
		'supports'           => array( 'title', 'thumbnail' ),
		'show_in_rest'       => true,
	) );
}
add_action( 'init', 'deliya_register_post_types' );

/**
 * Taxonomy: gallery/portfolio category (Graduation, Batch, Events, Weddings, Portraits, Commercial).
 */
function deliya_register_taxonomies() {
	register_taxonomy( 'deliya_category', array( 'deliya_gallery', 'deliya_portfolio' ), array(
		'labels' => array(
			'name'          => 'Shoot Categories',
			'singular_name' => 'Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'shoot-category' ),
	) );
}
add_action( 'init', 'deliya_register_taxonomies' );

/**
 * Seed default shoot categories on theme activation.
 */
function deliya_seed_categories() {
	$terms = array( 'Graduation', 'Batch Photos', 'Events', 'Weddings', 'Portraits', 'Commercial' );
	foreach ( $terms as $term ) {
		if ( ! term_exists( $term, 'deliya_category' ) ) {
			wp_insert_term( $term, 'deliya_category' );
		}
	}
}
add_action( 'after_switch_theme', 'deliya_seed_categories' );
