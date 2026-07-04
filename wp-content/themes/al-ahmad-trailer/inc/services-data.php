<?php
/**
 * Services archive page data.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve service permalink by title candidates.
 *
 * @param string|array $titles Title or list of titles to try.
 * @return string
 */
function aat_resolve_service_link( $titles ) {
	$titles = array_values( array_filter( (array) $titles ) );

	foreach ( $titles as $title ) {
		$post = get_page_by_title( $title, OBJECT, 'aat_service' );
		if ( $post instanceof WP_Post ) {
			return get_permalink( $post );
		}
	}

	$fallback = $titles[0] ?? __( 'Rental Service', 'al-ahmad-trailer' );

	return aat_get_quote_url( array( 'service' => $fallback ) );
}

/**
 * Image keys for services page cards and detail pages.
 *
 * @return array<string, string>
 */
function aat_get_services_image_key_map() {
	return array(
		'Flatbed Trailer Rental'              => 'flatbed',
		'Lowbed Trailer Rental'               => 'lowbed',
		'Front Lowbed Trailer Rental'         => 'lowbed',
		'Back Lowbed Trailer Rental'          => 'lowbed',
		'Forklift Rental'                     => 'forklift',
		'Recovery Vehicle Rental'             => 'recovery',
		'Pickup Rental'                       => 'pickup-range',
		'Crane Rental'                        => 'crane-hero',
		'Heavy Machinery Transport'           => 'excavator',
		'Construction Equipment Transport'    => 'flatbed',
		'Industrial Equipment Transportation' => 'wheel-loader',
	);
}

/**
 * Card image from media library by showcase key.
 *
 * @param string $image_key Internal image key.
 * @return string
 */
function aat_get_services_card_image( $image_key ) {
	$map = array(
		'flatbed'        => 'flatbed',
		'lowbed'         => 'lowbed',
		'front-lowbed'   => 'lowbed',
		'back-lowbed'    => 'lowbed',
		'forklift'       => 'forklift',
		'recovery'       => 'recovery',
		'pickup'         => 'pickup-range',
		'crane'          => 'crane-hero',
		'heavy-machinery'=> 'excavator',
		'construction'   => 'flatbed',
		'industrial'     => 'wheel-loader',
	);

	$key = $map[ $image_key ] ?? 'flatbed';

	return aat_get_fleet_showcase_image( $key );
}

/**
 * Service detail image with media library fallback.
 *
 * @param int $post_id Service post ID.
 * @return string
 */
function aat_get_service_detail_image( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $url ) {
			return $url;
		}
	}

	$title = get_the_title( $post_id );
	$map   = aat_get_services_image_key_map();

	if ( isset( $map[ $title ] ) ) {
		return aat_get_fleet_showcase_image( $map[ $title ] );
	}

	return aat_get_service_image( $post_id );
}

/**
 * Attach featured image to a service from media search terms.
 *
 * @param int          $post_id      Service post ID.
 * @param string|array $search_terms Attachment search terms.
 */
function aat_attach_service_thumbnail( $post_id, $search_terms ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return;
	}

	foreach ( (array) $search_terms as $term ) {
		$attachment_id = aat_find_attachment_by_filename( $term );

		if ( ! $attachment_id ) {
			$attachment = get_page_by_title( $term, OBJECT, 'attachment' );
			if ( $attachment instanceof WP_Post ) {
				$attachment_id = $attachment->ID;
			}
		}

		if ( $attachment_id ) {
			set_post_thumbnail( $post_id, $attachment_id );
			return;
		}
	}
}

/**
 * Ensure services page showcase posts exist with detail content.
 */
