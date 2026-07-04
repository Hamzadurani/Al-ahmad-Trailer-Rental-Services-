<?php
/**
 * AJAX form handlers.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register AJAX actions.
 */
function aat_register_ajax_handlers() {
	add_action( 'wp_ajax_aat_contact_form', 'aat_handle_contact_form' );
	add_action( 'wp_ajax_nopriv_aat_contact_form', 'aat_handle_contact_form' );
	add_action( 'wp_ajax_aat_quote_form', 'aat_handle_quote_form' );
	add_action( 'wp_ajax_nopriv_aat_quote_form', 'aat_handle_quote_form' );
	add_action( 'wp_ajax_aat_quick_inquiry', 'aat_handle_quick_inquiry' );
	add_action( 'wp_ajax_nopriv_aat_quick_inquiry', 'aat_handle_quick_inquiry' );
}
add_action( 'init', 'aat_register_ajax_handlers' );

/**
 * Verify AJAX request security.
 *
 * @return bool
 */
function aat_verify_ajax_request() {
	if ( ! check_ajax_referer( 'aat_ajax_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed.', 'al-ahmad-trailer' ) ), 403 );
	}

	// Honeypot spam protection.
	if ( ! empty( $_POST['aat_website'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Spam detected.', 'al-ahmad-trailer' ) ), 400 );
	}

	return true;
}

/**
 * Sanitize contact fields.
 *
 * @return array|WP_Error
 */
function aat_sanitize_contact_fields() {
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
		return new WP_Error( 'missing_fields', __( 'Please fill in all required fields.', 'al-ahmad-trailer' ) );
	}

	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'al-ahmad-trailer' ) );
	}

	return compact( 'name', 'email', 'phone', 'subject', 'message' );
}

/**
 * Handle contact form submission.
 */
function aat_handle_contact_form() {
	aat_verify_ajax_request();

	$data = aat_sanitize_contact_fields();
	if ( is_wp_error( $data ) ) {
		wp_send_json_error( array( 'message' => $data->get_error_message() ), 400 );
	}

	$to      = aat_get_email();
	$subject = sprintf( '[%s] %s', get_bloginfo( 'name' ), $data['subject'] ?: __( 'Contact Form', 'al-ahmad-trailer' ) );
	$body    = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\n\nMessage:\n%s",
		$data['name'],
		$data['email'],
		$data['phone'],
		$data['message']
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => __( 'Failed to send email. Please call us directly.', 'al-ahmad-trailer' ) ), 500 );
	}

	wp_send_json_success( array( 'message' => __( 'Thank you! Your message has been sent successfully.', 'al-ahmad-trailer' ) ) );
}

/**
 * Handle quote form submission.
 */
function aat_handle_quote_form() {
	aat_verify_ajax_request();

	$fields = array(
		'customer_name'    => 'sanitize_text_field',
		'company'          => 'sanitize_text_field',
		'email'            => 'sanitize_email',
		'phone'            => 'sanitize_text_field',
		'pickup_location'  => 'sanitize_text_field',
		'dropoff_location' => 'sanitize_text_field',
		'material_details' => 'sanitize_textarea_field',
		'vehicle_required' => 'sanitize_text_field',
		'rental_duration'  => 'sanitize_text_field',
		'message'          => 'sanitize_textarea_field',
	);

	$data = array();
	foreach ( $fields as $key => $callback ) {
		$data[ $key ] = isset( $_POST[ $key ] ) ? call_user_func( $callback, wp_unslash( $_POST[ $key ] ) ) : '';
	}

	if ( empty( $data['customer_name'] ) || empty( $data['email'] ) || empty( $data['phone'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in all required fields.', 'al-ahmad-trailer' ) ), 400 );
	}

	if ( ! is_email( $data['email'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'al-ahmad-trailer' ) ), 400 );
	}

	$quote_id = aat_create_quote( $data );

	if ( is_wp_error( $quote_id ) ) {
		wp_send_json_error( array( 'message' => $quote_id->get_error_message() ), 500 );
	}

	// Email notification.
	$to      = aat_get_email();
	$subject = sprintf( '[%s] New Quote Request #%d', get_bloginfo( 'name' ), $quote_id );
	$body    = aat_format_quote_email( $data, $quote_id );
	wp_mail( $to, $subject, $body, array( 'Content-Type: text/plain; charset=UTF-8' ) );

	wp_send_json_success( array(
		'message'  => __( 'Thank you! Your quote request has been submitted. Our team will contact you shortly.', 'al-ahmad-trailer' ),
		'quote_id' => $quote_id,
	) );
}

/**
 * Handle quick inquiry.
 */
function aat_handle_quick_inquiry() {
	aat_verify_ajax_request();

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';

	if ( empty( $name ) || empty( $phone ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your name and phone number.', 'al-ahmad-trailer' ) ), 400 );
	}

	$data = array(
		'customer_name'    => $name,
		'company'          => '',
		'email'            => '',
		'phone'            => $phone,
		'pickup_location'  => '',
		'dropoff_location' => '',
		'material_details' => $service,
		'vehicle_required' => $service,
		'rental_duration'  => '',
		'message'          => __( 'Quick inquiry from contact page.', 'al-ahmad-trailer' ),
	);

	$quote_id = aat_create_quote( $data );

	if ( is_wp_error( $quote_id ) ) {
		wp_send_json_error( array( 'message' => $quote_id->get_error_message() ), 500 );
	}

	wp_send_json_success( array( 'message' => __( 'Thank you! We will call you back shortly.', 'al-ahmad-trailer' ) ) );
}

/**
 * Create quote post.
 *
 * @param array $data Quote data.
 * @return int|WP_Error
 */
function aat_create_quote( $data ) {
	$title = sprintf(
		'%s - %s',
		$data['customer_name'],
		current_time( 'Y-m-d H:i' )
	);

	$quote_id = wp_insert_post( array(
		'post_type'   => 'aat_quote',
		'post_title'  => sanitize_text_field( $title ),
		'post_status' => 'publish',
	), true );

	if ( is_wp_error( $quote_id ) ) {
		return $quote_id;
	}

	foreach ( $data as $key => $value ) {
		update_post_meta( $quote_id, 'aat_quote_' . $key, $value );
	}

	update_post_meta( $quote_id, 'aat_quote_status', 'pending' );
	update_post_meta( $quote_id, 'aat_quote_date', current_time( 'mysql' ) );

	return $quote_id;
}

/**
 * Format quote email body.
 *
 * @param array $data     Quote data.
 * @param int   $quote_id Quote ID.
 * @return string
 */
function aat_format_quote_email( $data, $quote_id ) {
	$lines = array(
		'New Quote Request #' . $quote_id,
		'',
		'Customer: ' . $data['customer_name'],
		'Company: ' . $data['company'],
		'Email: ' . $data['email'],
		'Phone: ' . $data['phone'],
		'Pickup: ' . $data['pickup_location'],
		'Dropoff: ' . $data['dropoff_location'],
		'Material: ' . $data['material_details'],
		'Vehicle: ' . $data['vehicle_required'],
		'Duration: ' . $data['rental_duration'],
		'Message: ' . $data['message'],
		'',
		'View in admin: ' . admin_url( 'post.php?post=' . $quote_id . '&action=edit' ),
	);
	return implode( "\n", $lines );
}
