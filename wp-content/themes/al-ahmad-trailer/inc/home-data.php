<?php
/**
 * Home page data helpers.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default specs for fleet showcase cards.
 *
 * @param string $category trailer|crane|pickup.
 * @return array
 */
function aat_get_fleet_card_spec_defaults( $category ) {
	$defaults = array(
		'trailer' => array(
			'capacity' => __( 'Up to 40 Tons', 'al-ahmad-trailer' ),
			'area'     => __( 'Abu Dhabi • Musaffah • UAE', 'al-ahmad-trailer' ),
			'rental'   => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ),
			'operator' => __( 'Experienced Driver Available', 'al-ahmad-trailer' ),
		),
		'crane'   => array(
			'capacity' => __( 'Up to 100 Tons', 'al-ahmad-trailer' ),
			'area'     => __( 'Abu Dhabi • Musaffah • UAE', 'al-ahmad-trailer' ),
			'rental'   => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ),
			'operator' => __( 'Certified Operator Included', 'al-ahmad-trailer' ),
		),
		'pickup'  => array(
			'capacity' => __( 'Up to 10 Tons', 'al-ahmad-trailer' ),
			'area'     => __( 'Abu Dhabi • Musaffah • UAE', 'al-ahmad-trailer' ),
			'rental'   => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ),
			'operator' => __( 'Experienced Driver Available', 'al-ahmad-trailer' ),
		),
	);

	return $defaults[ $category ] ?? $defaults['trailer'];
}

/**
 * Build fleet card specs from vehicle meta.
 *
 * @param int    $post_id  Vehicle ID.
 * @param string $category Category key.
 * @return array
 */
function aat_get_fleet_card_specs( $post_id, $category ) {
	$specs = aat_get_fleet_card_spec_defaults( $category );

	if ( ! $post_id ) {
		return $specs;
	}

	$capacity = aat_get_meta( $post_id, 'capacity' );
	if ( $capacity ) {
		$specs['capacity'] = stripos( $capacity, 'ton' ) !== false
			? $capacity
			: sprintf(
				/* translators: %s: capacity value */
				__( 'Up to %s', 'al-ahmad-trailer' ),
				$capacity
			);
	}

	return $specs;
}

/**
 * Map vehicle taxonomy slug to homepage fleet group.
 *
 * @param string $type_slug Term slug.
 * @return string trailer|crane|pickup.
 */
function aat_resolve_fleet_group( $type_slug ) {
	$type_slug = strtolower( (string) $type_slug );

	if ( in_array( $type_slug, array( 'flatbed', 'lowbed', 'extended' ), true ) ) {
		return 'trailer';
	}
	if ( false !== strpos( $type_slug, 'crane' ) ) {
		return 'crane';
	}
	if ( false !== strpos( $type_slug, 'pickup' ) ) {
		return 'pickup';
	}

	return 'trailer';
}

/**
 * Fleet filter tabs for homepage showcase.
 *
 * @return array
 */
function aat_get_home_fleet_filter_tabs() {
	return array(
		array(
			'slug'  => 'all',
			'label' => __( 'All', 'al-ahmad-trailer' ),
		),
		array(
			'slug'  => 'trailer',
			'label' => __( 'Trailers', 'al-ahmad-trailer' ),
		),
		array(
			'slug'  => 'crane',
			'label' => __( 'Mobile Cranes', 'al-ahmad-trailer' ),
		),
		array(
			'slug'  => 'pickup',
			'label' => __( 'Pickups', 'al-ahmad-trailer' ),
		),
		array(
			'slug'  => 'equipment',
			'label' => __( 'Heavy Equipment', 'al-ahmad-trailer' ),
		),
		array(
			'slug'  => 'recovery',
			'label' => __( 'Recovery', 'al-ahmad-trailer' ),
		),
	);
}

/**
 * Detail rows for industrial fleet cards.
 *
 * @param int    $post_id Vehicle ID.
 * @param string $group   Fleet group key.
 * @return array
 */
