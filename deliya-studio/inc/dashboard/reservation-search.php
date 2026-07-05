<?php
/**
 * Unified search: registration number -> sheet number -> bill number -> name.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_unified_search( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( 'deliya_reservation' !== $query->get( 'post_type' ) ) {
		return;
	}

	$search_term = $query->get( 's' );
	if ( '' === $search_term ) {
		return;
	}

	// Exact-match lookups take priority over WordPress's default fuzzy title search.
	foreach ( array( '_deliya_reg_number', '_deliya_sheet_number', '_deliya_bill_number' ) as $meta_key ) {
		$match = get_posts( array(
			'post_type'      => 'deliya_reservation',
			'posts_per_page' => -1,
			'post_status'    => 'any',
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => $meta_key, 'value' => $search_term ) ),
		) );
		if ( $match ) {
			$existing_post_in = $query->get( 'post__in' );
			if ( ! empty( $existing_post_in ) ) {
				$match = array_intersect( $match, $existing_post_in );
				$match = $match ? array_values( $match ) : array( 0 );
			}
			$query->set( 's', '' );
			$query->set( 'post__in', $match );
			return;
		}
	}
	// No exact match on any number field — fall through to WordPress's default title/content search.
}
add_action( 'pre_get_posts', 'deliya_reservation_unified_search' );
