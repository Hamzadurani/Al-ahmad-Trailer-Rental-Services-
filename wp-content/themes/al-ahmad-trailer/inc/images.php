<?php
/**
 * Professional stock imagery defaults.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default theme images (Unsplash – industrial / logistics).
 *
 * @param string $key Image key.
 * @return string
 */
function aat_get_default_image( $key = 'hero' ) {
	$images = array(
		'hero'      => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=2400&q=85',
		'about'     => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=85',
		'fleet'     => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=2400&q=85',
		'crane'     => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=2400&q=85',
		'trailer'   => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=2400&q=85',
		'transport' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=85',
		'pickup'    => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=900&q=85',
		'page'      => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1920&q=85',
		'contact'   => 'https://images.unsplash.com/photo-1601584113464-19070321a237?auto=format&fit=crop&w=1920&q=85',
	);

	return $images[ $key ] ?? $images['hero'];
}

/**
 * Brand logo attachment ID from media library.
 *
 * @return int
 */
function aat_get_logo_attachment_id() {
	static $logo_id = null;

	if ( null !== $logo_id ) {
		return $logo_id;
	}

	$logo_id = 0;
	$titles  = array(
		'AL Ahmad Trailer Rental Services logo',
		'Al Ahmad Trailer Rental Services logo',
	);

	foreach ( $titles as $title ) {
		$exact = get_page_by_title( $title, OBJECT, 'attachment' );
		if ( $exact instanceof WP_Post ) {
			$logo_id = (int) $exact->ID;
			return $logo_id;
		}
	}

	$logo_id = aat_find_attachment_by_filename( 'AL-Ahmad-Trailer-Rental-Services-logo' );

	return (int) $logo_id;
}

/**
 * Favicon URL for the site.
 *
 * @param int $size Icon size in pixels.
 * @return string
 */
function aat_get_favicon_url( $size = 32 ) {
	if ( has_site_icon() ) {
		$url = get_site_icon_url( $size );
		if ( $url ) {
			return $url;
		}
	}

	$logo_id = aat_get_logo_attachment_id();
	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( $logo_id, array( $size, $size ) );
		if ( $url ) {
			return $url;
		}
	}

	$theme_favicon = AAT_THEME_DIR . '/assets/images/favicon.png';
	if ( file_exists( $theme_favicon ) ) {
		return AAT_THEME_URI . '/assets/images/favicon.png?v=' . AAT_VERSION;
	}

	return '';
}

/**
 * Output favicon tags when WordPress site icon is not configured.
 */
