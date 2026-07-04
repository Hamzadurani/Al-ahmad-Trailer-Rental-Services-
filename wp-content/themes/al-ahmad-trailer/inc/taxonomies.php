<?php
/**
 * Custom taxonomies.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register taxonomies.
 */
function aat_register_taxonomies() {
	register_taxonomy(
		'aat_vehicle_type',
		'aat_vehicle',
		array(
			'labels'            => array(
				'name'          => __( 'Vehicle Types', 'al-ahmad-trailer' ),
				'singular_name' => __( 'Vehicle Type', 'al-ahmad-trailer' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'vehicle-type' ),
			'show_in_rest'      => true,
		)
	);

	register_taxonomy(
		'aat_service_category',
		'aat_service',
		array(
			'labels'            => array(
				'name'          => __( 'Service Categories', 'al-ahmad-trailer' ),
				'singular_name' => __( 'Service Category', 'al-ahmad-trailer' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'service-category' ),
			'show_in_rest'      => true,
		)
	);

	register_taxonomy(
		'aat_project_type',
		'aat_project',
		array(
			'labels'            => array(
				'name'          => __( 'Project Types', 'al-ahmad-trailer' ),
				'singular_name' => __( 'Project Type', 'al-ahmad-trailer' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'project-type' ),
		)
	);

	register_taxonomy(
		'aat_location',
		array( 'aat_vehicle', 'aat_service', 'post' ),
		array(
			'labels'            => array(
				'name'          => __( 'Locations', 'al-ahmad-trailer' ),
				'singular_name' => __( 'Location', 'al-ahmad-trailer' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'location' ),
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'aat_register_taxonomies' );
