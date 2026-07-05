<?php
/**
 * Staff daily cash summary — personal running total for end-of-shift handover.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_staff_today_cash_total( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return 0.0;
	}

	$today_ids = get_posts( array(
		'post_type'      => 'deliya_reservation',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
		'date_query'     => array( array( 'after' => 'today midnight' ) ),
		'meta_query'     => array(
			array( 'key' => '_deliya_collected_by', 'value' => $user->display_name ),
		),
	) );

	$total = 0.0;
	foreach ( $today_ids as $id ) {
		$total += (float) get_post_meta( $id, '_deliya_cash_amount', true );
	}
	return $total;
}

function deliya_render_staff_cash_summary_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-deliya_reservation' !== $screen->id ) {
		return;
	}
	if ( ! deliya_current_user_is_dashboard_staff() ) {
		return;
	}

	$total = deliya_staff_today_cash_total( get_current_user_id() );
	echo '<div class="notice notice-info"><p>Cash collected by you today: <strong>' . esc_html( number_format( $total, 2 ) ) . '</strong></p></div>';
}
add_action( 'admin_notices', 'deliya_render_staff_cash_summary_notice' );
