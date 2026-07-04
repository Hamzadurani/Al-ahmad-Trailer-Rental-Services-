<?php
/**
 * SEO enhancements and schema markup.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output meta tags and schema.
 */
function aat_seo_head() {
	$title       = wp_get_document_title();
	$description = aat_get_meta_description();
	$url         = is_singular() ? get_permalink() : home_url( '/' );
	$image       = aat_get_og_image();

	// Open Graph.
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '" />' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
	}

	// Twitter Cards.
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
	}

	// Meta description if Rank Math not active.
	if ( ! defined( 'RANK_MATH_VERSION' ) ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	}

	aat_output_schema();
}
add_action( 'wp_head', 'aat_seo_head', 5 );

/**
 * Get meta description.
 *
 * @return string
 */
function aat_get_meta_description() {
	if ( is_singular( 'aat_vehicle' ) || is_singular( 'aat_service' ) ) {
		$meta = aat_get_meta( get_the_ID(), 'meta_description' );
		if ( $meta ) {
			return $meta;
		}
	}
	if ( is_singular() && has_excerpt() ) {
		return wp_strip_all_tags( get_the_excerpt() );
	}
	return aat_get_option( 'meta_description', 'Professional trailer, crane and pickup rental services across Abu Dhabi, Dubai and all UAE. 24/7 support, modern fleet, affordable rates.' );
}

/**
 * Get OG image URL.
 *
 * @return string
 */
function aat_get_og_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		return get_the_post_thumbnail_url( get_the_ID(), 'large' );
	}
	$custom = aat_get_option( 'og_image' );
	if ( $custom ) {
		return $custom;
	}
	return AAT_THEME_URI . '/assets/images/hero-trailer.jpg';
}

/**
 * Output JSON-LD schema.
 */
function aat_output_schema() {
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LocalBusiness',
		'name'        => get_bloginfo( 'name' ),
		'description' => aat_get_meta_description(),
		'url'         => home_url( '/' ),
		'telephone'   => aat_get_phone(),
		'email'       => aat_get_email(),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => aat_get_option( 'address', 'Musaffah Industrial Area, Abu Dhabi, UAE' ),
			'addressLocality' => 'Abu Dhabi',
			'addressCountry'  => 'AE',
		),
		'areaServed'  => array( 'Abu Dhabi', 'Dubai', 'Sharjah', 'Ajman', 'Al Ain', 'Fujairah', 'Ras Al Khaimah', 'Umm Al Quwain' ),
		'priceRange'  => 'AED',
		'openingHours'=> 'Mo-Su 00:00-24:00',
		'image'       => aat_get_og_image(),
	);

	if ( is_singular( 'aat_service' ) ) {
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => get_the_title(),
			'description' => aat_get_meta_description(),
			'provider'    => array(
				'@type' => 'LocalBusiness',
				'name'  => get_bloginfo( 'name' ),
			),
			'areaServed'  => 'United Arab Emirates',
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Add lazy loading to content images.
 *
 * @param string $content Content.
 * @return string
 */
function aat_lazy_load_images( $content ) {
	if ( is_admin() || is_feed() ) {
		return $content;
	}
	return preg_replace( '/<img((?!loading=)[^>]*)>/i', '<img loading="lazy"$1>', $content );
}
add_filter( 'the_content', 'aat_lazy_load_images' );

/**
 * Add width/height attributes for CLS.
 *
 * @param array        $attr       Attributes.
 * @param WP_Post      $attachment Attachment.
 * @param string|array $size       Size.
 * @return array
 */
function aat_image_attributes( $attr, $attachment, $size ) {
	$attr['decoding'] = 'async';
	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'aat_image_attributes', 10, 3 );
