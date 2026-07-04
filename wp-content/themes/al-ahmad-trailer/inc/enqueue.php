<?php
/**
 * Enqueue scripts and styles.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end assets.
 */
function aat_enqueue_assets() {
	wp_enqueue_style(
		'aat-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'aat-main',
		AAT_THEME_URI . '/assets/css/main.css',
		array( 'aat-google-fonts' ),
		AAT_VERSION
	);

	wp_enqueue_style(
		'aat-footer',
		AAT_THEME_URI . '/assets/css/footer.css',
		array( 'aat-main' ),
		AAT_VERSION
	);

	wp_enqueue_style(
		'aat-hero',
		AAT_THEME_URI . '/assets/css/hero.css',
		array( 'aat-main' ),
		AAT_VERSION
	);

	wp_enqueue_style(
		'aat-navbar-pro',
		AAT_THEME_URI . '/assets/css/navbar-pro.css',
		array( 'aat-hero' ),
		AAT_VERSION
	);

	if ( is_page_template( 'page-templates/template-about.php' ) ) {
		wp_enqueue_style(
			'aat-about-page',
			AAT_THEME_URI . '/assets/css/about-page.css',
			array( 'aat-main' ),
			AAT_VERSION
		);
	}

	if ( is_post_type_archive( 'aat_service' ) ) {
		wp_enqueue_style(
			'aat-services-page',
			AAT_THEME_URI . '/assets/css/services-page.css',
			array( 'aat-main' ),
			AAT_VERSION
		);
	}

	if ( is_page_template( 'page-templates/template-contact.php' ) ) {
		wp_enqueue_style(
			'aat-contact-page',
			AAT_THEME_URI . '/assets/css/contact-page.css',
			array( 'aat-main' ),
			AAT_VERSION
		);
	}

	if ( is_front_page() ) {
		wp_enqueue_style(
			'aat-fleet-pro',
			AAT_THEME_URI . '/assets/css/fleet-pro.css',
			array( 'aat-main' ),
			AAT_VERSION
		);

		wp_enqueue_style(
			'aat-why-choose',
			AAT_THEME_URI . '/assets/css/why-choose.css',
			array( 'aat-main' ),
			AAT_VERSION
		);

		wp_enqueue_style(
			'aat-services-home',
			AAT_THEME_URI . '/assets/css/services-home.css',
			array( 'aat-main' ),
			AAT_VERSION
		);

		wp_enqueue_style(
			'aat-industries',
			AAT_THEME_URI . '/assets/css/industries.css',
			array( 'aat-main' ),
			AAT_VERSION
		);

		wp_enqueue_style(
			'aat-service-areas',
			AAT_THEME_URI . '/assets/css/service-areas.css',
			array( 'aat-main' ),
			AAT_VERSION
		);

		wp_enqueue_style(
			'aat-faq-home',
			AAT_THEME_URI . '/assets/css/faq-home.css',
			array( 'aat-main' ),
			AAT_VERSION
		);
	}

	wp_enqueue_script(
		'aat-main',
		AAT_THEME_URI . '/assets/js/main.js',
		array(),
		AAT_VERSION,
		true
	);

	wp_localize_script(
		'aat-main',
		'aatData',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'aat_ajax_nonce' ),
			'phone'     => aat_get_phone(),
			'whatsapp'  => aat_get_whatsapp(),
			'email'     => aat_get_email(),
			'homeUrl'   => home_url( '/' ),
			'strings'   => array(
				'sending'   => __( 'Sending...', 'al-ahmad-trailer' ),
				'success'   => __( 'Thank you! We will contact you shortly.', 'al-ahmad-trailer' ),
				'error'     => __( 'Something went wrong. Please try again.', 'al-ahmad-trailer' ),
				'noResults' => __( 'No vehicles match your filters.', 'al-ahmad-trailer' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'aat_enqueue_assets' );

/**
 * Admin assets.
 *
 * @param string $hook Current admin page hook.
 */
function aat_admin_assets( $hook ) {
	wp_enqueue_style(
		'aat-admin',
		AAT_THEME_URI . '/assets/css/admin.css',
		array(),
		AAT_VERSION
	);

	if ( in_array( $hook, array( 'toplevel_page_aat-dashboard', 'aat-dashboard_page_aat-quotes' ), true ) ) {
		wp_enqueue_script(
			'aat-admin',
			AAT_THEME_URI . '/assets/js/admin.js',
			array( 'jquery' ),
			AAT_VERSION,
			true
		);
	}
}
add_action( 'admin_enqueue_scripts', 'aat_admin_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function aat_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array(
			'href'        => 'https://images.unsplash.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'aat_resource_hints', 10, 2 );

/**
 * Defer main script.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 * @return string
 */
function aat_defer_scripts( $tag, $handle ) {
	if ( 'aat-main' === $handle ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'aat_defer_scripts', 10, 2 );
