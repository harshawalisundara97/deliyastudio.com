<?php
/**
 * Custom post types for the staff reservation dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_register_dashboard_post_types() {

	register_post_type( 'deliya_event', array(
		'labels' => array(
			'name'          => 'University Events',
			'singular_name' => 'University Event',
			'add_new_item'  => 'Add New Event',
			'edit_item'     => 'Edit Event',
			'menu_name'     => 'Events',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'deliya-dashboard',
		'menu_icon'           => 'dashicons-location-alt',
		'supports'            => array( 'title' ),
		'capability_type'     => array( 'deliya_event', 'deliya_events' ),
		'map_meta_cap'        => true,
		'exclude_from_search' => true,
	) );

	register_post_type( 'deliya_reservation', array(
		'labels' => array(
			'name'          => 'Reservations',
			'singular_name' => 'Reservation',
			'add_new_item'  => 'New Reservation',
			'edit_item'     => 'Edit Reservation',
			'menu_name'     => 'Reservations',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'deliya-dashboard',
		'menu_icon'           => 'dashicons-id',
		'supports'            => array( 'title' ),
		'capability_type'     => array( 'deliya_reservation', 'deliya_reservations' ),
		'map_meta_cap'        => true,
		'exclude_from_search' => true,
	) );
}
add_action( 'init', 'deliya_register_dashboard_post_types' );
