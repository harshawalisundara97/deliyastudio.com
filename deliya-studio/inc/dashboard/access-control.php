<?php
/**
 * Restrict Studio Staff to their assigned events and reservations.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_restrict_dashboard_queries( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! deliya_current_user_is_dashboard_staff() ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	$user_id   = get_current_user_id();
	$allowed   = deliya_staff_assigned_events( $user_id );

	if ( 'deliya_event' === $post_type ) {
		$query->set( 'post__in', $allowed ? $allowed : array( 0 ) );
		return;
	}

	if ( 'deliya_reservation' === $post_type ) {
		if ( empty( $allowed ) ) {
			$query->set( 'post__in', array( 0 ) );
			return;
		}
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'     => '_deliya_event_id',
			'value'   => $allowed,
			'compare' => 'IN',
		);
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'deliya_restrict_dashboard_queries' );
