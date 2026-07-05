<?php
/**
 * Meta box for deliya_event: university, visit dates, package pricing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_event_package_price( $event_id, $package_number ) {
	return get_post_meta( $event_id, '_deliya_price_package_' . (int) $package_number, true );
}

function deliya_add_event_meta_box() {
	add_meta_box(
		'deliya_event_details',
		'Event Details',
		'deliya_render_event_meta_box',
		'deliya_event',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_event_meta_box' );

function deliya_render_event_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_event_meta', 'deliya_event_meta_nonce' );

	$university   = get_post_meta( $post->ID, '_deliya_university', true );
	$visit_start  = get_post_meta( $post->ID, '_deliya_visit_start', true );
	$visit_end    = get_post_meta( $post->ID, '_deliya_visit_end', true );
	$price_1      = get_post_meta( $post->ID, '_deliya_price_package_1', true );
	$price_2      = get_post_meta( $post->ID, '_deliya_price_package_2', true );
	$price_3      = get_post_meta( $post->ID, '_deliya_price_package_3', true );
	?>
	<p>
		<label for="deliya_university"><strong>University</strong></label><br>
		<input type="text" id="deliya_university" name="deliya_university" value="<?php echo esc_attr( $university ); ?>" class="widefat">
	</p>
	<p>
		<label for="deliya_visit_start"><strong>Visit start date</strong></label><br>
		<input type="date" id="deliya_visit_start" name="deliya_visit_start" value="<?php echo esc_attr( $visit_start ); ?>">
		<label for="deliya_visit_end" style="margin-left:20px;"><strong>Visit end date</strong></label><br>
		<input type="date" id="deliya_visit_end" name="deliya_visit_end" value="<?php echo esc_attr( $visit_end ); ?>">
	</p>
	<p><strong>Package prices for this event</strong></p>
	<p>
		<label for="deliya_price_package_1">Package 1 &mdash; Single photo</label><br>
		<input type="number" step="0.01" min="0" id="deliya_price_package_1" name="deliya_price_package_1" value="<?php echo esc_attr( $price_1 ); ?>">
	</p>
	<p>
		<label for="deliya_price_package_2">Package 2 &mdash; Single + Family</label><br>
		<input type="number" step="0.01" min="0" id="deliya_price_package_2" name="deliya_price_package_2" value="<?php echo esc_attr( $price_2 ); ?>">
	</p>
	<p>
		<label for="deliya_price_package_3">Package 3 &mdash; Single + Family + Couple</label><br>
		<input type="number" step="0.01" min="0" id="deliya_price_package_3" name="deliya_price_package_3" value="<?php echo esc_attr( $price_3 ); ?>">
	</p>
	<?php
}

function deliya_save_event_meta( $post_id ) {
	if ( ! isset( $_POST['deliya_event_meta_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_event_meta_nonce'], 'deliya_save_event_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_event', $post_id ) ) {
		return;
	}

	$fields = array( 'deliya_university', 'deliya_visit_start', 'deliya_visit_end' );
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}

	foreach ( array( 1, 2, 3 ) as $n ) {
		$key = 'deliya_price_package_' . $n;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_' . $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_deliya_event', 'deliya_save_event_meta' );
