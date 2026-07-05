<?php
/**
 * Review / Unmatched dashboard: flags reservations missing required photos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_register_review_page() {
	add_submenu_page(
		'deliya-dashboard',
		'Review / Unmatched',
		'Review / Unmatched',
		'edit_deliya_reservations',
		'deliya-review',
		'deliya_render_review_page'
	);
}
add_action( 'admin_menu', 'deliya_register_review_page' );

function deliya_reservation_missing_slots( $post_id ) {
	$package = get_post_meta( $post_id, '_deliya_package', true );
	if ( ! $package ) {
		return array();
	}
	$missing = array();
	foreach ( deliya_reservation_required_photo_slots( $package ) as $slot ) {
		if ( ! get_post_meta( $post_id, $slot['key'], true ) ) {
			$missing[] = $slot['label'];
		}
	}
	return $missing;
}

function deliya_render_review_page() {
	$reservations = get_posts( array(
		'post_type'      => 'deliya_reservation',
		'posts_per_page' => -1,
		'post_status'    => 'any',
	) );

	echo '<div class="wrap"><h1>Review / Unmatched</h1>';
	echo '<p>Reservations still missing a required photo for their package.</p>';
	echo '<table class="widefat"><thead><tr><th>Student</th><th>Bill #</th><th>Sheet #</th><th>Missing Photos</th><th></th></tr></thead><tbody>';

	$any_missing = false;

	foreach ( $reservations as $reservation ) {
		$missing = deliya_reservation_missing_slots( $reservation->ID );
		if ( empty( $missing ) ) {
			continue;
		}
		$any_missing = true;
		echo '<tr>';
		echo '<td>' . esc_html( $reservation->post_title ) . '</td>';
		echo '<td>' . esc_html( get_post_meta( $reservation->ID, '_deliya_bill_number', true ) ) . '</td>';
		echo '<td>' . esc_html( get_post_meta( $reservation->ID, '_deliya_sheet_number', true ) ?: '—' ) . '</td>';
		echo '<td>' . esc_html( implode( ', ', $missing ) ) . '</td>';
		echo '<td><a href="' . esc_url( get_edit_post_link( $reservation->ID ) ) . '">Attach photos</a></td>';
		echo '</tr>';
	}

	if ( ! $any_missing ) {
		echo '<tr><td colspan="5">Nothing missing — every reservation has all required photos attached.</td></tr>';
	}

	echo '</tbody></table></div>';
}
