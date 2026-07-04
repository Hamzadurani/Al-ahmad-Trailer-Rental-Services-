<?php
/**
 * Meta fields (ACF compatible + native fallback).
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register ACF field groups when ACF is active.
 */
function aat_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_aat_vehicle',
		'title'  => __( 'Vehicle Details', 'al-ahmad-trailer' ),
		'fields' => aat_get_vehicle_field_definitions(),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'aat_vehicle',
				),
			),
		),
	) );

	acf_add_local_field_group( array(
		'key'    => 'group_aat_service',
		'title'  => __( 'Service Details', 'al-ahmad-trailer' ),
		'fields' => aat_get_service_field_definitions(),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'aat_service',
				),
			),
		),
	) );
}
add_action( 'acf/init', 'aat_register_acf_fields' );

/**
 * Vehicle field definitions.
 *
 * @return array
 */
function aat_get_vehicle_field_definitions() {
	return array(
		array( 'key' => 'field_aat_short_desc', 'label' => 'Short Description', 'name' => 'aat_short_description', 'type' => 'textarea' ),
		array( 'key' => 'field_aat_capacity', 'label' => 'Capacity', 'name' => 'aat_capacity', 'type' => 'text' ),
		array( 'key' => 'field_aat_length', 'label' => 'Length', 'name' => 'aat_length', 'type' => 'text' ),
		array( 'key' => 'field_aat_width', 'label' => 'Width', 'name' => 'aat_width', 'type' => 'text' ),
		array( 'key' => 'field_aat_height', 'label' => 'Height', 'name' => 'aat_height', 'type' => 'text' ),
		array( 'key' => 'field_aat_weight', 'label' => 'Weight', 'name' => 'aat_weight', 'type' => 'text' ),
		array( 'key' => 'field_aat_daily', 'label' => 'Daily Price (AED)', 'name' => 'aat_daily_price', 'type' => 'number' ),
		array( 'key' => 'field_aat_weekly', 'label' => 'Weekly Price (AED)', 'name' => 'aat_weekly_price', 'type' => 'number' ),
		array( 'key' => 'field_aat_monthly', 'label' => 'Monthly Price (AED)', 'name' => 'aat_monthly_price', 'type' => 'number' ),
		array( 'key' => 'field_aat_availability', 'label' => 'Availability', 'name' => 'aat_availability', 'type' => 'select', 'choices' => array( 'available' => 'Available', 'booked' => 'Booked', 'maintenance' => 'Under Maintenance' ) ),
		array( 'key' => 'field_aat_features', 'label' => 'Features', 'name' => 'aat_features', 'type' => 'textarea' ),
		array( 'key' => 'field_aat_specs', 'label' => 'Specifications', 'name' => 'aat_specifications', 'type' => 'wysiwyg' ),
		array( 'key' => 'field_aat_gallery', 'label' => 'Gallery', 'name' => 'aat_gallery', 'type' => 'gallery' ),
		array( 'key' => 'field_aat_seo_title', 'label' => 'Meta Title', 'name' => 'aat_meta_title', 'type' => 'text' ),
		array( 'key' => 'field_aat_seo_desc', 'label' => 'Meta Description', 'name' => 'aat_meta_description', 'type' => 'textarea' ),
		array( 'key' => 'field_aat_seo_keys', 'label' => 'SEO Keywords', 'name' => 'aat_seo_keywords', 'type' => 'text' ),
	);
}

/**
 * Service field definitions.
 *
 * @return array
 */
