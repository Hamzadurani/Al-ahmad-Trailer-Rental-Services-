<?php
/**
 * Theme setup and supports.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menus.
 */
function aat_theme_setup() {
	load_theme_textdomain( 'al-ahmad-trailer', AAT_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 280,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'automatic-feed-links' );

	add_image_size( 'aat-hero', 1920, 900, true );
	add_image_size( 'aat-card', 600, 400, true );
	add_image_size( 'aat-fleet', 800, 600, true );
	add_image_size( 'aat-gallery', 500, 500, true );

	register_nav_menus( array(
		'primary'   => __( 'Primary Menu', 'al-ahmad-trailer' ),
		'footer'    => __( 'Footer Menu', 'al-ahmad-trailer' ),
		'mobile'    => __( 'Mobile Menu', 'al-ahmad-trailer' ),
	) );
}
add_action( 'after_setup_theme', 'aat_theme_setup' );

/**
 * Register widget areas.
 */
function aat_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'al-ahmad-trailer' ),
		'id'            => 'blog-sidebar',
		'description'   => __( 'Sidebar for blog pages.', 'al-ahmad-trailer' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'aat_widgets_init' );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function aat_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'aat-front-page';
		$classes[] = 'aat-hero-page';
	} else {
		$classes[] = 'aat-inner-page';
		if ( aat_use_solid_navbar() ) {
			$classes[] = 'aat-nav-solid';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'aat_body_classes' );

/**
 * Pages that use the solid (scrolled) navbar from load.
 *
 * @return bool
 */
function aat_use_solid_navbar() {
	return is_404() || is_singular( array( 'post', 'aat_service', 'aat_vehicle' ) );
}

/**
 * Excerpt length.
 *
 * @return int
 */
function aat_excerpt_length() {
	return 25;
}
add_filter( 'excerpt_length', 'aat_excerpt_length' );

/**
 * Excerpt more.
 *
 * @return string
 */
function aat_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'aat_excerpt_more' );

/**
 * Get theme option with default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function aat_get_option( $key, $default = '' ) {
	return get_theme_mod( 'aat_' . $key, $default );
}

/**
 * Get contact phone.
 *
 * @return string
 */
function aat_get_phone() {
	return aat_get_option( 'phone', '+971505221127' );
}

/**
 * Get WhatsApp number (digits only).
 *
 * @return string
 */
function aat_get_whatsapp() {
	$wa = aat_get_option( 'whatsapp', '971505221127' );
	return preg_replace( '/[^0-9]/', '', $wa );
}

/**
 * Get email address.
 *
 * @return string
 */
function aat_get_email() {
	return aat_get_option( 'email', 'alahmadtrailers@gmail.com' );
}

/**
 * Get Quote page ID.
 *
 * @return int
 */
function aat_get_quote_page_id() {
	static $page_id = null;

	if ( null !== $page_id ) {
		return $page_id;
	}

	$page = get_page_by_path( 'get-quote' );
	$page_id = $page instanceof WP_Post ? (int) $page->ID : 0;

	return $page_id;
}

/**
 * Quote request page URL.
 *
 * @param array $args Optional query args (vehicle, service, etc.).
 * @return string
 */
function aat_get_quote_url( $args = array() ) {
	$page_id = aat_get_quote_page_id();

	if ( $page_id ) {
		$url = get_permalink( $page_id );
	} else {
		$url = home_url( '/index.php/get-quote/' );
	}

	if ( ! empty( $args ) ) {
		$url = add_query_arg( $args, $url );
	}

	return $url;
}

/**
 * Sync placeholder contact details to current business info.
 */
function aat_sync_contact_details() {
	if ( get_option( 'aat_contact_sync_157' ) ) {
		return;
	}

	$placeholders = array(
		'phone'    => array( '+971 50 123 4567', '+971501234567' ),
		'whatsapp' => array( '971501234567' ),
		'email'    => array( 'info@al-ahmad-trailer.com' ),
	);

	$new_values = array(
		'phone'    => '+971505221127',
		'whatsapp' => '971505221127',
		'email'    => 'alahmadtrailers@gmail.com',
	);

	foreach ( $placeholders as $key => $values ) {
		$current = get_theme_mod( 'aat_' . $key );
		if ( empty( $current ) || in_array( $current, $values, true ) ) {
			set_theme_mod( 'aat_' . $key, $new_values[ $key ] );
		}
	}

	update_option( 'aat_contact_sync_157', true );
}
add_action( 'after_setup_theme', 'aat_sync_contact_details' );

/**
 * Set site favicon from uploaded brand logo.
 */
function aat_sync_site_favicon() {
	if ( get_option( 'aat_favicon_sync_v1' ) ) {
		return;
	}

	$logo_id = aat_get_logo_attachment_id();
	if ( $logo_id ) {
		update_option( 'site_icon', $logo_id );
	}

	update_option( 'aat_favicon_sync_v1', true );
}
add_action( 'after_setup_theme', 'aat_sync_site_favicon', 20 );

/**
 * Breadcrumb trail.
 */
function aat_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="aat-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'al-ahmad-trailer' ) . '">';
	echo '<div class="aat-container">';
	echo '<ol class="aat-breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">';

	$position = 1;
	echo aat_breadcrumb_item( home_url( '/' ), __( 'Home', 'al-ahmad-trailer' ), $position++ );

	if ( is_singular( 'post' ) ) {
		$cat = get_the_category();
		if ( ! empty( $cat ) ) {
			echo aat_breadcrumb_item( get_category_link( $cat[0]->term_id ), $cat[0]->name, $position++ );
		}
		echo aat_breadcrumb_item( get_permalink(), get_the_title(), $position, true );
	} elseif ( is_page() ) {
		echo aat_breadcrumb_item( get_permalink(), get_the_title(), $position, true );
	} elseif ( is_post_type_archive() ) {
		echo aat_breadcrumb_item( get_post_type_archive_link( get_post_type() ), post_type_archive_title( '', false ), $position, true );
	} elseif ( is_category() ) {
		echo aat_breadcrumb_item( get_category_link( get_queried_object_id() ), single_cat_title( '', false ), $position, true );
	} elseif ( is_search() ) {
		echo aat_breadcrumb_item( '', sprintf( __( 'Search: %s', 'al-ahmad-trailer' ), get_search_query() ), $position, true );
	}

	echo '</ol></div></nav>';
}

/**
 * Single breadcrumb item.
 *
 * @param string $url      URL.
 * @param string $title    Title.
 * @param int    $position Position.
 * @param bool   $current  Is current page.
 * @return string
 */
function aat_breadcrumb_item( $url, $title, $position, $current = false ) {
	$html  = '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
	if ( ! $current && $url ) {
		$html .= '<a itemprop="item" href="' . esc_url( $url ) . '"><span itemprop="name">' . esc_html( $title ) . '</span></a>';
	} else {
		$html .= '<span itemprop="name">' . esc_html( $title ) . '</span>';
	}
	$html .= '<meta itemprop="position" content="' . esc_attr( $position ) . '" />';
	$html .= '</li>';
	return $html;
}
