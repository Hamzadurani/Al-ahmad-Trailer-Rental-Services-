<?php
/**
 * Theme activation - create pages, menus, and sample content.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Run on theme switch.
 */
function aat_theme_activation() {
	aat_register_post_types();
	aat_register_taxonomies();
	flush_rewrite_rules();

	if ( get_option( 'aat_theme_setup_done' ) ) {
		return;
	}

	aat_create_pages();
	aat_create_menus();
	aat_seed_services();
	aat_seed_vehicles();
	aat_seed_testimonials();
	aat_seed_faqs();
	aat_seed_blog_post();

	update_option( 'aat_theme_setup_done', true );
	update_option( 'show_on_front', 'page' );

	$home = get_page_by_path( 'home' );
	if ( $home ) {
		update_option( 'page_on_front', $home->ID );
	}
}
add_action( 'after_switch_theme', 'aat_theme_activation' );

/**
 * Create pages.
 */
function aat_create_pages() {
	$pages = array(
		'home'      => array( 'title' => 'Home', 'template' => '' ),
		'about-us'  => array( 'title' => 'About Us', 'template' => 'page-templates/template-about.php' ),
		'services'  => array( 'title' => 'Services', 'template' => '' ),
		'locations' => array( 'title' => 'Locations', 'template' => 'page-templates/template-locations.php' ),
		'gallery'   => array( 'title' => 'Gallery', 'template' => 'page-templates/template-gallery.php' ),
		'contact'   => array( 'title' => 'Contact', 'template' => 'page-templates/template-contact.php' ),
		'get-quote' => array( 'title' => 'Get Quote', 'template' => 'page-templates/template-quote.php' ),
	);

	foreach ( $pages as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		$page_id = wp_insert_post( array(
			'post_title'   => $page['title'],
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		) );
		if ( $page_id && $page['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		}
	}
}

/**
 * Create navigation menus.
 */
function aat_create_menus() {
	$menu_name = 'Primary Menu';
	$menu_id   = wp_create_nav_menu( $menu_name );

	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	$items = array(
		'home'     => 'Home',
		'about-us' => 'About Us',
		'services' => 'Services',
		'contact'  => 'Contact',
	);

	$position = 1;
	foreach ( $items as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => $title,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => $position++,
		) );
	}

	set_theme_mod( 'nav_menu_locations', array(
		'primary' => $menu_id,
		'mobile'  => $menu_id,
		'footer'  => $menu_id,
	) );
}

/**
 * Seed services.
 */
