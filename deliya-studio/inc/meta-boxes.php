<?php
/**
 * Admin meta boxes for Bookings and Portfolio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_add_meta_boxes() {
	add_meta_box( 'deliya_booking_details', 'Booking Details', 'deliya_render_booking_meta_box', 'deliya_booking', 'normal', 'high' );
	add_meta_box( 'deliya_portfolio_details', 'Project Details', 'deliya_render_portfolio_meta_box', 'deliya_portfolio', 'side', 'default' );
	add_meta_box( 'deliya_team_details', 'Team Member Details', 'deliya_render_team_meta_box', 'deliya_team', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'deliya_add_meta_boxes' );

function deliya_enqueue_media_for_meta_boxes( $hook ) {
	if ( 'post.php' === $hook || 'post-new.php' === $hook ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'deliya_enqueue_media_for_meta_boxes' );

function deliya_render_booking_meta_box( $post ) {
	$fields = array(
		'_deliya_name'           => 'Name',
		'_deliya_phone'          => 'Phone',
		'_deliya_email'          => 'Email',
		'_deliya_service'        => 'Service',
		'_deliya_organization'   => 'University / Company',
		'_deliya_preferred_date' => 'Preferred Date',
		'_deliya_message'        => 'Message',
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th style="text-align:left;width:180px;">' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';

	wp_nonce_field( 'deliya_save_booking_status', 'deliya_booking_status_nonce' );
	$status = get_post_meta( $post->ID, '_deliya_status', true );
	if ( ! $status ) {
		$status = 'New';
	}
	echo '<p><label for="deliya_status"><strong>Status:</strong></label> ';
	echo '<select name="deliya_status" id="deliya_status">';
	foreach ( array( 'New', 'Confirmed', 'Completed', 'Cancelled' ) as $opt ) {
		printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $opt ), selected( $status, $opt, false ) );
	}
	echo '</select></p>';
}

function deliya_render_portfolio_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_portfolio_meta', 'deliya_portfolio_meta_nonce' );
	$client      = get_post_meta( $post->ID, '_deliya_client', true );
	$date        = get_post_meta( $post->ID, '_deliya_project_date', true );
	$after_image = get_post_meta( $post->ID, '_deliya_after_image', true );
	echo '<p><label for="deliya_client"><strong>Client / University</strong></label><br>';
	echo '<input type="text" style="width:100%;" id="deliya_client" name="deliya_client" value="' . esc_attr( $client ) . '"></p>';
	echo '<p><label for="deliya_project_date"><strong>Project Date</strong></label><br>';
	echo '<input type="text" style="width:100%;" id="deliya_project_date" name="deliya_project_date" value="' . esc_attr( $date ) . '" placeholder="e.g. March 2026"></p>';
	echo '<p><label for="deliya_after_image"><strong>Before/After — "After" Image URL</strong></label><br>';
	echo '<small>Optional. The featured image is used as "before"; set this to show a comparison slider on the project page.</small><br>';
	echo '<input type="text" style="width:100%;" id="deliya_after_image" name="deliya_after_image" value="' . esc_attr( $after_image ) . '" placeholder="https://..."> ';
	echo '<button type="button" class="button" id="deliya_after_image_upload">Choose Image</button></p>';
	?>
	<script>
	jQuery( function ( $ ) {
		$( '#deliya_after_image_upload' ).on( 'click', function ( e ) {
			e.preventDefault();
			var frame = wp.media( { title: 'Select After Image', multiple: false } );
			frame.on( 'select', function () {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				$( '#deliya_after_image' ).val( attachment.url );
			} );
			frame.open();
		} );
	} );
	</script>
	<?php
}

function deliya_save_meta_boxes( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( isset( $_POST['deliya_booking_status_nonce'] ) && wp_verify_nonce( $_POST['deliya_booking_status_nonce'], 'deliya_save_booking_status' ) ) {
		if ( isset( $_POST['deliya_status'] ) ) {
			update_post_meta( $post_id, '_deliya_status', sanitize_text_field( wp_unslash( $_POST['deliya_status'] ) ) );
		}
	}

	if ( isset( $_POST['deliya_portfolio_meta_nonce'] ) && wp_verify_nonce( $_POST['deliya_portfolio_meta_nonce'], 'deliya_save_portfolio_meta' ) ) {
		if ( isset( $_POST['deliya_client'] ) ) {
			update_post_meta( $post_id, '_deliya_client', sanitize_text_field( wp_unslash( $_POST['deliya_client'] ) ) );
		}
		if ( isset( $_POST['deliya_project_date'] ) ) {
			update_post_meta( $post_id, '_deliya_project_date', sanitize_text_field( wp_unslash( $_POST['deliya_project_date'] ) ) );
		}
		if ( isset( $_POST['deliya_after_image'] ) ) {
			update_post_meta( $post_id, '_deliya_after_image', esc_url_raw( wp_unslash( $_POST['deliya_after_image'] ) ) );
		}
	}

	if ( isset( $_POST['deliya_team_meta_nonce'] ) && wp_verify_nonce( $_POST['deliya_team_meta_nonce'], 'deliya_save_team_meta' ) ) {
		if ( isset( $_POST['deliya_role'] ) ) {
			update_post_meta( $post_id, '_deliya_role', sanitize_text_field( wp_unslash( $_POST['deliya_role'] ) ) );
		}
	}
}
add_action( 'save_post', 'deliya_save_meta_boxes' );

function deliya_render_team_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_team_meta', 'deliya_team_meta_nonce' );
	$role = get_post_meta( $post->ID, '_deliya_role', true );
	echo '<p><label for="deliya_role"><strong>Role / Title</strong></label><br>';
	echo '<input type="text" style="width:100%;" id="deliya_role" name="deliya_role" value="' . esc_attr( $role ) . '" placeholder="e.g. Lead Photographer"></p>';
}

/**
 * Admin columns for Bookings list.
 */
function deliya_booking_columns( $columns ) {
	$columns = array(
		'cb'       => $columns['cb'],
		'title'    => 'Booking',
		'service'  => 'Service',
		'phone'    => 'Phone',
		'date_req' => 'Preferred Date',
		'status'   => 'Status',
		'date'     => 'Submitted',
	);
	return $columns;
}
add_filter( 'manage_deliya_booking_posts_columns', 'deliya_booking_columns' );

function deliya_booking_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'service':
			echo esc_html( get_post_meta( $post_id, '_deliya_service', true ) );
			break;
		case 'phone':
			echo esc_html( get_post_meta( $post_id, '_deliya_phone', true ) );
			break;
		case 'date_req':
			echo esc_html( get_post_meta( $post_id, '_deliya_preferred_date', true ) );
			break;
		case 'status':
			$status = get_post_meta( $post_id, '_deliya_status', true );
			echo '<strong>' . esc_html( $status ? $status : 'New' ) . '</strong>';
			break;
	}
}
add_action( 'manage_deliya_booking_posts_custom_column', 'deliya_booking_column_content', 10, 2 );
