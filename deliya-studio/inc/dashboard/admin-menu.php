<?php
/**
 * Top-level admin menu for the staff reservation dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_current_user_is_dashboard_staff() {
	$user = wp_get_current_user();
	return in_array( 'deliya_staff', (array) $user->roles, true );
}

function deliya_register_dashboard_menu() {
	add_menu_page(
		'Studio Dashboard',
		'Studio Dashboard',
		'edit_deliya_reservations',
		'deliya-dashboard',
		'__return_null', // Real content lives in the Events/Reservations submenus registered via show_in_menu.
		'dashicons-camera',
		3
	);

	// WordPress auto-adds a submenu duplicating the top-level slug's label; remove that duplicate.
	remove_submenu_page( 'deliya-dashboard', 'deliya-dashboard' );
}
add_action( 'admin_menu', 'deliya_register_dashboard_menu' );

/**
 * Staff accounts should never see core WordPress management screens.
 */
function deliya_restrict_admin_menu_for_staff() {
	if ( ! deliya_current_user_is_dashboard_staff() ) {
		return;
	}

	remove_menu_page( 'index.php' );
	remove_menu_page( 'edit.php' );
	remove_menu_page( 'upload.php' );
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'themes.php' );
	remove_menu_page( 'plugins.php' );
	remove_menu_page( 'users.php' );
	remove_menu_page( 'tools.php' );
	remove_menu_page( 'options-general.php' );
}
add_action( 'admin_menu', 'deliya_restrict_admin_menu_for_staff', 999 );

/**
 * Staff accounts land on the dashboard, not wp-admin's default homepage.
 */
function deliya_staff_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( isset( $user->roles ) && in_array( 'deliya_staff', (array) $user->roles, true ) ) {
		return admin_url( 'edit.php?post_type=deliya_reservation' );
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'deliya_staff_login_redirect', 10, 3 );
