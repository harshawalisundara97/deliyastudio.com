<?php
/**
 * Studio Staff role and dashboard capabilities.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_dashboard_capabilities() {
	return array(
		'edit_deliya_event', 'edit_deliya_events', 'edit_others_deliya_events',
		'edit_published_deliya_events', 'edit_private_deliya_events',
		'publish_deliya_events', 'read_private_deliya_events',
		'edit_deliya_reservation', 'edit_deliya_reservations', 'edit_others_deliya_reservations',
		'edit_published_deliya_reservations', 'edit_private_deliya_reservations',
		'publish_deliya_reservations', 'read_private_deliya_reservations',
	);
}

function deliya_register_dashboard_roles() {
	add_role( 'deliya_staff', 'Studio Staff', array(
		'read'         => true,
		'upload_files' => true,
	) );

	$staff = get_role( 'deliya_staff' );
	$admin = get_role( 'administrator' );

	foreach ( deliya_dashboard_capabilities() as $cap ) {
		if ( $staff ) {
			$staff->add_cap( $cap );
		}
		if ( $admin ) {
			$admin->add_cap( $cap );
		}
	}

	// Staff can never delete records — accountability, not convenience.
	if ( $staff ) {
		$staff->remove_cap( 'delete_deliya_events' );
		$staff->remove_cap( 'delete_deliya_reservations' );
	}
}
add_action( 'after_switch_theme', 'deliya_register_dashboard_roles' );