function aat_ensure_services_page_services() {
	if ( get_option( 'aat_services_page_v1' ) ) {
		return;
	}

	$services = array(
		array(
			'title'   => 'Flatbed Trailer Rental',
			'cat'     => 'Trailer Rental',
			'desc'    => 'Premium flatbed trailer rental for construction materials, steel, pipes and industrial cargo across Abu Dhabi and UAE.',
			'content' => 'Al Ahmad Trailer Rental Services provides professional flatbed trailer rental for steel structures, pipes, containers, generators and general cargo. Our flatbed fleet is maintained to UAE safety standards with experienced drivers for secure loading and on-time delivery across Musaffah, ICAD, KIZAD, Dubai and all emirates.',
			'image'   => array( 'flatbed trailer', 'Flatbed Trailer' ),
			'icon'    => 'icon-trailer',
		),
		array(
			'title'   => 'Lowbed Trailer Rental',
			'cat'     => 'Trailer Rental',
			'desc'    => 'Heavy-duty lowbed trailer rental for oversized machinery, excavators, bulldozers and industrial equipment transport.',
			'content' => 'Our lowbed trailer rental service is designed for heavy machinery, oversized equipment and industrial cargo that requires a lower deck height for safe transport. We support construction, oil & gas and manufacturing projects with flexible daily, weekly and monthly rental packages across the UAE.',
			'image'   => array( 'lowbed trailer', 'Lowbed Trailer' ),
			'icon'    => 'icon-lowbed',
		),
		array(
			'title'   => 'Front Lowbed Trailer Rental',
			'cat'     => 'Trailer Rental',
			'desc'    => 'Front-loading lowbed options for safe heavy equipment mobilization at project sites.',
			'content' => 'Front lowbed trailer rental is ideal when equipment must be loaded from the front of the trailer at tight project sites. Al Ahmad Trailer Rental Services provides front-loading lowbed solutions for excavators, rollers, transformers and heavy industrial machinery with professional route planning and secure tie-down.',
			'image'   => array( 'lowbed trailer', 'Lowbed Trailer' ),
			'icon'    => 'icon-lowbed',
		),
		array(
			'title'   => 'Back Lowbed Trailer Rental',
			'cat'     => 'Trailer Rental',
			'desc'    => 'Rear-loading lowbed trailers for industrial and construction cargo across the UAE.',
			'content' => 'Back lowbed trailer rental offers reliable rear-loading access for construction equipment, factory machinery and oversized cargo. Our team handles permits, escort requirements and safe mobilization for projects in Abu Dhabi, Dubai, Sharjah and nationwide.',
			'image'   => array( 'lowbed trailer', 'Lowbed Trailer' ),
			'icon'    => 'icon-lowbed',
		),
		array(
			'title'   => 'Forklift Rental',
			'cat'     => 'Transportation',
			'desc'    => 'Efficient forklift rental for warehouses, factories, construction sites and material handling operations.',
			'content' => 'Rent forklifts for loading, unloading and internal logistics at warehouses, factories and construction sites. We offer well-maintained forklifts with flexible rental terms and fast dispatch for commercial and industrial clients across the UAE.',
			'image'   => array( 'forklift', 'Forklift' ),
			'icon'    => 'icon-equipment',
		),
		array(
			'title'   => 'Recovery Vehicle Rental',
			'cat'     => 'Pickup Rental',
			'desc'    => 'Professional recovery trucks for breakdowns, accident recovery and equipment towing across the UAE.',
			'content' => 'Our recovery vehicle rental fleet supports breakdown assistance, accident recovery, equipment towing and urgent site logistics. Available from 3 to 12 ton capacity with 24/7 response across Abu Dhabi and all UAE emirates.',
			'image'   => array( 'recovery', 'Recovery Vehicle' ),
			'icon'    => 'icon-pickup',
		),
		array(
			'title'   => 'Pickup Rental',
			'cat'     => 'Pickup Rental',
			'desc'    => '3 to 12 ton pickup rental for site logistics, material delivery and commercial transport.',
			'content' => 'Pickup rental services from 3 to 12 tons including double cabin options for construction sites, warehouses and commercial deliveries. Al Ahmad Trailer Rental Services provides licensed drivers, competitive rates and UAE-wide coverage.',
			'image'   => array( 'heropickups', '7 ton pickup', '3 ton pickup' ),
			'icon'    => 'icon-pickup',
		),
		array(
			'title'   => 'Crane Rental',
			'cat'     => 'Crane Rental',
			'desc'    => 'Mobile cranes from 25 to 250 tons with certified operators for construction and industrial lifting.',
			'content' => 'Professional crane rental with capacities from 25 to 250 tons and certified operators for construction, steel erection, factory installation and heavy industrial lifting. Fully insured operations with flexible project-based and daily rental options across the UAE.',
			'image'   => array( 'hero cranes', 'hero-cranes', '50 ton', '100 ton crane' ),
			'icon'    => 'icon-crane',
		),
		array(
			'title'   => 'Heavy Machinery Transport',
			'cat'     => 'Transportation',
			'desc'    => 'Safe movement of excavators, bulldozers and heavy industrial machinery throughout the UAE.',
			'content' => 'Heavy machinery transport services for excavators, bulldozers, wheel loaders and industrial plant equipment. We use lowbed and specialized trailers with secure loading, route planning and experienced logistics teams for factory, port and project site moves.',
			'image'   => array( 'Excavatorr', 'Excavator', 'excavator' ),
			'icon'    => 'icon-machinery',
		),
		array(
			'title'   => 'Construction Equipment Transport',
			'cat'     => 'Transportation',
			'desc'    => 'Reliable transport for construction machinery and project site equipment across all emirates.',
			'content' => 'Construction equipment transport for rollers, pavers, cranes, generators and site machinery. Al Ahmad Trailer Rental Services supports contractors and developers with timely mobilization, permit assistance and safe delivery to active project locations.',
			'image'   => array( 'HeroTrailers', 'flatbed trailer', 'Flatbed Trailer' ),
			'icon'    => 'icon-equipment',
		),
		array(
			'title'   => 'Industrial Equipment Transportation',
			'cat'     => 'Transportation',
			'desc'    => 'End-to-end logistics for factories, plants and industrial facilities across the UAE.',
			'content' => 'Industrial equipment transportation for manufacturing plants, warehouses and utility projects. We handle forklifts, generators, transformers, production lines and oversized factory assets with professional loading teams and nationwide coverage.',
			'image'   => array( 'wheel loader', 'Wheel Loader', 'forklift' ),
			'icon'    => 'icon-equipment',
		),
	);

	aat_ensure_term( 'aat_service_category', 'Trailer Rental' );
	aat_ensure_term( 'aat_service_category', 'Transportation' );
	aat_ensure_term( 'aat_service_category', 'Crane Rental' );
	aat_ensure_term( 'aat_service_category', 'Pickup Rental' );

	foreach ( $services as $service ) {
		$existing = get_page_by_title( $service['title'], OBJECT, 'aat_service' );

		if ( $existing instanceof WP_Post ) {
			$post_id = $existing->ID;
		} else {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $service['title'],
					'post_content' => $service['content'],
					'post_excerpt' => $service['desc'],
					'post_status'  => 'publish',
					'post_type'    => 'aat_service',
				)
			);
		}

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, 'aat_short_description', $service['desc'] );
		update_post_meta( $post_id, 'aat_icon', $service['icon'] );
		update_post_meta( $post_id, 'aat_meta_title', $service['title'] . ' UAE | Al Ahmad Trailer Rental' );
		update_post_meta( $post_id, 'aat_meta_description', $service['desc'] );
		wp_set_object_terms( $post_id, $service['cat'], 'aat_service_category' );
		aat_attach_service_thumbnail( $post_id, $service['image'] );
	}

	update_option( 'aat_services_page_v1', true );
}
add_action( 'init', 'aat_ensure_services_page_services', 26 );

