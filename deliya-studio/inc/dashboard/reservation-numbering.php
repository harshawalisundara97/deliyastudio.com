<?php
/**
 * Bill number generation and sheet/bill uniqueness checks, scoped per event.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_generate_bill_number( $event_id ) {
	$counter = (int) get_post_meta( $event_id, '_deliya_bill_counter', true );
	$counter++;
	update_post_meta( $event_id, '_deliya_bill_counter', $counter );
	return $counter;
}

function deliya_reservation_meta_exists( $event_id, $meta_key, $value, $exclude_reservation_id = 0 ) {
	$query = new WP_Query( array(
		'post_type'      => 'deliya_reservation',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post__not_in'   => array( (int) $exclude_reservation_id ),
		'meta_query'     => array(
			'relation' => 'AND',
			array( 'key' => '_deliya_event_id', 'value' => (int) $event_id ),
			array( 'key' => $meta_key, 'value' => (string) $value ),
		),
	) );
	return $query->have_posts();
}

function deliya_sheet_number_exists( $event_id, $sheet_number, $exclude_reservation_id = 0 ) {
	return deliya_reservation_meta_exists( $event_id, '_deliya_sheet_number', $sheet_number, $exclude_reservation_id );
}