function aat_get_service_field_definitions() {
	return array(
		array( 'key' => 'field_aat_svc_short', 'label' => 'Short Description', 'name' => 'aat_short_description', 'type' => 'textarea' ),
		array( 'key' => 'field_aat_svc_benefits', 'label' => 'Benefits', 'name' => 'aat_benefits', 'type' => 'wysiwyg' ),
		array( 'key' => 'field_aat_svc_process', 'label' => 'Process', 'name' => 'aat_process', 'type' => 'wysiwyg' ),
		array( 'key' => 'field_aat_svc_area', 'label' => 'Service Area', 'name' => 'aat_service_area', 'type' => 'textarea' ),
		array( 'key' => 'field_aat_svc_gallery', 'label' => 'Gallery', 'name' => 'aat_gallery', 'type' => 'gallery' ),
		array( 'key' => 'field_aat_svc_faqs', 'label' => 'FAQs', 'name' => 'aat_faqs', 'type' => 'repeater', 'sub_fields' => array(
			array( 'key' => 'field_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ),
			array( 'key' => 'field_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea' ),
		) ),
		array( 'key' => 'field_aat_svc_icon', 'label' => 'Icon Class', 'name' => 'aat_icon', 'type' => 'text', 'instructions' => 'CSS icon class e.g. icon-trailer' ),
		array( 'key' => 'field_aat_svc_seo_title', 'label' => 'Meta Title', 'name' => 'aat_meta_title', 'type' => 'text' ),
		array( 'key' => 'field_aat_svc_seo_desc', 'label' => 'Meta Description', 'name' => 'aat_meta_description', 'type' => 'textarea' ),
		array( 'key' => 'field_aat_svc_seo_keys', 'label' => 'SEO Keywords', 'name' => 'aat_seo_keywords', 'type' => 'text' ),
	);
}

/**
 * Native meta boxes fallback when ACF is not installed.
 */
function aat_register_native_meta_boxes() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	add_meta_box( 'aat_vehicle_details', __( 'Vehicle Details', 'al-ahmad-trailer' ), 'aat_vehicle_meta_box_cb', 'aat_vehicle', 'normal', 'high' );
	add_meta_box( 'aat_service_details', __( 'Service Details', 'al-ahmad-trailer' ), 'aat_service_meta_box_cb', 'aat_service', 'normal', 'high' );
	add_meta_box( 'aat_testimonial_details', __( 'Testimonial Details', 'al-ahmad-trailer' ), 'aat_testimonial_meta_box_cb', 'aat_testimonial', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'aat_register_native_meta_boxes' );

/**
 * Vehicle meta box callback.
 *
 * @param WP_Post $post Post object.
 */
function aat_vehicle_meta_box_cb( $post ) {
	wp_nonce_field( 'aat_save_vehicle_meta', 'aat_vehicle_nonce' );
	$fields = array(
		'short_description' => array( 'label' => 'Short Description', 'type' => 'textarea' ),
		'capacity'          => array( 'label' => 'Capacity', 'type' => 'text' ),
		'length'            => array( 'label' => 'Length', 'type' => 'text' ),
		'width'             => array( 'label' => 'Width', 'type' => 'text' ),
		'height'            => array( 'label' => 'Height', 'type' => 'text' ),
		'weight'            => array( 'label' => 'Weight', 'type' => 'text' ),
		'daily_price'       => array( 'label' => 'Daily Price (AED)', 'type' => 'number' ),
		'weekly_price'      => array( 'label' => 'Weekly Price (AED)', 'type' => 'number' ),
		'monthly_price'     => array( 'label' => 'Monthly Price (AED)', 'type' => 'number' ),
		'availability'      => array( 'label' => 'Availability', 'type' => 'select', 'options' => array( 'available' => 'Available', 'booked' => 'Booked', 'maintenance' => 'Under Maintenance' ) ),
		'features'          => array( 'label' => 'Features (one per line)', 'type' => 'textarea' ),
		'specifications'    => array( 'label' => 'Specifications', 'type' => 'textarea' ),
		'meta_title'        => array( 'label' => 'Meta Title', 'type' => 'text' ),
		'meta_description'  => array( 'label' => 'Meta Description', 'type' => 'textarea' ),
		'seo_keywords'      => array( 'label' => 'SEO Keywords', 'type' => 'text' ),
	);
	aat_render_meta_fields( $post->ID, $fields, 'aat_' );
}

/**
 * Service meta box callback.
 *
 * @param WP_Post $post Post object.
 */
function aat_service_meta_box_cb( $post ) {
	wp_nonce_field( 'aat_save_service_meta', 'aat_service_nonce' );
	$fields = array(
		'short_description' => array( 'label' => 'Short Description', 'type' => 'textarea' ),
		'benefits'          => array( 'label' => 'Benefits', 'type' => 'textarea' ),
		'process'           => array( 'label' => 'Process', 'type' => 'textarea' ),
		'service_area'      => array( 'label' => 'Service Area', 'type' => 'textarea' ),
		'icon'              => array( 'label' => 'Icon Class', 'type' => 'text' ),
		'meta_title'        => array( 'label' => 'Meta Title', 'type' => 'text' ),
		'meta_description'  => array( 'label' => 'Meta Description', 'type' => 'textarea' ),
		'seo_keywords'      => array( 'label' => 'SEO Keywords', 'type' => 'text' ),
	);
	aat_render_meta_fields( $post->ID, $fields, 'aat_' );
}

/**
 * Testimonial meta box.
 *
 * @param WP_Post $post Post object.
 */
function aat_testimonial_meta_box_cb( $post ) {
	wp_nonce_field( 'aat_save_testimonial_meta', 'aat_testimonial_nonce' );
	$fields = array(
		'client_name'  => array( 'label' => 'Client Name', 'type' => 'text' ),
		'company'      => array( 'label' => 'Company', 'type' => 'text' ),
		'rating'       => array( 'label' => 'Rating (1-5)', 'type' => 'number' ),
		'designation'  => array( 'label' => 'Designation', 'type' => 'text' ),
	);
	aat_render_meta_fields( $post->ID, $fields, 'aat_' );
}

/**
 * Render meta fields HTML.
 *
 * @param int    $post_id Post ID.
 * @param array  $fields  Fields config.
 * @param string $prefix  Meta prefix.
 */
function aat_render_meta_fields( $post_id, $fields, $prefix ) {
	echo '<div class="aat-meta-fields">';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post_id, $prefix . $key, true );
		echo '<p><label><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';
		switch ( $field['type'] ) {
			case 'textarea':
				echo '<textarea name="' . esc_attr( $prefix . $key ) . '" rows="4" style="width:100%">' . esc_textarea( $value ) . '</textarea>';
				break;
			case 'select':
				echo '<select name="' . esc_attr( $prefix . $key ) . '" style="width:100%">';
				foreach ( $field['options'] as $opt_val => $opt_label ) {
					echo '<option value="' . esc_attr( $opt_val ) . '" ' . selected( $value, $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
				}
				echo '</select>';
				break;
			default:
				echo '<input type="' . esc_attr( $field['type'] ) . '" name="' . esc_attr( $prefix . $key ) . '" value="' . esc_attr( $value ) . '" style="width:100%" />';
		}
		echo '</p>';
	}
	echo '</div>';
}