function aat_output_favicon_tags() {
	if ( has_site_icon() ) {
		return;
	}

	$favicon_32 = aat_get_favicon_url( 32 );
	$favicon_180 = aat_get_favicon_url( 180 );

	if ( ! $favicon_32 ) {
		return;
	}

	echo '<link rel="icon" href="' . esc_url( $favicon_32 ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $favicon_32 ) . '" sizes="192x192">' . "\n";

	if ( $favicon_180 ) {
		echo '<link rel="apple-touch-icon" href="' . esc_url( $favicon_180 ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'aat_output_favicon_tags', 99 );

/**
 * About page hero banner image.
 *
 * @return string
 */
function aat_get_about_hero_image() {
	$theme_path = AAT_THEME_DIR . '/assets/images/about-hero.png';

	if ( file_exists( $theme_path ) ) {
		return AAT_THEME_URI . '/assets/images/about-hero.png?v=' . AAT_VERSION;
	}

	return aat_get_about_feature_image();
}

/**
 * About page featured image – prefer uploaded fleet/crane media.
 *
 * @return string
 */
function aat_get_about_feature_image() {
	return aat_get_uploaded_image(
		array(
			'hero-cranes',
			'hero cranes',
			'HeroTrailers',
			'hero trailers',
			'Flatbed Trailer',
			'flatbed trailer',
			'50-ton',
			'25-ton-crane',
			'100-ton-crane',
		),
		'about',
		'large'
	);
}

/**
 * Services page hero image – prefer uploaded fleet showcase media.
 *
 * @return string
 */
function aat_get_services_hero_image() {
	return aat_get_uploaded_image(
		array(
			'hero-cranes',
			'hero cranes',
			'HeroTrailers',
			'hero trailers',
			'flatbed trailer',
			'100-ton-crane',
			'75-ton-crane',
		),
		'page',
		'full'
	);
}

/**
 * Contact page hero image – fleet/dispatch media for rental inquiries.
 *
 * @return string
 */
function aat_get_contact_hero_image() {
	return aat_get_uploaded_image(
		array(
			'recovery',
			'heropickups',
			'flatbed trailer',
			'hero-cranes',
			'HeroTrailers',
		),
		'contact',
		'full'
	);
}

/**
 * Get uploaded media URL by attachment title or search terms.
 *
 * @param array|string $search_terms Title or list of search terms.
 * @param string       $fallback_key Default image key if not found.
 * @param string       $size         Image size.
 * @return string
 */
function aat_get_uploaded_image( $search_terms, $fallback_key = 'hero', $size = 'full' ) {
	$terms = array_values( array_filter( (array) $search_terms ) );

	foreach ( $terms as $term ) {
		$exact = get_page_by_title( $term, OBJECT, 'attachment' );
		if ( $exact instanceof WP_Post ) {
			$url = wp_get_attachment_image_url( $exact->ID, $size );
			if ( $url ) {
				return $url;
			}
		}

		$attachments = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				's'              => $term,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		if ( ! empty( $attachments ) ) {
			$url = wp_get_attachment_image_url( $attachments[0]->ID, $size );
			if ( $url ) {
				return $url;
			}
		}

		$by_file = aat_find_attachment_by_filename( $term );
		if ( $by_file ) {
			$url = wp_get_attachment_image_url( $by_file, $size );
			if ( $url ) {
				return $url;
			}
		}
	}

	return aat_get_default_image( $fallback_key );
}

/**
 * Find attachment ID by filename fragment.
 *
 * @param string $fragment Filename or title fragment.
 * @return int Attachment ID or 0.
 */
function aat_find_attachment_by_filename( $fragment ) {
	global $wpdb;

	$fragment = strtolower( trim( $fragment ) );
	if ( '' === $fragment ) {
		return 0;
	}

	$like = '%' . $wpdb->esc_like( str_replace( ' ', '-', $fragment ) ) . '%';

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$attachment_id = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta}
			WHERE meta_key = '_wp_attached_file'
			AND (
				LOWER(meta_value) LIKE %s
				OR LOWER(meta_value) LIKE %s
				OR LOWER(meta_value) LIKE %s
			)
			ORDER BY post_id DESC
			LIMIT 1",
			'%/' . $wpdb->esc_like( str_replace( ' ', '-', $fragment ) ) . '.%',
			'%/' . $wpdb->esc_like( str_replace( ' ', '-', $fragment ) ) . '-%',
			$like
		)
	);

	return $attachment_id;
}

/**
 * Hero background slides – trailer, crane, pickup.
 *
 * @return array
 */
function aat_get_hero_slides() {
	$trailer_image = aat_get_uploaded_image(
		array( 'HeroTrailers', 'hero trailers', 'hero-trailers', 'hero_trailers' ),
		'trailer',
		'full'
	);

	$crane_image = aat_get_uploaded_image(
		array( 'hero cranes', 'hero-cranes', 'HeroCranes', 'hero_cranes' ),
		'crane',
		'full'
	);

	$pickup_image = aat_get_uploaded_image(
		array( 'heropickups', 'hero pickups', 'hero-pickups', 'HeroPickups', 'hero_pickups' ),
		'pickup',
		'full'
	);

	$slides = array(
		array(
			'key'          => 'trailer',
			'label'        => __( 'Trailers', 'al-ahmad-trailer' ),
			'badge'        => __( 'Premium Trailer Fleet', 'al-ahmad-trailer' ),
			'title'        => __( 'TRAILER RENTAL', 'al-ahmad-trailer' ),
			'title_accent' => __( 'ABU DHABI & UAE', 'al-ahmad-trailer' ),
			'desc'         => __( 'Flatbed, lowbed and extended trailers for construction, industrial and heavy cargo transport across all emirates.', 'al-ahmad-trailer' ),
			'alt'          => __( 'Flatbed and lowbed trailer rental Abu Dhabi UAE', 'al-ahmad-trailer' ),
			'image'        => $trailer_image,
			'position'     => 'center center',
			'fit'          => 'cover',
		),
		array(
			'key'          => 'crane',
			'label'        => __( 'Cranes', 'al-ahmad-trailer' ),
			'badge'        => __( 'Mobile Crane Solutions', 'al-ahmad-trailer' ),
			'title'        => __( 'CRANE RENTAL', 'al-ahmad-trailer' ),
			'title_accent' => __( 'UP TO 100 TON', 'al-ahmad-trailer' ),
			'desc'         => __( 'Certified operators, rapid mobilization and safe lifting for construction, oil & gas and industrial projects.', 'al-ahmad-trailer' ),
			'alt'          => __( 'Mobile crane rental for construction projects UAE', 'al-ahmad-trailer' ),
			'image'        => $crane_image,
			'position'     => 'center center',
			'fit'          => 'cover',
		),
		array(
			'key'          => 'pickup',
			'label'        => __( 'Pickups', 'al-ahmad-trailer' ),
			'badge'        => __( 'Pickup & Light Fleet', 'al-ahmad-trailer' ),
			'title'        => __( 'PICKUP RENTAL', 'al-ahmad-trailer' ),
			'title_accent' => __( '24/7 DISPATCH', 'al-ahmad-trailer' ),
			'desc'         => __( 'Reliable pickup trucks for site logistics, material runs and fast-response transport anywhere in the UAE.', 'al-ahmad-trailer' ),
			'alt'          => __( 'Pickup truck rental Abu Dhabi and UAE', 'al-ahmad-trailer' ),
			'image'        => $pickup_image,
			'position'     => 'center center',
			'fit'          => 'cover',
		),
	);

	$custom = aat_get_option( 'hero_image' );
	if ( $custom && $trailer_image === aat_get_default_image( 'trailer' ) ) {
		$slides[0]['image'] = $custom;
	}

	return $slides;
}

