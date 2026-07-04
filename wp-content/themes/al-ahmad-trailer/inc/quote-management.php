<?php
/**
 * Quote management in admin.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Quote status labels.
 *
 * @return array
 */
function aat_quote_statuses() {
	return array(
		'pending'   => __( 'Pending', 'al-ahmad-trailer' ),
		'approved'  => __( 'Approved', 'al-ahmad-trailer' ),
		'completed' => __( 'Completed', 'al-ahmad-trailer' ),
	);
}

/**
 * Add quote meta box.
 */
function aat_quote_meta_boxes() {
	add_meta_box(
		'aat_quote_details',
		__( 'Quote Details', 'al-ahmad-trailer' ),
		'aat_quote_details_cb',
		'aat_quote',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'aat_quote_meta_boxes' );

/**
 * Quote details meta box.
 *
 * @param WP_Post $post Post.
 */
function aat_quote_details_cb( $post ) {
	wp_nonce_field( 'aat_save_quote', 'aat_quote_nonce' );

	$fields = array(
		'customer_name'    => __( 'Customer Name', 'al-ahmad-trailer' ),
		'company'          => __( 'Company', 'al-ahmad-trailer' ),
		'email'            => __( 'Email', 'al-ahmad-trailer' ),
		'phone'            => __( 'Phone', 'al-ahmad-trailer' ),
		'pickup_location'  => __( 'Pickup Location', 'al-ahmad-trailer' ),
		'dropoff_location' => __( 'Dropoff Location', 'al-ahmad-trailer' ),
		'material_details' => __( 'Material Details', 'al-ahmad-trailer' ),
		'vehicle_required' => __( 'Vehicle Required', 'al-ahmad-trailer' ),
		'rental_duration'  => __( 'Rental Duration', 'al-ahmad-trailer' ),
		'message'          => __( 'Message', 'al-ahmad-trailer' ),
	);

	echo '<table class="form-table aat-quote-table">';
	foreach ( $fields as $key => $label ) {
		$value = aat_get_quote_meta( $post->ID, $key );
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}

	$status = aat_get_quote_meta( $post->ID, 'status', 'pending' );
	echo '<tr><th>' . esc_html__( 'Status', 'al-ahmad-trailer' ) . '</th><td>';
	echo '<select name="aat_quote_status">';
	foreach ( aat_quote_statuses() as $val => $lbl ) {
		echo '<option value="' . esc_attr( $val ) . '" ' . selected( $status, $val, false ) . '>' . esc_html( $lbl ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '</table>';
}

/**
 * Save quote status.
 *
 * @param int $post_id Post ID.
 */
function aat_save_quote_status( $post_id ) {
	if ( ! isset( $_POST['aat_quote_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aat_quote_nonce'] ) ), 'aat_save_quote' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['aat_quote_status'] ) ) {
		update_post_meta( $post_id, 'aat_quote_status', sanitize_text_field( wp_unslash( $_POST['aat_quote_status'] ) ) );
	}
}
add_action( 'save_post_aat_quote', 'aat_save_quote_status' );

/**
 * Admin columns for quotes.
 *
 * @param array $columns Columns.
 * @return array
 */
function aat_quote_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => __( 'Quote', 'al-ahmad-trailer' ),
		'customer' => __( 'Customer', 'al-ahmad-trailer' ),
		'phone'    => __( 'Phone', 'al-ahmad-trailer' ),
		'vehicle'  => __( 'Vehicle', 'al-ahmad-trailer' ),
		'status'   => __( 'Status', 'al-ahmad-trailer' ),
		'date'     => __( 'Date', 'al-ahmad-trailer' ),
	);
}
add_filter( 'manage_aat_quote_posts_columns', 'aat_quote_columns' );

/**
 * Render quote column content.
 *
 * @param string $column  Column name.
 * @param int    $post_id Post ID.
 */
function aat_quote_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'customer':
			echo esc_html( aat_get_quote_meta( $post_id, 'customer_name' ) );
			break;
		case 'phone':
			echo esc_html( aat_get_quote_meta( $post_id, 'phone' ) );
			break;
		case 'vehicle':
			echo esc_html( aat_get_quote_meta( $post_id, 'vehicle_required' ) );
			break;
		case 'status':
			$status = aat_get_quote_meta( $post_id, 'status', 'pending' );
			echo '<span class="aat-status aat-status-' . esc_attr( $status ) . '">' . esc_html( aat_quote_statuses()[ $status ] ?? $status ) . '</span>';
			break;
	}
}
add_action( 'manage_aat_quote_posts_custom_column', 'aat_quote_column_content', 10, 2 );

/**
 * Export quotes CSV.
 */
function aat_export_quotes_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized.', 'al-ahmad-trailer' ) );
	}

	check_admin_referer( 'aat_export_quotes' );

	$quotes = get_posts( array(
		'post_type'      => 'aat_quote',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	) );

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=quotes-' . gmdate( 'Y-m-d' ) . '.csv' );

	$output = fopen( 'php://output', 'w' );
	fputcsv( $output, array( 'ID', 'Date', 'Customer', 'Company', 'Email', 'Phone', 'Pickup', 'Dropoff', 'Material', 'Vehicle', 'Duration', 'Status', 'Message' ) );

	foreach ( $quotes as $quote ) {
		fputcsv( $output, array(
			$quote->ID,
			get_the_date( 'Y-m-d H:i', $quote ),
			aat_get_quote_meta( $quote->ID, 'customer_name' ),
			aat_get_quote_meta( $quote->ID, 'company' ),
			aat_get_quote_meta( $quote->ID, 'email' ),
			aat_get_quote_meta( $quote->ID, 'phone' ),
			aat_get_quote_meta( $quote->ID, 'pickup_location' ),
			aat_get_quote_meta( $quote->ID, 'dropoff_location' ),
			aat_get_quote_meta( $quote->ID, 'material_details' ),
			aat_get_quote_meta( $quote->ID, 'vehicle_required' ),
			aat_get_quote_meta( $quote->ID, 'rental_duration' ),
			aat_get_quote_meta( $quote->ID, 'status', 'pending' ),
			aat_get_quote_meta( $quote->ID, 'message' ),
		) );
	}

	fclose( $output );
	exit;
}
add_action( 'admin_post_aat_export_quotes', 'aat_export_quotes_csv' );

/**
 * Vehicle admin columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function aat_vehicle_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $val ) {
		$new[ $key ] = $val;
		if ( 'title' === $key ) {
			$new['capacity'] = __( 'Capacity', 'al-ahmad-trailer' );
			$new['daily']    = __( 'Daily (AED)', 'al-ahmad-trailer' );
			$new['status']   = __( 'Availability', 'al-ahmad-trailer' );
		}
	}
	return $new;
}
add_filter( 'manage_aat_vehicle_posts_columns', 'aat_vehicle_columns' );

/**
 * Vehicle column content.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function aat_vehicle_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'capacity':
			echo esc_html( aat_get_meta( $post_id, 'capacity' ) );
			break;
		case 'daily':
			echo esc_html( aat_get_meta( $post_id, 'daily_price' ) );
			break;
		case 'status':
			echo esc_html( ucfirst( aat_get_meta( $post_id, 'availability' ) ?: 'available' ) );
			break;
	}
}
add_action( 'manage_aat_vehicle_posts_custom_column', 'aat_vehicle_column_content', 10, 2 );
