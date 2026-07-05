<?php
/**
 * Custom columns for the Reservations list table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_columns( $columns ) {
	$columns['deliya_bill']    = 'Bill #';
	$columns['deliya_sheet']   = 'Sheet #';
	$columns['deliya_reg']     = 'Reg #';
	$columns['deliya_package'] = 'Package';
	$columns['deliya_status']  = 'Status';
	return $columns;
}
add_filter( 'manage_deliya_reservation_posts_columns', 'deliya_reservation_columns' );

function deliya_reservation_column_content( $column, $post_id ) {
	$package_labels = array( '1' => 'Single', '2' => 'Single + Family', '3' => 'Single + Family + Couple' );

	switch ( $column ) {
		case 'deliya_bill':
			echo esc_html( get_post_meta( $post_id, '_deliya_bill_number', true ) );
			break;
		case 'deliya_sheet':
			echo esc_html( get_post_meta( $post_id, '_deliya_sheet_number', true ) ?: '—' );
			break;
		case 'deliya_reg':
			echo esc_html( get_post_meta( $post_id, '_deliya_reg_number', true ) );
			break;
		case 'deliya_package':
			$package = get_post_meta( $post_id, '_deliya_package', true );
			echo esc_html( $package_labels[ $package ] ?? '—' );
			break;
		case 'deliya_status':
			echo esc_html( get_post_meta( $post_id, '_deliya_status', true ) ?: 'Reserved' );
			break;
	}
}
add_action( 'manage_deliya_reservation_posts_custom_column', 'deliya_reservation_column_content', 10, 2 );