/**
 * Gallery image set.
 *
 * @return array
 */
function aat_get_gallery_images() {
	return array(
		aat_get_default_image( 'hero' ),
		aat_get_default_image( 'about' ),
		aat_get_default_image( 'fleet' ),
		aat_get_default_image( 'crane' ),
		aat_get_default_image( 'trailer' ),
		aat_get_default_image( 'transport' ),
		'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=900&q=85',
		'https://images.unsplash.com/photo-1565688534245-05d5b5c4c4c0?auto=format&fit=crop&w=900&q=85',
		'https://images.unsplash.com/photo-159beck7139454-c65e5a89b911?auto=format&fit=crop&w=900&q=85',
	);
}

/**
 * Service fallback image by category.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function aat_get_service_image( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'aat-card' );
	}

	$terms = wp_get_post_terms( $post_id, 'aat_service_category', array( 'fields' => 'names' ) );
	$cat   = ! empty( $terms ) ? strtolower( $terms[0] ) : '';

	if ( false !== strpos( $cat, 'crane' ) ) {
		return aat_get_default_image( 'crane' );
	}
	if ( false !== strpos( $cat, 'pickup' ) ) {
		return aat_get_default_image( 'pickup' );
	}
	if ( false !== strpos( $cat, 'transport' ) ) {
		return aat_get_default_image( 'transport' );
	}

	return aat_get_default_image( 'trailer' );
}

/**
 * High-resolution vehicle image for showcase cards.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function aat_get_vehicle_image_hd( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( ! $url ) {
			$url = get_the_post_thumbnail_url( $post_id, 'full' );
		}
		if ( $url ) {
			return $url;
		}
	}

	return aat_get_vehicle_image( $post_id );
}

/**
 * Fleet showcase image from media library by vehicle key.
 *
 * @param string $key Vehicle image key.
 * @return string
 */
