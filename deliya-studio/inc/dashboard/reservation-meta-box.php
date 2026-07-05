<?php
/**
 * Meta box for deliya_reservation: core booking fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_statuses() {
	return array( 'Reserved', 'Photos Attached', 'Verified', 'Delivered' );
}

function deliya_add_reservation_meta_box() {
	add_meta_box(
		'deliya_reservation_details',
		'Reservation Details',
		'deliya_render_reservation_meta_box',
		'deliya_reservation',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_reservation_meta_box' );

function deliya_render_reservation_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_reservation_meta', 'deliya_reservation_meta_nonce' );

	$event_id     = get_post_meta( $post->ID, '_deliya_event_id', true );
	$mobile       = get_post_meta( $post->ID, '_deliya_mobile', true );
	$reg_number   = get_post_meta( $post->ID, '_deliya_reg_number', true );
	$package      = get_post_meta( $post->ID, '_deliya_package', true );
	$sheet_number = get_post_meta( $post->ID, '_deliya_sheet_number', true );
	$bill_number  = get_post_meta( $post->ID, '_deliya_bill_number', true );
	$cash_amount  = get_post_meta( $post->ID, '_deliya_cash_amount', true );
	$collected_by = get_post_meta( $post->ID, '_deliya_collected_by', true );
	$status       = get_post_meta( $post->ID, '_deliya_status', true );
	$status       = $status ? $status : 'Reserved';

	$events = get_posts( array( 'post_type' => 'deliya_event', 'posts_per_page' => -1, 'post_status' => 'any' ) );
	?>
	<p>
		<label for="deliya_student_name"><strong>Student name</strong></label><br>
		<input type="text" id="deliya_student_name" name="post_title" value="<?php echo esc_attr( $post->post_title ); ?>" class="widefat" required>
	</p>
	<p>
		<label for="deliya_event_id"><strong>University event</strong></label><br>
		<select id="deliya_event_id" name="deliya_event_id" required>
			<option value="">-- Select event --</option>
			<?php foreach ( $events as $event ) : ?>
				<option value="<?php echo esc_attr( $event->ID ); ?>" <?php selected( $event_id, $event->ID ); ?>><?php echo esc_html( $event->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="deliya_mobile"><strong>Mobile number</strong></label><br>
		<input type="tel" id="deliya_mobile" name="deliya_mobile" value="<?php echo esc_attr( $mobile ); ?>" required>
	</p>
	<p>
		<label for="deliya_reg_number"><strong>Registration number</strong></label><br>
		<input type="text" id="deliya_reg_number" name="deliya_reg_number" value="<?php echo esc_attr( $reg_number ); ?>" required>
	</p>
	<p>
		<label for="deliya_package"><strong>Package</strong></label><br>
		<select id="deliya_package" name="deliya_package" required>
			<option value="">-- Select package --</option>
			<option value="1" <?php selected( $package, '1' ); ?>>Package 1 &mdash; Single photo</option>
			<option value="2" <?php selected( $package, '2' ); ?>>Package 2 &mdash; Single + Family</option>
			<option value="3" <?php selected( $package, '3' ); ?>>Package 3 &mdash; Single + Family + Couple</option>
		</select>
	</p>
	<p>
		<label for="deliya_sheet_number"><strong>Mark sheet number</strong> (may be added later if not available yet)</label><br>
		<input type="text" id="deliya_sheet_number" name="deliya_sheet_number" value="<?php echo esc_attr( $sheet_number ); ?>">
	</p>
	<p>
		<label for="deliya_cash_amount"><strong>Cash amount collected</strong></label><br>
		<input type="number" step="0.01" min="0" id="deliya_cash_amount" name="deliya_cash_amount" value="<?php echo esc_attr( $cash_amount ); ?>" required>
	</p>
	<p>
		<strong>Bill number:</strong> <?php echo $bill_number ? esc_html( $bill_number ) : '(assigned automatically on save)'; ?><br>
		<strong>Collected by:</strong> <?php echo esc_html( $collected_by ? $collected_by : wp_get_current_user()->display_name ); ?><br>
		<strong>Status:</strong> <?php echo esc_html( $status ); ?>
	</p>
	<?php
}

function deliya_save_reservation_meta( $post_id ) {
	if ( ! isset( $_POST['deliya_reservation_meta_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_reservation_meta_nonce'], 'deliya_save_reservation_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_reservation', $post_id ) ) {
		return;
	}

	$event_id = isset( $_POST['deliya_event_id'] ) ? (int) $_POST['deliya_event_id'] : 0;
	if ( ! $event_id ) {
		return;
	}

	$sheet_number = isset( $_POST['deliya_sheet_number'] ) ? sanitize_text_field( wp_unslash( $_POST['deliya_sheet_number'] ) ) : '';

	if ( '' !== $sheet_number && deliya_sheet_number_exists( $event_id, $sheet_number, $post_id ) ) {
		add_filter( 'redirect_post_location', function( $location ) {
			return add_query_arg( 'deliya_sheet_duplicate', '1', $location );
		} );
		return; // Reject the save of this field's conflicting value — everything else still needs saving below, so we simply skip re-writing the sheet number.
	}

	update_post_meta( $post_id, '_deliya_event_id', $event_id );
	update_post_meta( $post_id, '_deliya_mobile', sanitize_text_field( wp_unslash( $_POST['deliya_mobile'] ?? '' ) ) );
	update_post_meta( $post_id, '_deliya_reg_number', sanitize_text_field( wp_unslash( $_POST['deliya_reg_number'] ?? '' ) ) );
	update_post_meta( $post_id, '_deliya_package', sanitize_text_field( wp_unslash( $_POST['deliya_package'] ?? '' ) ) );
	update_post_meta( $post_id, '_deliya_cash_amount', sanitize_text_field( wp_unslash( $_POST['deliya_cash_amount'] ?? '' ) ) );

	if ( '' !== $sheet_number ) {
		update_post_meta( $post_id, '_deliya_sheet_number', $sheet_number );
	}

	if ( ! get_post_meta( $post_id, '_deliya_bill_number', true ) ) {
		update_post_meta( $post_id, '_deliya_bill_number', deliya_generate_bill_number( $event_id ) );
	}

	if ( ! get_post_meta( $post_id, '_deliya_collected_by', true ) ) {
		update_post_meta( $post_id, '_deliya_collected_by', wp_get_current_user()->display_name );
	}

	if ( ! get_post_meta( $post_id, '_deliya_status', true ) ) {
		update_post_meta( $post_id, '_deliya_status', 'Reserved' );
	}
}
add_action( 'save_post_deliya_reservation', 'deliya_save_reservation_meta' );

/**
 * Show an admin notice when a sheet number duplicate was rejected.
 */
function deliya_reservation_admin_notices() {
	if ( isset( $_GET['deliya_sheet_duplicate'] ) ) {
		echo '<div class="notice notice-error"><p>That mark sheet number is already used by another reservation in this event. The rest of the reservation was saved, but the sheet number was not changed — please double-check and re-enter it.</p></div>';
	}
}
add_action( 'admin_notices', 'deliya_reservation_admin_notices' );
