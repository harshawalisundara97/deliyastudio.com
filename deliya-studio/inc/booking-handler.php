<?php
/**
 * Booking form submission handler (AJAX, works for logged-in and guest visitors).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_handle_booking_submit() {
	check_ajax_referer( 'deliya_booking_nonce', 'nonce' );

	// Honeypot check.
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error( array( 'message' => 'Spam detected.' ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$org     = isset( $_POST['organization'] ) ? sanitize_text_field( wp_unslash( $_POST['organization'] ) ) : '';
	$date    = isset( $_POST['preferred_date'] ) ? sanitize_text_field( wp_unslash( $_POST['preferred_date'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( empty( $name ) || empty( $phone ) || empty( $service ) ) {
		wp_send_json_error( array( 'message' => 'Please fill in your name, phone number, and service type.' ) );
	}

	if ( ! empty( $email ) && ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
	}

	$booking_id = wp_insert_post( array(
		'post_type'   => 'deliya_booking',
		'post_title'  => sprintf( '%s — %s (%s)', $name, $service, $date ? $date : 'no date given' ),
		'post_status' => 'publish',
	) );

	if ( is_wp_error( $booking_id ) || ! $booking_id ) {
		wp_send_json_error( array( 'message' => 'Something went wrong. Please try again or contact us directly.' ) );
	}

	update_post_meta( $booking_id, '_deliya_name', $name );
	update_post_meta( $booking_id, '_deliya_phone', $phone );
	update_post_meta( $booking_id, '_deliya_email', $email );
	update_post_meta( $booking_id, '_deliya_service', $service );
	update_post_meta( $booking_id, '_deliya_organization', $org );
	update_post_meta( $booking_id, '_deliya_preferred_date', $date );
	update_post_meta( $booking_id, '_deliya_message', $message );
	update_post_meta( $booking_id, '_deliya_status', 'New' );

	// Notify the studio.
	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( '[Deliya Studio] New booking request — %s', $name );
	$body        = "A new booking request has come in:\n\n"
		. "Name: {$name}\n"
		. "Phone: {$phone}\n"
		. "Email: {$email}\n"
		. "Service: {$service}\n"
		. "University/Company: {$org}\n"
		. "Preferred Date: {$date}\n"
		. "Message: {$message}\n\n"
		. 'View in admin: ' . admin_url( 'post.php?post=' . $booking_id . '&action=edit' );

	wp_mail( $admin_email, $subject, $body );

	wp_send_json_success( array( 'message' => "Thank you, {$name}! Your booking request has been received. We'll contact you shortly to confirm the details." ) );
}
add_action( 'wp_ajax_deliya_submit_booking', 'deliya_handle_booking_submit' );
add_action( 'wp_ajax_nopriv_deliya_submit_booking', 'deliya_handle_booking_submit' );

/**
 * General contact form handler.
 */
function deliya_handle_contact_submit() {
	check_ajax_referer( 'deliya_booking_nonce', 'nonce' );

	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error( array( 'message' => 'Spam detected.' ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( empty( $name ) || empty( $message ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please fill in all fields with a valid email.' ) );
	}

	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( '[Deliya Studio] New contact message from %s', $name );
	$body        = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";

	wp_mail( $admin_email, $subject, $body, array( 'Reply-To: ' . $email ) );

	wp_send_json_success( array( 'message' => "Thanks {$name}, your message has been sent. We'll reply soon." ) );
}
add_action( 'wp_ajax_deliya_submit_contact', 'deliya_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_deliya_submit_contact', 'deliya_handle_contact_submit' );