function aat_get_fleet_showcase_image( $key ) {
	$search_map = array(
		'flatbed'   => array( 'Flatbed Trailer', 'flatbed trailer', 'HeroTrailers', 'hero trailers' ),
		'lowbed'    => array( 'Lowbed Trailer', 'lowbed trailer', 'lowbed' ),
		'pickup-3'  => array( '3 Ton Pickup', '3 ton pickup', '3 Ton Pickup Truck' ),
		'pickup-7'  => array( '7 Ton Pickup', '7 ton pickup', 'heropickups', 'hero pickups' ),
		'crane-25'  => array( '25 ton crane', '25 Ton Crane', '25 Ton Mobile Crane', '25-ton-crane' ),
		'crane-50'  => array( '50 ton', '50 Ton Crane', '50 Ton Mobile Crane', '50-ton' ),
		'crane-75'  => array( '75 ton crane', '75 Ton Crane', '75 Ton Mobile Crane', '75-ton-crane' ),
		'crane-100' => array( '100 ton crane', '100 Ton Crane', '100 Ton Mobile Crane', '100-ton-crane' ),
		'crane-120' => array( '120 ton crane', '120 Ton Crane', '120 Ton Mobile Crane', '120-ton-crane' ),
		'crane-150' => array( '150 ton', '150 Ton Crane', '150 Ton Mobile Crane', '150-ton' ),
		'excavator' => array( 'Excavatorr', 'Excavator', 'excavator' ),
		'wheel-loader' => array( 'wheel loader', 'wheel-loader', 'Wheel Loader' ),
		'recovery'  => array( 'recovery', 'Recovery Vehicle', 'recovery vehicle' ),
		'forklift'  => array( 'forklift', 'Forklift' ),
		'double-cabin-pickup' => array( 'double cabin pickup', 'double-cabin-pickup', 'Double Cabin Pickup' ),
		'pickup-range' => array( 'heropickups', 'hero pickups', '7 ton pickup', '3 ton pickup', '12 ton pickup' ),
		'crane-hero'   => array( 'hero cranes', 'hero-cranes', 'HeroTrailers', '50 ton', '100 ton crane' ),
	);

	$fallback_map = array(
		'flatbed'   => 'trailer',
		'lowbed'    => 'trailer',
		'pickup-3'  => 'pickup',
		'pickup-7'  => 'pickup',
		'crane-25'  => 'crane',
		'crane-50'  => 'crane',
		'crane-75'  => 'crane',
		'crane-100' => 'crane',
		'crane-120' => 'crane',
		'crane-150' => 'crane',
		'excavator' => 'fleet',
		'wheel-loader' => 'fleet',
		'recovery'  => 'pickup',
		'forklift'  => 'fleet',
		'double-cabin-pickup' => 'pickup',
		'pickup-range' => 'pickup',
		'crane-hero'   => 'crane',
	);

	$terms    = $search_map[ $key ] ?? array( $key );
	$fallback = $fallback_map[ $key ] ?? 'fleet';

	return aat_get_uploaded_image( $terms, $fallback, 'large' );
}

/**
 * Vehicle fallback image.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function aat_get_vehicle_image( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'aat-fleet' );
	}

	$terms = wp_get_post_terms( $post_id, 'aat_vehicle_type', array( 'fields' => 'names' ) );
	$type  = ! empty( $terms ) ? strtolower( $terms[0] ) : '';

	if ( false !== strpos( $type, 'crane' ) ) {
		return aat_get_default_image( 'crane' );
	}
	if ( false !== strpos( $type, 'pickup' ) ) {
		return aat_get_default_image( 'pickup' );
	}

	return aat_get_default_image( 'fleet' );
}

/**
 * Get site logo attachment ID from customizer or media library.
 *
 * @return int
 */
function aat_get_site_logo_id() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id && wp_get_attachment_url( $logo_id ) ) {
		return $logo_id;
	}

	$search_terms = array(
		'AL Ahmad Trailer Rental Services logo',
		'Al Ahmad Trailer Rental Services logo',
		'AL-Ahmad-Trailer-Rental-Services-logo',
		'al ahmad logo',
	);

	foreach ( $search_terms as $term ) {
		$post = get_page_by_title( $term, OBJECT, 'attachment' );
		if ( $post instanceof WP_Post ) {
			return (int) $post->ID;
		}
	}

	$by_file = aat_find_attachment_by_filename( 'AL-Ahmad-Trailer-Rental-Services-logo' );
	if ( $by_file ) {
		return $by_file;
	}

	return (int) aat_find_attachment_by_filename( 'logo' );
}

/**
 * Get site logo URL.
 *
 * @param string $size Image size.
 * @return string
 */
function aat_get_site_logo_url( $size = 'full' ) {
	$logo_id = aat_get_site_logo_id();
	if ( ! $logo_id ) {
		return '';
	}

	return wp_get_attachment_image_url( $logo_id, $size ) ?: '';
}

/**
 * Render site logo markup.
 *
 * @param array $args Optional classes and image size.
 * @return bool True when logo rendered.
 */
function aat_render_site_logo( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'link_class' => 'aat-logo-link',
			'img_class'  => 'aat-logo-image',
			'size'       => 'full',
		)
	);

	$logo_id = aat_get_site_logo_id();
	if ( ! $logo_id ) {
		return false;
	}

	printf(
		'<a href="%1$s" class="%2$s" rel="home" aria-label="%3$s">',
		esc_url( home_url( '/' ) ),
		esc_attr( $args['link_class'] ),
		esc_attr( get_bloginfo( 'name' ) )
	);

	echo wp_get_attachment_image(
		$logo_id,
		$args['size'],
		false,
		array(
			'class'    => $args['img_class'],
			'alt'      => get_bloginfo( 'name' ),
			'loading'  => 'eager',
			'decoding' => 'async',
		)
	);

	echo '</a>';

	return true;
}