/**
 * Save vehicle meta.
 *
 * @param int $post_id Post ID.
 */
function aat_save_vehicle_meta( $post_id ) {
	if ( ! isset( $_POST['aat_vehicle_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aat_vehicle_nonce'] ) ), 'aat_save_vehicle_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	aat_save_meta_from_post( $post_id, array(
		'short_description', 'capacity', 'length', 'width', 'height', 'weight',
		'daily_price', 'weekly_price', 'monthly_price', 'availability',
		'features', 'specifications', 'meta_title', 'meta_description', 'seo_keywords',
	), 'aat_' );
}
add_action( 'save_post_aat_vehicle', 'aat_save_vehicle_meta' );

/**
 * Save service meta.
 *
 * @param int $post_id Post ID.
 */
function aat_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['aat_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aat_service_nonce'] ) ), 'aat_save_service_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	aat_save_meta_from_post( $post_id, array(
		'short_description', 'benefits', 'process', 'service_area', 'icon',
		'meta_title', 'meta_description', 'seo_keywords',
	), 'aat_' );
}
add_action( 'save_post_aat_service', 'aat_save_service_meta' );

/**
 * Save testimonial meta.
 *
 * @param int $post_id Post ID.
 */
function aat_save_testimonial_meta( $post_id ) {
	if ( ! isset( $_POST['aat_testimonial_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aat_testimonial_nonce'] ) ), 'aat_save_testimonial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	aat_save_meta_from_post( $post_id, array( 'client_name', 'company', 'rating', 'designation' ), 'aat_' );
}
add_action( 'save_post_aat_testimonial', 'aat_save_testimonial_meta' );

/**
 * Helper to save meta from POST.
 *
 * @param int    $post_id Post ID.
 * @param array  $keys    Meta keys.
 * @param string $prefix  Prefix.
 */
function aat_save_meta_from_post( $post_id, $keys, $prefix ) {
	foreach ( $keys as $key ) {
		$field = $prefix . $key;
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}

/**
 * Unified meta getter supporting ACF and native.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key without prefix.
 * @return mixed
 */
function aat_get_meta( $post_id, $key ) {
	if ( function_exists( 'get_field' ) ) {
		$acf = get_field( 'aat_' . $key, $post_id );
		if ( null !== $acf && false !== $acf && '' !== $acf ) {
			return $acf;
		}
	}
	return get_post_meta( $post_id, 'aat_' . $key, true );
}
