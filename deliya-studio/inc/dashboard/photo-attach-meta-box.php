<?php
/**
 * Photo attach meta box for deliya_reservation — package-aware slots.
 * Follows the same wp.media() picker pattern as inc/meta-boxes.php's
 * portfolio after-image field.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_required_photo_slots( $package ) {
	$slots = array(
		array( 'key' => '_stage_photo_id', 'label' => 'Stage Photo (matched by sheet number)' ),
		array( 'key' => '_single_photo_id', 'label' => 'Single Photo' ),
	);
	if ( in_array( (string) $package, array( '2', '3' ), true ) ) {
		$slots[] = array( 'key' => '_family_photo_id', 'label' => 'Family Photo' );
	}
	if ( '3' === (string) $package ) {
		$slots[] = array( 'key' => '_couple_photo_id', 'label' => 'Couple Photo' );
	}
	return $slots;
}

function deliya_add_photo_attach_meta_box() {
	add_meta_box(
		'deliya_photo_attach',
		'Photos',
		'deliya_render_photo_attach_meta_box',
		'deliya_reservation',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_photo_attach_meta_box' );

function deliya_render_photo_attach_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_photo_attach', 'deliya_photo_attach_nonce' );

	$package = get_post_meta( $post->ID, '_deliya_package', true );
	if ( ! $package ) {
		echo '<p>Select and save a package in Reservation Details first.</p>';
		return;
	}

	foreach ( deliya_reservation_required_photo_slots( $package ) as $slot ) {
		$attachment_id = get_post_meta( $post->ID, $slot['key'], true );
		$image_url     = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) : '';
		?>
		<div class="deliya-photo-slot" style="margin-bottom:16px;">
			<p><strong><?php echo esc_html( $slot['label'] ); ?></strong></p>
			<div class="deliya-photo-preview" style="margin-bottom:6px;">
				<?php if ( $image_url ) : ?>
					<img src="<?php echo esc_url( $image_url ); ?>" style="max-width:150px;height:auto;display:block;">
				<?php endif; ?>
			</div>
			<input type="hidden" class="deliya-photo-id-input" name="<?php echo esc_attr( $slot['key'] ); ?>" value="<?php echo esc_attr( $attachment_id ); ?>">
			<button type="button" class="button deliya-photo-select-btn"><?php echo $attachment_id ? 'Replace Photo' : 'Select Photo'; ?></button>
		</div>
		<?php
	}
}

function deliya_save_photo_attach( $post_id ) {
	if ( ! isset( $_POST['deliya_photo_attach_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_photo_attach_nonce'], 'deliya_save_photo_attach' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_reservation', $post_id ) ) {
		return;
	}

	$package = get_post_meta( $post_id, '_deliya_package', true );
	if ( ! $package ) {
		return;
	}

	foreach ( deliya_reservation_required_photo_slots( $package ) as $slot ) {
		if ( isset( $_POST[ $slot['key'] ] ) ) {
			update_post_meta( $post_id, $slot['key'], (int) $_POST[ $slot['key'] ] );
		}
	}
}
add_action( 'save_post_deliya_reservation', 'deliya_save_photo_attach' );

function deliya_enqueue_photo_attach_assets( $hook ) {
	global $post_type;
	if ( 'deliya_reservation' !== $post_type ) {
		return;
	}
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'deliya-admin-reservations', DELIYA_URI . '/assets/js/admin-reservations.js', array( 'jquery' ), DELIYA_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'deliya_enqueue_photo_attach_assets' );