/**
 * Featured service cards for services page.
 *
 * @return array
 */
function aat_get_services_page_cards() {
	$cards = array(
		array(
			'title'     => 'Flatbed Trailer Rental',
			'desc'      => __( 'Secure flatbed solutions for steel, pipes, containers and general cargo.', 'al-ahmad-trailer' ),
			'icon'      => 'truck',
			'image_key' => 'flatbed',
			'link'      => array( 'Flatbed Trailer Rental' ),
		),
		array(
			'title'     => 'Lowbed Trailer Rental',
			'desc'      => __( 'Heavy-duty lowbed trailers for oversized machinery and equipment.', 'al-ahmad-trailer' ),
			'icon'      => 'truck',
			'image_key' => 'lowbed',
			'link'      => array( 'Lowbed Trailer Rental' ),
		),
		array(
			'title'     => 'Front Lowbed Trailer Rental',
			'desc'      => __( 'Front-loading lowbed options for safe heavy equipment mobilization.', 'al-ahmad-trailer' ),
			'icon'      => 'truck',
			'image_key' => 'front-lowbed',
			'link'      => array( 'Front Lowbed Trailer Rental', 'Lowbed Trailer Rental' ),
		),
		array(
			'title'     => 'Back Lowbed Trailer Rental',
			'desc'      => __( 'Rear-loading lowbed trailers for industrial and construction cargo.', 'al-ahmad-trailer' ),
			'icon'      => 'truck',
			'image_key' => 'back-lowbed',
			'link'      => array( 'Back Lowbed Trailer Rental', 'Lowbed Trailer Rental' ),
		),
		array(
			'title'     => 'Forklift Rental',
			'desc'      => __( 'Efficient forklifts for warehouses, factories and loading operations.', 'al-ahmad-trailer' ),
			'icon'      => 'fleet',
			'image_key' => 'forklift',
			'link'      => array( 'Forklift Rental' ),
		),
		array(
			'title'     => 'Recovery Vehicle Rental',
			'desc'      => __( 'Professional recovery trucks for breakdowns and equipment towing.', 'al-ahmad-trailer' ),
			'icon'      => 'support',
			'image_key' => 'recovery',
			'link'      => array( 'Recovery Vehicle Rental' ),
		),
		array(
			'title'     => 'Pickup Rental',
			'desc'      => __( '3 to 12 ton pickups for site logistics and material delivery.', 'al-ahmad-trailer' ),
			'icon'      => 'truck',
			'image_key' => 'pickup',
			'link'      => array( 'Pickup Rental', '10 Ton Pickup Rental', '7 Ton Pickup Rental' ),
		),
		array(
			'title'     => 'Crane Rental',
			'desc'      => __( 'Mobile cranes from 25 to 250 tons with certified operators.', 'al-ahmad-trailer' ),
			'icon'      => 'crane',
			'image_key' => 'crane',
			'link'      => array( 'Crane Rental', '50 Ton Crane Rental', '100 Ton Crane Rental' ),
		),
		array(
			'title'     => 'Heavy Machinery Transport',
			'desc'      => __( 'Safe movement of excavators, bulldozers and heavy industrial machinery.', 'al-ahmad-trailer' ),
			'icon'      => 'weight',
			'image_key' => 'heavy-machinery',
			'link'      => array( 'Heavy Machinery Transport', 'Heavy Equipment Transportation', 'Machinery Transport' ),
		),
		array(
			'title'     => 'Construction Equipment Transport',
			'desc'      => __( 'Reliable transport for construction machinery and project site equipment.', 'al-ahmad-trailer' ),
			'icon'      => 'certificate',
			'image_key' => 'construction',
			'link'      => array( 'Construction Equipment Transport', 'Construction Material Transport', 'Construction Material Transportation' ),
		),
		array(
			'title'     => 'Industrial Equipment Transportation',
			'desc'      => __( 'End-to-end logistics for factories, plants and industrial facilities.', 'al-ahmad-trailer' ),
			'icon'      => 'fleet',
			'image_key' => 'industrial',
			'link'      => array( 'Industrial Equipment Transportation', 'Industrial Logistics', 'Machinery Moving' ),
		),
	);

	foreach ( $cards as $index => $card ) {
		$link_titles = array_merge( array( $card['title'] ), $card['link'] ?? array() );
		$cards[ $index ]['url']       = aat_resolve_service_link( $link_titles );
		$cards[ $index ]['image_url'] = aat_get_services_card_image( $card['image_key'] );
		unset( $cards[ $index ]['link'], $cards[ $index ]['image_key'] );
	}

	return $cards;
}