function aat_get_fleet_card_detail_rows( $post_id, $group ) {
	$defaults = aat_get_fleet_card_spec_defaults( $group );
	$capacity = $post_id ? aat_get_meta( $post_id, 'capacity' ) : '';
	$length   = $post_id ? aat_get_meta( $post_id, 'length' ) : '';

	if ( ! $capacity ) {
		$capacity = preg_replace( '/^Up to\s+/i', '', $defaults['capacity'] );
	}

	if ( 'crane' === $group ) {
		return array(
			array(
				'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ),
				'value' => $capacity,
			),
			array(
				'label' => __( 'Max Reach', 'al-ahmad-trailer' ),
				'value' => $length ?: '42m',
			),
			array(
				'label' => __( 'Operator', 'al-ahmad-trailer' ),
				'value' => $defaults['operator'],
			),
		);
	}

	if ( 'pickup' === $group ) {
		return array(
			array(
				'label' => __( 'Load Capacity', 'al-ahmad-trailer' ),
				'value' => $capacity,
			),
			array(
				'label' => __( 'Body Length', 'al-ahmad-trailer' ),
				'value' => $length ?: '6m',
			),
			array(
				'label' => __( 'Driver', 'al-ahmad-trailer' ),
				'value' => $defaults['operator'],
			),
		);
	}

	return array(
		array(
			'label' => __( 'Capacity', 'al-ahmad-trailer' ),
			'value' => $capacity,
		),
		array(
			'label' => __( 'Trailer Length', 'al-ahmad-trailer' ),
			'value' => $length ?: '12m',
		),
		array(
			'label' => __( 'Driver', 'al-ahmad-trailer' ),
			'value' => $defaults['operator'],
		),
	);
}

/**
 * Format a fleet card payload.
 *
 * @param int    $post_id Post ID (0 for fallback).
 * @param string $group   Fleet group.
 * @param array  $overrides Optional overrides.
 * @return array
 */
function aat_format_home_fleet_card( $post_id, $group, $overrides = array() ) {
	if ( $post_id ) {
		$card = array(
			'id'     => $post_id,
			'type'   => $group,
			'title'  => get_the_title( $post_id ),
			'desc'   => aat_get_meta( $post_id, 'short_description' ) ?: get_the_excerpt( $post_id ),
			'image'  => aat_get_vehicle_image_hd( $post_id ),
			'link'   => get_permalink( $post_id ),
			'badge'  => __( 'Abu Dhabi', 'al-ahmad-trailer' ),
			'rental' => __( 'Daily • Weekly • Monthly', 'al-ahmad-trailer' ),
			'rows'   => aat_get_fleet_card_detail_rows( $post_id, $group ),
			'quote'  => aat_get_quote_url( array( 'vehicle' => get_the_title( $post_id ) ) ),
		);
	} else {
		$card = array(
			'id'     => 0,
			'type'   => $group,
			'title'  => $overrides['title'] ?? '',
			'desc'   => $overrides['desc'] ?? '',
			'image'  => $overrides['image'] ?? aat_get_default_image( 'fleet' ),
			'link'   => home_url( '/fleet/' ),
			'badge'  => __( 'Abu Dhabi', 'al-ahmad-trailer' ),
			'rental' => __( 'Daily • Weekly • Monthly', 'al-ahmad-trailer' ),
			'rows'   => aat_get_fleet_card_detail_rows( 0, $group ),
			'quote'  => aat_get_quote_url(),
		);
	}

	return array_merge( $card, $overrides );
}

/**
 * Curated homepage fleet cards (14 vehicles).
 *
 * @return array
 */