function aat_seed_services() {
	$services = array(
		array( 'title' => 'Flatbed Trailer Rental', 'cat' => 'Trailer Rental', 'desc' => 'Premium flatbed trailer rental for construction materials, steel, pipes and industrial cargo across Abu Dhabi and UAE.', 'icon' => 'icon-trailer' ),
		array( 'title' => 'Lowbed Trailer Rental', 'cat' => 'Trailer Rental', 'desc' => 'Heavy-duty lowbed trailer rental for oversized machinery, excavators, bulldozers and industrial equipment transport.', 'icon' => 'icon-lowbed' ),
		array( 'title' => '40 Feet Flatbed Trailer', 'cat' => 'Trailer Rental', 'desc' => '40 feet flatbed trailer rental ideal for long cargo, containers and construction material transportation in UAE.', 'icon' => 'icon-trailer' ),
		array( 'title' => '12 Meter Trailer', 'cat' => 'Trailer Rental', 'desc' => '12 meter trailer rental for medium to large cargo loads with experienced drivers and competitive daily rates.', 'icon' => 'icon-trailer' ),
		array( 'title' => '15 Meter Trailer', 'cat' => 'Trailer Rental', 'desc' => '15 meter extended trailer rental for oversized loads, steel structures and industrial project logistics.', 'icon' => 'icon-trailer' ),
		array( 'title' => '2XL Trailer', 'cat' => 'Trailer Rental', 'desc' => '2XL trailer rental for extra-large cargo transportation with secure loading and professional handling.', 'icon' => 'icon-trailer' ),
		array( 'title' => '3XL Trailer', 'cat' => 'Trailer Rental', 'desc' => '3XL trailer rental for maximum capacity heavy cargo and industrial transportation across all UAE emirates.', 'icon' => 'icon-trailer' ),
		array( 'title' => 'Container Transportation', 'cat' => 'Transportation', 'desc' => 'Safe and reliable container transportation services for ports, warehouses and construction sites in UAE.', 'icon' => 'icon-container' ),
		array( 'title' => 'Heavy Equipment Transportation', 'cat' => 'Transportation', 'desc' => 'Professional heavy equipment transportation for cranes, generators, transformers and industrial machinery.', 'icon' => 'icon-equipment' ),
		array( 'title' => 'Machinery Transport', 'cat' => 'Transportation', 'desc' => 'Specialized machinery transport services with proper securing, permits and experienced logistics team.', 'icon' => 'icon-machinery' ),
		array( 'title' => 'Construction Material Transport', 'cat' => 'Transportation', 'desc' => 'Efficient construction material transport for cement, steel, blocks, sand and building supplies across UAE.', 'icon' => 'icon-material' ),
		array( 'title' => '20 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '20 ton mobile crane rental for light to medium lifting operations at construction and industrial sites.', 'icon' => 'icon-crane' ),
		array( 'title' => '25 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '25 ton crane rental with certified operators for safe lifting and placement of heavy materials.', 'icon' => 'icon-crane' ),
		array( 'title' => '50 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '50 ton crane rental for medium-heavy lifting projects in Abu Dhabi, Dubai and across UAE.', 'icon' => 'icon-crane' ),
		array( 'title' => '75 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '75 ton crane rental for industrial lifting, equipment installation and construction projects.', 'icon' => 'icon-crane' ),
		array( 'title' => '100 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '100 ton crane rental for heavy industrial lifting with fully insured and licensed operations.', 'icon' => 'icon-crane' ),
		array( 'title' => '150 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '150 ton crane rental for large-scale construction and oil & gas industry lifting requirements.', 'icon' => 'icon-crane' ),
		array( 'title' => '200 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '200 ton crane rental for mega projects requiring maximum lifting capacity and precision.', 'icon' => 'icon-crane' ),
		array( 'title' => '250 Ton Crane Rental', 'cat' => 'Crane Rental', 'desc' => '250 ton crane rental for the heaviest lifting operations with expert operators and safety compliance.', 'icon' => 'icon-crane' ),
		array( 'title' => '3 Ton Pickup Rental', 'cat' => 'Pickup Rental', 'desc' => '3 ton pickup rental for small cargo, equipment and material delivery across Abu Dhabi and UAE.', 'icon' => 'icon-pickup' ),
		array( 'title' => '7 Ton Pickup Rental', 'cat' => 'Pickup Rental', 'desc' => '7 ton pickup rental for medium loads with reliable drivers and flexible daily, weekly rates.', 'icon' => 'icon-pickup' ),
		array( 'title' => '10 Ton Pickup Rental', 'cat' => 'Pickup Rental', 'desc' => '10 ton pickup rental for heavy cargo delivery to construction sites and industrial facilities.', 'icon' => 'icon-pickup' ),
	);

	aat_ensure_term( 'aat_service_category', 'Trailer Rental' );
	aat_ensure_term( 'aat_service_category', 'Transportation' );
	aat_ensure_term( 'aat_service_category', 'Crane Rental' );
	aat_ensure_term( 'aat_service_category', 'Pickup Rental' );

	foreach ( $services as $service ) {
		if ( get_page_by_title( $service['title'], OBJECT, 'aat_service' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_title'   => $service['title'],
			'post_content' => $service['desc'] . ' Al Ahmad Trailer Rental Services provides licensed, insured and professional ' . strtolower( $service['title'] ) . ' across Abu Dhabi, Musaffah, ICAD, Dubai, Sharjah and all UAE emirates. Contact us for competitive rates and 24/7 support.',
			'post_excerpt' => $service['desc'],
			'post_status'  => 'publish',
			'post_type'    => 'aat_service',
		) );
		if ( $id ) {
			update_post_meta( $id, 'aat_short_description', $service['desc'] );
			update_post_meta( $id, 'aat_icon', $service['icon'] );
			update_post_meta( $id, 'aat_meta_title', $service['title'] . ' UAE | Al Ahmad Trailer Rental' );
			update_post_meta( $id, 'aat_meta_description', $service['desc'] );
			wp_set_object_terms( $id, $service['cat'], 'aat_service_category' );
		}
	}
}

/**
 * Seed vehicles.
 */
function aat_seed_vehicles() {
	$vehicles = array(
		array( 'name' => '40ft Flatbed Trailer', 'type' => 'Flatbed', 'capacity' => '40 Tons', 'length' => '12.2m', 'daily' => 800, 'weekly' => 5000, 'monthly' => 18000 ),
		array( 'name' => 'Lowbed Trailer 50 Ton', 'type' => 'Lowbed', 'capacity' => '50 Tons', 'length' => '14m', 'daily' => 1200, 'weekly' => 7500, 'monthly' => 25000 ),
		array( 'name' => '15 Meter Extended Trailer', 'type' => 'Extended', 'capacity' => '45 Tons', 'length' => '15m', 'daily' => 950, 'weekly' => 6000, 'monthly' => 20000 ),
		array( 'name' => '100 Ton Mobile Crane', 'type' => 'Crane', 'capacity' => '100 Tons', 'length' => '12m', 'daily' => 3500, 'weekly' => 22000, 'monthly' => 75000 ),
		array( 'name' => '50 Ton Mobile Crane', 'type' => 'Crane', 'capacity' => '50 Tons', 'length' => '10m', 'daily' => 2500, 'weekly' => 15000, 'monthly' => 50000 ),
		array( 'name' => '7 Ton Pickup Truck', 'type' => 'Pickup', 'capacity' => '7 Tons', 'length' => '6m', 'daily' => 350, 'weekly' => 2000, 'monthly' => 7000 ),
		array( 'name' => '10 Ton Pickup Truck', 'type' => 'Pickup', 'capacity' => '10 Tons', 'length' => '7m', 'daily' => 450, 'weekly' => 2800, 'monthly' => 9000 ),
		array( 'name' => '3 Ton Pickup Truck', 'type' => 'Pickup', 'capacity' => '3 Tons', 'length' => '5m', 'daily' => 250, 'weekly' => 1500, 'monthly' => 5000 ),
	);

	aat_ensure_term( 'aat_vehicle_type', 'Flatbed' );
	aat_ensure_term( 'aat_vehicle_type', 'Lowbed' );
	aat_ensure_term( 'aat_vehicle_type', 'Extended' );
	aat_ensure_term( 'aat_vehicle_type', 'Crane' );
	aat_ensure_term( 'aat_vehicle_type', 'Pickup' );

	foreach ( $vehicles as $v ) {
		if ( get_page_by_title( $v['name'], OBJECT, 'aat_vehicle' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_title'   => $v['name'],
			'post_content' => 'Professional ' . $v['name'] . ' available for rent across Abu Dhabi, Dubai and all UAE. Fully maintained, licensed and insured with experienced operators.',
			'post_excerpt' => $v['name'] . ' - ' . $v['capacity'] . ' capacity available for daily, weekly and monthly rental.',
			'post_status'  => 'publish',
			'post_type'    => 'aat_vehicle',
		) );
		if ( $id ) {
			update_post_meta( $id, 'aat_capacity', $v['capacity'] );
			update_post_meta( $id, 'aat_length', $v['length'] );
			update_post_meta( $id, 'aat_daily_price', $v['daily'] );
			update_post_meta( $id, 'aat_weekly_price', $v['weekly'] );
			update_post_meta( $id, 'aat_monthly_price', $v['monthly'] );
			update_post_meta( $id, 'aat_availability', 'available' );
			update_post_meta( $id, 'aat_features', "GPS Tracking\nExperienced Driver\nInsurance Covered\n24/7 Support\nWell Maintained" );
			wp_set_object_terms( $id, $v['type'], 'aat_vehicle_type' );
		}
	}
}

/**
 * Seed testimonials.
 */
function aat_seed_testimonials() {
	$items = array(
		array( 'title' => 'Excellent Service', 'content' => 'Al Ahmad provided reliable trailer rental for our construction project in Musaffah. Professional team and on-time delivery every time.', 'name' => 'Ahmed Al Mansoori', 'company' => 'ABC Construction LLC' ),
		array( 'title' => 'Best Crane Rental', 'content' => 'We rented a 100 ton crane for our industrial project. The operators were skilled and safety standards were top notch.', 'name' => 'Rajesh Kumar', 'company' => 'Gulf Engineering' ),
		array( 'title' => 'Highly Recommended', 'content' => 'Affordable rates and 24/7 support. Their pickup rental service helped us manage daily material transport efficiently.', 'name' => 'Mohammed Hassan', 'company' => 'Emirates Logistics' ),
	);

	foreach ( $items as $item ) {
		if ( get_page_by_title( $item['title'], OBJECT, 'aat_testimonial' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_title'   => $item['title'],
			'post_content' => $item['content'],
			'post_status'  => 'publish',
			'post_type'    => 'aat_testimonial',
		) );
		if ( $id ) {
			update_post_meta( $id, 'aat_client_name', $item['name'] );
			update_post_meta( $id, 'aat_company', $item['company'] );
			update_post_meta( $id, 'aat_rating', '5' );
		}
	}
}

/**
 * Seed FAQs.
 */
function aat_seed_faqs() {
	$faqs = array(
		array( 'q' => 'What areas do you serve in UAE?', 'a' => 'We provide trailer, crane and pickup rental services across Abu Dhabi, Musaffah, ICAD, Dubai, Sharjah, Ajman, Al Ain, Fujairah, Ras Al Khaimah, Umm Al Quwain and all UAE emirates.' ),
		array( 'q' => 'Do you offer 24/7 support?', 'a' => 'Yes, we provide 24/7 customer support and emergency rental services for urgent transportation requirements.' ),
		array( 'q' => 'Are your vehicles licensed and insured?', 'a' => 'All our fleet vehicles are fully licensed, registered and insured. We comply with UAE transportation regulations and safety standards.' ),
		array( 'q' => 'How can I get a quote?', 'a' => 'You can request a quote through our Get Quote page, contact form, phone call or WhatsApp. Our team responds within 1 hour during business hours.' ),
	);

	foreach ( $faqs as $faq ) {
		if ( get_page_by_title( $faq['q'], OBJECT, 'aat_faq' ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_title'   => $faq['q'],
			'post_content' => $faq['a'],
			'post_status'  => 'publish',
			'post_type'    => 'aat_faq',
		) );
	}
}

/**
 * Seed sample blog post.
 */
function aat_seed_blog_post() {
	if ( get_page_by_title( 'Top Benefits of Trailer Rental for Construction Projects in UAE', OBJECT, 'post' ) ) {
		return;
	}
	wp_insert_post( array(
		'post_title'   => 'Top Benefits of Trailer Rental for Construction Projects in UAE',
		'post_content' => '<p>Construction projects in the UAE require reliable transportation for materials, equipment and machinery. Renting trailers from a professional company like Al Ahmad Trailer Rental Services offers numerous advantages over purchasing your own fleet.</p><h2>Cost Effective Solution</h2><p>Trailer rental eliminates maintenance costs, registration fees, driver salaries and parking expenses. Pay only for the duration you need.</p><h2>Flexibility</h2><p>Choose from flatbed, lowbed, extended and specialized trailers based on your project requirements. Scale up or down as needed.</p><h2>Professional Service</h2><p>Our experienced drivers and well-maintained fleet ensure safe and timely delivery to your construction site across Abu Dhabi, Dubai and all UAE.</p>',
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_category'=> array( get_cat_ID( 'Transportation' ) ?: 1 ),
	) );
}

/**
 * Ensure taxonomy term exists.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $name     Term name.
 * @return int
 */
function aat_ensure_term( $taxonomy, $name ) {
	$term = term_exists( $name, $taxonomy );
	if ( ! $term ) {
		$term = wp_insert_term( $name, $taxonomy );
	}
	return is_array( $term ) ? $term['term_id'] : $term;
}