/**
 * Detailed rental service blocks.
 *
 * @return array
 */
function aat_get_services_rental_blocks() {
	$blocks = array(
		array(
			'id'          => 'trailer-rental',
			'title'       => __( 'Trailer Rental', 'al-ahmad-trailer' ),
			'label'       => __( 'Services', 'al-ahmad-trailer' ),
			'items'       => array(
				'Flatbed Trailer Rental',
				'Lowbed Trailer Rental',
				'Front Lowbed Trailer Rental',
				'Back Lowbed Trailer Rental',
			),
			'description' => __( 'Ideal for transporting construction equipment, heavy machinery, steel structures, generators, containers, oversized cargo, and industrial materials throughout the UAE.', 'al-ahmad-trailer' ),
			'image_key'   => 'flatbed',
			'link'        => array( 'Flatbed Trailer Rental' ),
		),
		array(
			'id'          => 'crane-rental',
			'title'       => __( 'Crane Rental', 'al-ahmad-trailer' ),
			'label'       => __( 'Available Capacity', 'al-ahmad-trailer' ),
			'items'       => array(
				'25 Ton Crane',
				'50 Ton Crane',
				'75 Ton Crane',
				'100 Ton Crane',
				'120 Ton Crane',
				'150 Ton Crane',
				'200 Ton Crane',
				'250 Ton Crane',
			),
			'description' => __( 'Professional lifting solutions with certified operators for construction, industrial, factory installation, steel erection, and heavy lifting projects.', 'al-ahmad-trailer' ),
			'image_key'   => 'crane',
			'link'        => array( 'Crane Rental', '50 Ton Crane Rental' ),
		),
		array(
			'id'          => 'pickup-rental',
			'title'       => __( 'Pickup Rental', 'al-ahmad-trailer' ),
			'label'       => __( 'Available Vehicles', 'al-ahmad-trailer' ),
			'items'       => array(
				'3 Ton Pickup',
				'5 Ton Pickup',
				'7 Ton Pickup',
				'10 Ton Pickup',
				'12 Ton Pickup',
				'Double Cabin Pickup',
			),
			'description' => __( 'Suitable for material delivery, equipment transportation, site logistics, warehouse shifting, and commercial transport.', 'al-ahmad-trailer' ),
			'image_key'   => 'pickup',
			'link'        => array( 'Pickup Rental', '10 Ton Pickup Rental' ),
		),
		array(
			'id'          => 'recovery-rental',
			'title'       => __( 'Recovery Vehicle Rental', 'al-ahmad-trailer' ),
			'label'       => __( 'Available Recovery Trucks', 'al-ahmad-trailer' ),
			'items'       => array(
				'3 Ton Recovery',
				'5 Ton Recovery',
				'7 Ton Recovery',
				'10 Ton Recovery',
				'12 Ton Recovery',
			),
			'description' => __( 'Reliable vehicle recovery, equipment recovery, accident recovery, and transportation services available across the UAE.', 'al-ahmad-trailer' ),
			'image_key'   => 'recovery',
			'link'        => array( 'Recovery Vehicle Rental' ),
		),
		array(
			'id'          => 'forklift-rental',
			'title'       => __( 'Forklift Rental', 'al-ahmad-trailer' ),
			'label'       => '',
			'items'       => array(),
			'description' => __( 'Efficient forklift rental services for warehouses, factories, construction sites, logistics companies, loading, unloading, and material handling operations.', 'al-ahmad-trailer' ),
			'image_key'   => 'forklift',
			'link'        => array( 'Forklift Rental' ),
		),
	);

	foreach ( $blocks as $index => $block ) {
		$blocks[ $index ]['url']       = aat_resolve_service_link( $block['link'] );
		$blocks[ $index ]['image_url'] = aat_get_services_card_image( $block['image_key'] );
		unset( $blocks[ $index ]['link'], $blocks[ $index ]['image_key'] );
	}

	return $blocks;
}