function aat_get_curated_home_fleet_cards() {
	$service_area = __( 'Abu Dhabi, Musaffah & Across UAE', 'al-ahmad-trailer' );

	$vehicles = array(
		array(
			'type'     => 'trailer',
			'title'    => __( 'Flatbed Trailer', 'al-ahmad-trailer' ),
			'desc'     => __( 'Reliable flatbed trailer for transporting construction materials, steel structures, machinery, containers, and oversized cargo across Abu Dhabi and the UAE.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'flatbed' ),
			'cta_text' => __( 'Get Free Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Capacity', 'al-ahmad-trailer' ), 'value' => __( 'Up to 40 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly | Contract Basis', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Experienced Driver Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'trailer',
			'title'    => __( 'Lowbed Trailer', 'al-ahmad-trailer' ),
			'desc'     => __( 'Heavy-duty lowbed trailer designed for transporting excavators, bulldozers, cranes, generators, and oversized heavy equipment safely.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'lowbed' ),
			'cta_text' => __( 'Get Free Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Capacity', 'al-ahmad-trailer' ), 'value' => __( 'Up to 80 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly | Contract Basis', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Experienced Driver Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'equipment',
			'title'    => __( 'Excavator', 'al-ahmad-trailer' ),
			'desc'     => __( 'Professional excavator rental for digging, trenching, site preparation, demolition support and construction projects across Abu Dhabi and the UAE.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'excavator' ),
			'cta_text' => __( 'Get Free Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Application', 'al-ahmad-trailer' ), 'value' => __( 'Construction & Site Work', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Experienced Operator Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'equipment',
			'title'    => __( 'Wheel Loader', 'al-ahmad-trailer' ),
			'desc'     => __( 'Heavy-duty wheel loader for material handling, loading, site logistics, bulk cargo movement and industrial yard operations.', 'al-ahmad-trailer' ),
			'image'       => aat_get_fleet_showcase_image( 'wheel-loader' ),
			'image_zoom'  => true,
			'cta_text' => __( 'Get Free Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Application', 'al-ahmad-trailer' ), 'value' => __( 'Loading & Material Handling', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Experienced Operator Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'pickup',
			'title'    => __( 'Pickup (3 Ton to 12 Ton)', 'al-ahmad-trailer' ),
			'desc'     => __( 'Versatile pickup trucks from 3 to 12 ton capacity for material delivery, equipment transport, warehouse logistics and commercial cargo across Abu Dhabi.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'pickup-7' ),
			'cta_text' => __( 'Book Now', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Capacity', 'al-ahmad-trailer' ), 'value' => __( '3 Ton to 12 Ton', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Professional Driver Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'pickup',
			'title'    => __( 'Double Cabin Pickup', 'al-ahmad-trailer' ),
			'desc'     => __( 'Double cabin pickup rental ideal for crew transport, site visits, material delivery and commercial logistics with extra passenger capacity.', 'al-ahmad-trailer' ),
			'image'       => aat_get_fleet_showcase_image( 'double-cabin-pickup' ),
			'image_zoom'  => true,
			'cta_text' => __( 'Book Now', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Type', 'al-ahmad-trailer' ), 'value' => __( 'Double Cabin', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Professional Driver Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'recovery',
			'title'    => __( 'Recovery Vehicle (3 Ton to 12 Ton)', 'al-ahmad-trailer' ),
			'desc'     => __( 'Reliable recovery trucks for vehicle towing, breakdown assistance, accident recovery and equipment transport from 3 to 12 ton capacity.', 'al-ahmad-trailer' ),
			'image'       => aat_get_fleet_showcase_image( 'recovery' ),
			'image_zoom'  => true,
			'cta_text' => __( 'Book Now', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Capacity', 'al-ahmad-trailer' ), 'value' => __( '3 Ton to 12 Ton', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly | Emergency', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Experienced Driver Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'equipment',
			'title'    => __( 'Forklift', 'al-ahmad-trailer' ),
			'desc'     => __( 'Efficient forklift rental for warehouses, factories, construction sites, loading, unloading and material handling operations across the UAE.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'forklift' ),
			'cta_text' => __( 'Get Free Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Application', 'al-ahmad-trailer' ), 'value' => __( 'Loading & Unloading', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Operator Available', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'crane',
			'title'    => __( '25 Ton Mobile Crane', 'al-ahmad-trailer' ),
			'desc'     => __( 'Perfect for lifting steel structures, generators, HVAC units, construction materials, and industrial equipment with precision.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'crane-25' ),
			'cta_text' => __( 'Request a Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ), 'value' => __( '25 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Crane Operator Included', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'crane',
			'title'    => __( '50 Ton Mobile Crane', 'al-ahmad-trailer' ),
			'desc'     => __( 'Reliable crane for medium to heavy lifting projects including machinery installation, steel erection, and construction operations.', 'al-ahmad-trailer' ),
			'image'    => aat_get_fleet_showcase_image( 'crane-50' ),
			'cta_text' => __( 'Request a Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ), 'value' => __( '50 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Crane Operator Included', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'crane',
			'title'    => __( '75 Ton Mobile Crane', 'al-ahmad-trailer' ),
			'desc'     => __( 'High-performance mobile crane suitable for industrial plants, infrastructure projects, heavy equipment installation, and large structural lifting.', 'al-ahmad-trailer' ),
			'image'        => aat_get_fleet_showcase_image( 'crane-75' ),
			'image_no_bg'  => true,
			'cta_text' => __( 'Request a Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ), 'value' => __( '75 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Crane Operator Included', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'crane',
			'title'    => __( '100 Ton Mobile Crane', 'al-ahmad-trailer' ),
			'desc'     => __( 'Heavy-duty crane engineered for demanding lifting operations including large machinery, structural steel, and industrial construction projects.', 'al-ahmad-trailer' ),
			'image'        => aat_get_fleet_showcase_image( 'crane-100' ),
			'image_no_bg'  => true,
			'cta_text' => __( 'Request a Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ), 'value' => __( '100 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Crane Operator Included', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'crane',
			'title'    => __( '120 Ton Mobile Crane', 'al-ahmad-trailer' ),
			'desc'     => __( 'Designed for complex lifting operations, heavy industrial installations, infrastructure development, and large construction projects.', 'al-ahmad-trailer' ),
			'image'        => aat_get_fleet_showcase_image( 'crane-120' ),
			'image_no_bg'  => true,
			'cta_text' => __( 'Request a Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ), 'value' => __( '120 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Crane Operator Included', 'al-ahmad-trailer' ) ),
			),
		),
		array(
			'type'     => 'crane',
			'title'    => __( '150 Ton Mobile Crane', 'al-ahmad-trailer' ),
			'desc'     => __( 'Premium heavy lifting solution for oil & gas, power plants, bridge construction, and mega industrial projects requiring maximum safety and efficiency.', 'al-ahmad-trailer' ),
			'image'        => aat_get_fleet_showcase_image( 'crane-150' ),
			'image_no_bg'  => true,
			'cta_text' => __( 'Request a Quote', 'al-ahmad-trailer' ),
			'rows'     => array(
				array( 'label' => __( 'Lifting Capacity', 'al-ahmad-trailer' ), 'value' => __( '150 Tons', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Rental', 'al-ahmad-trailer' ), 'value' => __( 'Daily | Weekly | Monthly', 'al-ahmad-trailer' ) ),
				array( 'label' => __( 'Service Area', 'al-ahmad-trailer' ), 'value' => $service_area ),
				array( 'label' => __( 'Operator', 'al-ahmad-trailer' ), 'value' => __( 'Certified Crane Operator Included', 'al-ahmad-trailer' ) ),
			),
		),
	);

	$cards = array();

	foreach ( $vehicles as $vehicle ) {
		$cards[] = array_merge(
			array(
				'id'    => 0,
				'link'  => aat_get_quote_url( array( 'vehicle' => $vehicle['title'] ) ),
				'quote' => aat_get_quote_url( array( 'vehicle' => $vehicle['title'] ) ),
				'badge' => __( 'Abu Dhabi', 'al-ahmad-trailer' ),
			),
			$vehicle
		);
	}

	return $cards;
}

/**
 * Fallback fleet cards when no vehicles exist in the database.
 *
 * @return array
 */
function aat_get_home_fleet_fallback_cards() {
	return aat_get_curated_home_fleet_cards();
}

/**
 * Homepage fleet cards for filterable showcase.
 *
 * @return array
 */
function aat_get_home_fleet_cards() {
	return aat_get_curated_home_fleet_cards();
}

/**
 * Get one featured vehicle per fleet category.
 *
 * @return array
 */
function aat_get_home_fleet_showcase() {
	$categories = array(
		'trailer' => array(
			'label'  => __( 'Trailers', 'al-ahmad-trailer' ),
			'types'  => array( 'flatbed', 'lowbed', 'extended' ),
			'btn'    => __( 'View All Trailers', 'al-ahmad-trailer' ),
			'link'   => home_url( '/fleet/?type=flatbed' ),
			'fallback' => array(
				'title' => __( '40ft Flatbed Trailer', 'al-ahmad-trailer' ),
				'desc'  => __( 'Heavy-duty flatbed trailer for construction materials, steel and industrial cargo across UAE.', 'al-ahmad-trailer' ),
				'image' => aat_get_uploaded_image( array( 'HeroTrailers', 'hero trailers' ), 'trailer', 'large' ),
			),
		),
		'crane' => array(
			'label'  => __( 'Cranes', 'al-ahmad-trailer' ),
			'types'  => array( 'crane' ),
			'btn'    => __( 'View All Cranes', 'al-ahmad-trailer' ),
			'link'   => home_url( '/fleet/?type=crane' ),
			'fallback' => array(
				'title' => __( '100 Ton Mobile Crane', 'al-ahmad-trailer' ),
				'desc'  => __( 'Professional mobile crane rental with certified operators for industrial lifting projects.', 'al-ahmad-trailer' ),
				'image' => aat_get_uploaded_image( array( 'hero cranes', 'hero-cranes' ), 'crane', 'large' ),
			),
		),
		'pickup' => array(
			'label'  => __( 'Pickups', 'al-ahmad-trailer' ),
			'types'  => array( 'pickup' ),
			'btn'    => __( 'View All Pickups', 'al-ahmad-trailer' ),
			'link'   => home_url( '/fleet/?type=pickup' ),
			'fallback' => array(
				'title' => __( '7 Ton Pickup Truck', 'al-ahmad-trailer' ),
				'desc'  => __( 'Reliable pickup rental for material delivery to construction sites and industrial facilities.', 'al-ahmad-trailer' ),
				'image' => aat_get_uploaded_image( array( 'heropickups', 'hero pickups' ), 'pickup', 'large' ),
			),
		),
	);

	$showcase = array();

	foreach ( $categories as $key => $cat ) {
		$vehicle = null;

		foreach ( $cat['types'] as $type_slug ) {
			$query = new WP_Query( array(
				'post_type'      => 'aat_vehicle',
				'posts_per_page' => 1,
				'tax_query'      => array(
					array(
						'taxonomy' => 'aat_vehicle_type',
						'field'    => 'slug',
						'terms'    => $type_slug,
					),
				),
			) );

			if ( $query->have_posts() ) {
				$query->the_post();
				$post_id = get_the_ID();
				$vehicle = array(
					'id'     => $post_id,
					'title'  => get_the_title(),
					'desc'   => aat_get_meta( $post_id, 'short_description' ) ?: ( has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 24 ) ),
					'image'  => aat_get_vehicle_image_hd( $post_id ),
					'link'   => get_permalink(),
					'specs'  => aat_get_fleet_card_specs( $post_id, $key ),
					'quote'  => aat_get_quote_url( array( 'vehicle' => get_the_title() ) ),
				);
				wp_reset_postdata();
				break;
			}
			wp_reset_postdata();
		}

		if ( ! $vehicle ) {
			$vehicle = array(
				'id'     => 0,
				'title'  => $cat['fallback']['title'],
				'desc'   => $cat['fallback']['desc'],
				'image'  => $cat['fallback']['image'],
				'link'   => home_url( '/fleet/' ),
				'specs'  => aat_get_fleet_card_spec_defaults( $key ),
				'quote'  => aat_get_quote_url(),
			);
		}

		$showcase[ $key ] = array_merge( $cat, array( 'vehicle' => $vehicle ) );
	}

	return $showcase;
}

/**
 * Home services showcase.
 *
 * @return array
 */
function aat_get_home_services() {
	$items = array(
		array( 'title' => 'Heavy Equipment Transportation', 'desc' => 'Safe movement of excavators, generators and industrial machinery.', 'icon' => 'truck', 'image' => 'transport' ),
		array( 'title' => 'Container Shifting', 'desc' => 'Port-to-site container relocation with secure handling.', 'icon' => 'truck', 'image' => 'transport' ),
		array( 'title' => 'Steel Transportation', 'desc' => 'Flatbed solutions for steel structures, pipes and heavy metal cargo.', 'icon' => 'truck', 'image' => 'trailer' ),
		array( 'title' => 'Construction Material Transportation', 'desc' => 'Efficient delivery of cement, blocks, sand and building supplies.', 'icon' => 'truck', 'image' => 'fleet' ),
		array( 'title' => 'Boat Transportation', 'desc' => 'Specialized marine vessel and boat shifting across UAE emirates.', 'icon' => 'truck', 'image' => 'transport' ),
		array( 'title' => 'Machinery Moving', 'desc' => 'Precision machinery relocation for factories and project sites.', 'icon' => 'crane', 'image' => 'crane' ),
		array( 'title' => 'Industrial Logistics', 'desc' => 'End-to-end logistics support for industrial and manufacturing sectors.', 'icon' => 'fleet', 'image' => 'transport' ),
		array( 'title' => 'Crane Rental', 'desc' => 'Mobile cranes from 20 to 250 tons with certified operators.', 'icon' => 'crane', 'image' => 'crane' ),
		array( 'title' => 'Pickup Rental', 'desc' => '3, 7 and 10 ton pickups for daily material transport needs.', 'icon' => 'truck', 'image' => 'pickup' ),
	);

	foreach ( $items as &$item ) {
		$post = get_page_by_title( $item['title'], OBJECT, 'aat_service' );
		$item['link'] = $post ? get_permalink( $post ) : home_url( '/services/' );
		if ( $post && has_excerpt( $post ) ) {
			$item['desc'] = get_the_excerpt( $post );
		}
	}
	unset( $item );

	return $items;
}

/**
 * Home FAQs.
 *
 * @return array
 */
function aat_get_home_faqs() {
	$faqs = array();
	$query = new WP_Query( array(
		'post_type'      => 'aat_faq',
		'posts_per_page' => 6,
		'orderby'        => 'date',
		'order'          => 'ASC',
	) );

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$faqs[] = array(
				'q' => get_the_title(),
				'a' => wp_strip_all_tags( get_the_content() ),
			);
		}
		wp_reset_postdata();
	}

	if ( count( $faqs ) >= 6 ) {
		return array_slice( $faqs, 0, 6 );
	}

	$defaults = array(
		array(
			'q' => 'What rental services do you offer in Abu Dhabi?',
			'a' => 'We provide flatbed, lowbed, mobile crane and pickup rental across Abu Dhabi — available on daily, weekly and monthly packages for industrial and construction projects.',
		),
		array(
			'q' => 'Which areas in Abu Dhabi do you cover?',
			'a' => 'We serve Musaffah, ICAD I–III, Al Falah, Khalifa City, Shahama, Baniyas, Ruwais, Al Ain and every district across the Abu Dhabi emirate.',
		),
		array(
			'q' => 'Do your cranes come with certified operators?',
			'a' => 'Yes. Crane rentals include licensed operators, fully compliant with UAE safety regulations and project-site requirements.',
		),
		array(
			'q' => 'Are your vehicles licensed and insured?',
			'a' => 'All fleet vehicles are registered, licensed and fully insured for commercial and industrial transportation in Abu Dhabi.',
		),
		array(
			'q' => 'Is 24/7 emergency rental available?',
			'a' => 'Yes. Our dispatch team is available around the clock for urgent trailer, crane and pickup mobilization anywhere in Abu Dhabi.',
		),
		array(
			'q' => 'How do I request a quote?',
			'a' => 'Submit our online quote form, call us directly or message on WhatsApp with your location, cargo details and rental duration for a fast response.',
		),
	);

	return array_slice( array_merge( $faqs, $defaults ), 0, 6 );
}

/**
 * Team member portrait fallback.
 *
 * @param string $key Member photo key.
 * @return string
 */
function aat_get_team_member_photo( $key ) {
	$photos = array(
		'director'  => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&h=600&q=85',
		'operations' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=600&h=600&q=85',
		'fleet'     => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&h=600&q=85',
		'sales'     => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&h=600&q=85',
	);

	return $photos[ $key ] ?? aat_get_default_image( 'about' );
}

/**
 * WhatsApp link for a team member.
 *
 * @param string $name  Member name.
 * @param string $phone Optional WhatsApp number (falls back to site default).
 * @return string
 */
function aat_get_team_whatsapp_link( $name, $phone = '' ) {
	$message = sprintf(
		/* translators: %s: team member name */
		__( 'Hello %s, I would like to inquire about Al Ahmad Trailer Rental Services.', 'al-ahmad-trailer' ),
		$name
	);

	$digits = $phone ? preg_replace( '/[^0-9]/', '', $phone ) : aat_get_whatsapp();

	return 'https://wa.me/' . $digits . '?text=' . rawurlencode( $message );
}

/**
 * About page team members.
 *
 * @return array
 */
function aat_get_team_members() {
	$members = array(
		array(
			'name'            => 'Muhammad Tariq',
			'role'            => __( 'Chief Executive Officer', 'al-ahmad-trailer' ),
			'photo_key'       => 'director',
			'attachment_id'   => 101,
			'whatsapp_phone'  => '+97150-9151718',
			'photo_fit'       => 'contain',
			'search'          => array( 'Muhammad Tariq', 'Muhammad-Tariq' ),
		),
		array(
			'name'            => 'Ahmad Zahid',
			'role'            => __( 'Fleet Coordinator', 'al-ahmad-trailer' ),
			'photo_key'       => 'fleet',
			'attachment_id'   => 100,
			'whatsapp_phone'  => '+971 50 522 1127',
			'photo_fit'       => 'contain',
			'photo_modifier'  => 'large',
			'search'          => array( 'Ahmad Zahid', 'Ahmad-Zahid' ),
		),
		array(
			'name'            => 'Amir Hamza',
			'role'            => __( 'Sales & Quotes Manager', 'al-ahmad-trailer' ),
			'photo_key'       => 'sales',
			'attachment_id'   => 102,
			'whatsapp_phone'  => '+97156-8383188',
			'search'          => array( 'Amir Hamza', 'Amir-Hamza' ),
		),
	);

	foreach ( $members as $index => $member ) {
		$image = aat_get_team_member_photo( $member['photo_key'] );

		if ( ! empty( $member['attachment_id'] ) ) {
			$uploaded = wp_get_attachment_image_url( (int) $member['attachment_id'], 'medium' );
			if ( $uploaded ) {
				$image = $uploaded;
			}
		} else {
			$uploaded = aat_get_uploaded_image( $member['search'], 'about', 'medium' );

			if ( $uploaded && $uploaded !== aat_get_default_image( 'about' ) ) {
				$image = $uploaded;
			}
		}

		$members[ $index ]['image']    = $image;
		$members[ $index ]['whatsapp'] = aat_get_team_whatsapp_link(
			$member['name'],
			$member['whatsapp_phone'] ?? ''
		);
		unset(
			$members[ $index ]['search'],
			$members[ $index ]['photo_key'],
			$members[ $index ]['attachment_id'],
			$members[ $index ]['whatsapp_phone']
		);
	}

	return $members;
}

/**
 * Ensure home page showcase services exist.
 */
function aat_ensure_home_showcase_services() {
	if ( get_option( 'aat_home_services_v12' ) ) {
		return;
	}

	$services = array(
		array( 'title' => 'Heavy Equipment Transportation', 'cat' => 'Transportation', 'desc' => 'Safe movement of excavators, generators and industrial machinery across UAE.' ),
		array( 'title' => 'Container Shifting', 'cat' => 'Transportation', 'desc' => 'Port-to-site container relocation with secure handling and experienced drivers.' ),
		array( 'title' => 'Steel Transportation', 'cat' => 'Transportation', 'desc' => 'Flatbed solutions for steel structures, pipes and heavy metal cargo.' ),
		array( 'title' => 'Construction Material Transportation', 'cat' => 'Transportation', 'desc' => 'Efficient delivery of cement, blocks, sand and building supplies.' ),
		array( 'title' => 'Boat Transportation', 'cat' => 'Transportation', 'desc' => 'Specialized marine vessel and boat shifting across UAE emirates.' ),
		array( 'title' => 'Machinery Moving', 'cat' => 'Transportation', 'desc' => 'Precision machinery relocation for factories and project sites.' ),
		array( 'title' => 'Industrial Logistics', 'cat' => 'Transportation', 'desc' => 'End-to-end logistics support for industrial and manufacturing sectors.' ),
		array( 'title' => 'Crane Rental', 'cat' => 'Crane Rental', 'desc' => 'Mobile cranes from 20 to 250 tons with certified operators.' ),
		array( 'title' => 'Pickup Rental', 'cat' => 'Pickup Rental', 'desc' => '3, 7 and 10 ton pickups for daily material transport needs.' ),
	);

	foreach ( $services as $service ) {
		if ( get_page_by_title( $service['title'], OBJECT, 'aat_service' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_title'   => $service['title'],
			'post_content' => $service['desc'] . ' Professional ' . strtolower( $service['title'] ) . ' services across Abu Dhabi, Musaffah, ICAD and all UAE emirates by Al Ahmad Trailer Rental Services.',
			'post_excerpt' => $service['desc'],
			'post_status'  => 'publish',
			'post_type'    => 'aat_service',
		) );
		if ( $id ) {
			update_post_meta( $id, 'aat_short_description', $service['desc'] );
			wp_set_object_terms( $id, $service['cat'], 'aat_service_category' );
		}
	}

	update_option( 'aat_home_services_v12', true );
}
add_action( 'init', 'aat_ensure_home_showcase_services' );