/**
 * Sync uploaded media logo to theme custom logo setting.
 */
function aat_maybe_sync_site_logo() {
	if ( get_option( 'aat_logo_synced_v148' ) ) {
		return;
	}

	$logo_id = aat_get_site_logo_id();
	if ( $logo_id && ! get_theme_mod( 'custom_logo' ) ) {
		set_theme_mod( 'custom_logo', $logo_id );
	}

	update_option( 'aat_logo_synced_v148', true );
}
add_action( 'init', 'aat_maybe_sync_site_logo' );

/**
 * Check if a pixel is near-white background.
 *
 * @param int $r Red.
 * @param int $g Green.
 * @param int $b Blue.
 * @param int $tolerance Tolerance from 255.
 * @return bool
 */
function aat_is_near_white_pixel( $r, $g, $b, $tolerance = 30 ) {
	$min = 255 - $tolerance;

	return $r >= $min && $g >= $min && $b >= $min;
}

/**
 * Remove connected white background from PNG using edge flood fill.
 *
 * @param string $file_path Absolute file path.
 * @param int    $tolerance White tolerance.
 * @return bool
 */
function aat_remove_white_background_from_file( $file_path, $tolerance = 32 ) {
	if ( ! function_exists( 'imagecreatefrompng' ) || ! file_exists( $file_path ) ) {
		return false;
	}

	$image = @imagecreatefrompng( $file_path );
	if ( ! $image ) {
		return false;
	}

	imagealphablending( $image, false );
	imagesavealpha( $image, true );

	$width  = imagesx( $image );
	$height = imagesy( $image );
	$queue  = new SplQueue();
	$seen   = array();

	for ( $x = 0; $x < $width; $x++ ) {
		$queue->enqueue( array( $x, 0 ) );
		$queue->enqueue( array( $x, $height - 1 ) );
	}
	for ( $y = 0; $y < $height; $y++ ) {
		$queue->enqueue( array( 0, $y ) );
		$queue->enqueue( array( $width - 1, $y ) );
	}

	$transparent = imagecolorallocatealpha( $image, 255, 255, 255, 127 );

	while ( ! $queue->isEmpty() ) {
		$point = $queue->dequeue();
		$x     = $point[0];
		$y     = $point[1];
		$key   = $x . ':' . $y;

		if ( isset( $seen[ $key ] ) ) {
			continue;
		}
		$seen[ $key ] = true;

		if ( $x < 0 || $y < 0 || $x >= $width || $y >= $height ) {
			continue;
		}

		$rgba = imagecolorat( $image, $x, $y );
		$r    = ( $rgba >> 16 ) & 0xFF;
		$g    = ( $rgba >> 8 ) & 0xFF;
		$b    = $rgba & 0xFF;

		if ( ! aat_is_near_white_pixel( $r, $g, $b, $tolerance ) ) {
			continue;
		}

		imagesetpixel( $image, $x, $y, $transparent );

		$queue->enqueue( array( $x + 1, $y ) );
		$queue->enqueue( array( $x - 1, $y ) );
		$queue->enqueue( array( $x, $y + 1 ) );
		$queue->enqueue( array( $x, $y - 1 ) );
	}

	$result = imagepng( $image, $file_path );
	imagedestroy( $image );

	return (bool) $result;
}

/**
 * Process heavy crane PNGs once — remove white backgrounds.
 */
function aat_process_crane_transparent_backgrounds() {
	if ( get_option( 'aat_crane_transparent_v2' ) ) {
		return;
	}

	if ( ! function_exists( 'imagecreatefrompng' ) ) {
		return;
	}

	$upload_dir = wp_upload_dir();
	$base_dir   = trailingslashit( $upload_dir['basedir'] ) . '2026/06/';
	$files      = array(
		'75-ton-crane.png',
		'100-ton-crane.png',
		'120-ton-crane.png',
		'150-ton.png',
	);

	foreach ( $files as $file ) {
		$path = $base_dir . $file;
		if ( file_exists( $path ) ) {
			aat_remove_white_background_from_file( $path, 34 );
		}
	}

	update_option( 'aat_crane_transparent_v2', true );
}
add_action( 'init', 'aat_process_crane_transparent_backgrounds', 20 );