/**
 * Heavy equipment transport section content.
 *
 * @return array
 */
function aat_get_services_equipment_section() {
	return array(
		'lead' => __( 'We professionally shift and transport heavy machinery, industrial equipment, boats, containers, steel, scaffolding and oversized cargo using flatbed, lowbed and specialized trailer solutions across Abu Dhabi and all UAE emirates.', 'al-ahmad-trailer' ),
		'highlights' => array(
			array(
				'title' => __( 'Boat Shifting', 'al-ahmad-trailer' ),
				'desc'  => __( 'Marine vessels and boats relocated with secure loading and route planning.', 'al-ahmad-trailer' ),
				'icon'  => 'fleet',
			),
			array(
				'title' => __( 'Container Shifting', 'al-ahmad-trailer' ),
				'desc'  => __( 'Port-to-site, yard-to-yard and warehouse container mobilization.', 'al-ahmad-trailer' ),
				'icon'  => 'truck',
			),
			array(
				'title' => __( 'Steel Transportation', 'al-ahmad-trailer' ),
				'desc'  => __( 'Steel structures, beams, pipes and heavy metal cargo on flatbed trailers.', 'al-ahmad-trailer' ),
				'icon'  => 'weight',
			),
			array(
				'title' => __( 'Scaffolding Transport', 'al-ahmad-trailer' ),
				'desc'  => __( 'Scaffolding systems shifted safely between construction and industrial sites.', 'al-ahmad-trailer' ),
				'icon'  => 'certificate',
			),
		),
		'items' => array(
			__( 'Excavators', 'al-ahmad-trailer' ),
			__( 'Bulldozers', 'al-ahmad-trailer' ),
			__( 'Wheel Loaders', 'al-ahmad-trailer' ),
			__( 'Backhoe Loaders', 'al-ahmad-trailer' ),
			__( 'Motor Graders', 'al-ahmad-trailer' ),
			__( 'Road Rollers', 'al-ahmad-trailer' ),
			__( 'Asphalt Pavers', 'al-ahmad-trailer' ),
			__( 'Forklifts', 'al-ahmad-trailer' ),
			__( 'Telehandlers', 'al-ahmad-trailer' ),
			__( 'Boom Lifts', 'al-ahmad-trailer' ),
			__( 'Scissor Lifts', 'al-ahmad-trailer' ),
			__( 'Generators', 'al-ahmad-trailer' ),
			__( 'Transformers', 'al-ahmad-trailer' ),
			__( 'Boats & Marine Vessels', 'al-ahmad-trailer' ),
			__( 'Container Shifting', 'al-ahmad-trailer' ),
			__( 'Steel Structures', 'al-ahmad-trailer' ),
			__( 'Steel Pipes & Beams', 'al-ahmad-trailer' ),
			__( 'Scaffolding', 'al-ahmad-trailer' ),
			__( 'Construction Materials', 'al-ahmad-trailer' ),
			__( 'Oversized Cargo', 'al-ahmad-trailer' ),
			__( 'Industrial Machinery', 'al-ahmad-trailer' ),
			__( 'Construction Equipment', 'al-ahmad-trailer' ),
			__( 'Heavy Machinery', 'al-ahmad-trailer' ),
			__( 'Factory Equipment', 'al-ahmad-trailer' ),
			__( 'Machinery & Plant Equipment', 'al-ahmad-trailer' ),
		),
	);
}

