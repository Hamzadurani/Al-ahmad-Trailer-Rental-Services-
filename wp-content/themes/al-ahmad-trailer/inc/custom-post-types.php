<?php
/**
 * Custom Post Types registration.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register all custom post types.
 */
function aat_register_post_types() {
	$post_types = array(
		'aat_vehicle' => array(
			'labels' => array(
				'name'               => __( 'Vehicles', 'al-ahmad-trailer' ),
				'singular_name'      => __( 'Vehicle', 'al-ahmad-trailer' ),
				'add_new'            => __( 'Add Vehicle', 'al-ahmad-trailer' ),
				'add_new_item'       => __( 'Add New Vehicle', 'al-ahmad-trailer' ),
				'edit_item'          => __( 'Edit Vehicle', 'al-ahmad-trailer' ),
				'view_item'          => __( 'View Vehicle', 'al-ahmad-trailer' ),
				'search_items'       => __( 'Search Vehicles', 'al-ahmad-trailer' ),
				'not_found'          => __( 'No vehicles found.', 'al-ahmad-trailer' ),
				'menu_name'          => __( 'Fleet', 'al-ahmad-trailer' ),
			),
			'menu_icon'     => 'dashicons-car',
			'rewrite'       => array( 'slug' => 'fleet' ),
			'has_archive'   => true,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		),
		'aat_service' => array(
			'labels' => array(
				'name'               => __( 'Services', 'al-ahmad-trailer' ),
				'singular_name'      => __( 'Service', 'al-ahmad-trailer' ),
				'add_new'            => __( 'Add Service', 'al-ahmad-trailer' ),
				'add_new_item'       => __( 'Add New Service', 'al-ahmad-trailer' ),
				'edit_item'          => __( 'Edit Service', 'al-ahmad-trailer' ),
				'view_item'          => __( 'View Service', 'al-ahmad-trailer' ),
				'search_items'       => __( 'Search Services', 'al-ahmad-trailer' ),
				'not_found'          => __( 'No services found.', 'al-ahmad-trailer' ),
				'menu_name'          => __( 'Services', 'al-ahmad-trailer' ),
			),
			'menu_icon'     => 'dashicons-hammer',
			'rewrite'       => array( 'slug' => 'services' ),
			'has_archive'   => true,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		),
		'aat_project' => array(
			'labels' => array(
				'name'               => __( 'Projects', 'al-ahmad-trailer' ),
				'singular_name'      => __( 'Project', 'al-ahmad-trailer' ),
				'add_new'            => __( 'Add Project', 'al-ahmad-trailer' ),
				'menu_name'          => __( 'Projects', 'al-ahmad-trailer' ),
			),
			'menu_icon'     => 'dashicons-portfolio',
			'rewrite'       => array( 'slug' => 'projects' ),
			'has_archive'   => true,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		),
		'aat_testimonial' => array(
			'labels' => array(
				'name'               => __( 'Testimonials', 'al-ahmad-trailer' ),
				'singular_name'      => __( 'Testimonial', 'al-ahmad-trailer' ),
				'menu_name'          => __( 'Testimonials', 'al-ahmad-trailer' ),
			),
			'menu_icon'     => 'dashicons-format-quote',
			'rewrite'       => array( 'slug' => 'testimonials' ),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
		),
		'aat_faq' => array(
			'labels' => array(
				'name'               => __( 'FAQs', 'al-ahmad-trailer' ),
				'singular_name'      => __( 'FAQ', 'al-ahmad-trailer' ),
				'menu_name'          => __( 'FAQs', 'al-ahmad-trailer' ),
			),
			'menu_icon'     => 'dashicons-editor-help',
			'rewrite'       => array( 'slug' => 'faqs' ),
			'public'        => false,
			'show_ui'       => true,
			'supports'      => array( 'title', 'editor' ),
		),
		'aat_quote' => array(
			'labels' => array(
				'name'               => __( 'Quote Requests', 'al-ahmad-trailer' ),
				'singular_name'      => __( 'Quote Request', 'al-ahmad-trailer' ),
				'menu_name'          => __( 'Quotes', 'al-ahmad-trailer' ),
			),
			'menu_icon'     => 'dashicons-clipboard',
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => false,
			'capability_type' => 'post',
			'capabilities'  => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'  => true,
			'supports'      => array( 'title' ),
		),
	);

	foreach ( $post_types as $post_type => $args ) {
		$defaults = array(
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 20,
			'supports'           => array( 'title', 'editor' ),
		);

		register_post_type( $post_type, wp_parse_args( $args, $defaults ) );
	}
}
add_action( 'init', 'aat_register_post_types' );

/**
 * Get vehicle meta with default.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default.
 * @return mixed
 */
function aat_get_vehicle_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, 'aat_' . $key, true );
	return '' !== $value && null !== $value ? $value : $default;
}

/**
 * Get service meta.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default.
 * @return mixed
 */
function aat_get_service_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, 'aat_' . $key, true );
	return '' !== $value && null !== $value ? $value : $default;
}

/**
 * Get quote meta.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default.
 * @return mixed
 */
function aat_get_quote_meta( $post_id, $key, $default = '' ) {
	return get_post_meta( $post_id, 'aat_quote_' . $key, true ) ?: $default;
}