/**
 * Heavy equipment transport grid items.
 *
 * @return array
 */
function aat_get_services_equipment_items() {
	return aat_get_services_equipment_section()['items'];
}

/**
 * Industries served on services page.
 *
 * @return array
 */
function aat_get_services_industries() {
	return array(
		array( 'emoji' => '🏗', 'title' => __( 'Construction Companies', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🏭', 'title' => __( 'Manufacturing Industries', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🛢', 'title' => __( 'Oil & Gas', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🚛', 'title' => __( 'Logistics Companies', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '⚓', 'title' => __( 'Marine Industry', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🏢', 'title' => __( 'Commercial Projects', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🏗', 'title' => __( 'Infrastructure Projects', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🏬', 'title' => __( 'Warehouses', 'al-ahmad-trailer' ) ),
		array( 'emoji' => '🏛', 'title' => __( 'Government Projects', 'al-ahmad-trailer' ) ),
	);
}

/**
 * Why choose us points for services page.
 *
 * @return array
 */
function aat_get_services_why_choose() {
	return array(
		__( 'Modern Fleet', 'al-ahmad-trailer' ),
		__( 'Experienced Operators', 'al-ahmad-trailer' ),
		__( 'Certified Drivers', 'al-ahmad-trailer' ),
		__( 'Affordable Rental Rates', 'al-ahmad-trailer' ),
		__( 'Safe Transportation', 'al-ahmad-trailer' ),
		__( 'Fast Response', 'al-ahmad-trailer' ),
		__( '24/7 Availability', 'al-ahmad-trailer' ),
		__( 'UAE Wide Coverage', 'al-ahmad-trailer' ),
		__( 'On-Time Delivery', 'al-ahmad-trailer' ),
		__( 'Fully Maintained Equipment', 'al-ahmad-trailer' ),
	);
}

/**
 * Service areas for services page.
 *
 * @return array
 */
function aat_get_services_areas() {
	return array(
		__( 'Abu Dhabi City', 'al-ahmad-trailer' ),
		__( 'Musaffah', 'al-ahmad-trailer' ),
		__( 'ICAD I, II & III', 'al-ahmad-trailer' ),
		__( 'KIZAD', 'al-ahmad-trailer' ),
		__( 'Al Ain', 'al-ahmad-trailer' ),
		__( 'Khalifa City', 'al-ahmad-trailer' ),
		__( 'Shahama', 'al-ahmad-trailer' ),
		__( 'Baniyas', 'al-ahmad-trailer' ),
		__( 'Ruwais', 'al-ahmad-trailer' ),
		__( 'Al Falah', 'al-ahmad-trailer' ),
		__( 'Yas Island', 'al-ahmad-trailer' ),
		__( 'All Abu Dhabi Areas', 'al-ahmad-trailer' ),
	);
}

/**
 * How it works steps.
 *
 * @return array
 */
function aat_get_services_process_steps() {
	return array(
		__( 'Contact Us', 'al-ahmad-trailer' ),
		__( 'Share Your Requirements', 'al-ahmad-trailer' ),
		__( 'Receive Free Quote', 'al-ahmad-trailer' ),
		__( 'Confirm Booking', 'al-ahmad-trailer' ),
		__( 'Equipment Dispatch', 'al-ahmad-trailer' ),
		__( 'Safe Project Completion', 'al-ahmad-trailer' ),
	);
}

/**
 * Services page FAQs.
 *
 * @return array
 */
function aat_get_services_faqs() {
	return array(
		array(
			'q' => __( 'Which trailer is suitable for transporting heavy machinery?', 'al-ahmad-trailer' ),
			'a' => __( 'Lowbed and front/back lowbed trailers are ideal for heavy machinery such as excavators, bulldozers and industrial equipment. Our team will recommend the right trailer based on weight, dimensions and route.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Which crane capacity should I choose?', 'al-ahmad-trailer' ),
			'a' => __( 'Crane selection depends on load weight, lift height and site access. We offer 25 to 250 ton cranes and can advise the best capacity for your construction or industrial project.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Do you provide certified crane operators?', 'al-ahmad-trailer' ),
			'a' => __( 'Yes. All crane rentals include licensed, certified operators who comply with UAE safety regulations and project-site requirements.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Can I rent equipment on a daily or monthly basis?', 'al-ahmad-trailer' ),
			'a' => __( 'Yes. We offer flexible daily, weekly and monthly rental packages for trailers, cranes, pickups, recovery vehicles and forklifts across the UAE.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Do you provide emergency recovery services?', 'al-ahmad-trailer' ),
			'a' => __( 'Yes. Our recovery vehicle fleet is available for breakdown assistance, accident recovery and equipment towing with fast response across Abu Dhabi and the UAE.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Which areas do you serve?', 'al-ahmad-trailer' ),
			'a' => __( 'We serve Abu Dhabi City, Musaffah, ICAD, KIZAD, Al Ain, Khalifa City, Shahama, Baniyas, Ruwais, Al Falah, Yas Island and all areas across the Abu Dhabi emirate.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'How quickly can equipment be dispatched?', 'al-ahmad-trailer' ),
			'a' => __( 'For standard bookings we dispatch quickly based on availability. Emergency and urgent requests are handled 24/7 with priority mobilization from our Abu Dhabi operations team.', 'al-ahmad-trailer' ),
		),
	);
}
