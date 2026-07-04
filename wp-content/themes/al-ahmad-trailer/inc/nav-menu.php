<?php
/**
 * Navigation menu helpers.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages excluded from primary/mobile header navigation.
 *
 * @return array
 */
function aat_get_excluded_nav_slugs() {
	return array( 'locations', 'gallery', 'get-quote', 'fleet', 'blogs' );
}

/**
 * Filter menu items on front-end navigation.
 *
 * @param array    $items Menu items.
 * @param stdClass $args  Menu args.
 * @return array
 */
function aat_filter_nav_menu_items( $items, $args ) {
	if ( empty( $args->theme_location ) || ! in_array( $args->theme_location, array( 'primary', 'mobile' ), true ) ) {
		return $items;
	}

	$exclude = aat_get_excluded_nav_slugs();

	foreach ( $items as $key => $item ) {
		if ( 'page' !== $item->object ) {
			continue;
		}
		$page = get_post( $item->object_id );
		if ( $page && in_array( $page->post_name, $exclude, true ) ) {
			unset( $items[ $key ] );
		}
	}

	return array_values( $items );
}
add_filter( 'wp_nav_menu_objects', 'aat_filter_nav_menu_items', 10, 2 );

/**
 * Remove excluded pages from saved primary menu (one-time sync).
 */
function aat_sync_primary_menu_items() {
	if ( get_option( 'aat_menu_synced_v135' ) ) {
		return;
	}

	$locations = get_nav_menu_locations();
	$menu_ids  = array_filter(
		array(
			$locations['primary'] ?? 0,
			$locations['mobile'] ?? 0,
			$locations['footer'] ?? 0,
		)
	);
	$menu_ids = array_unique( array_map( 'intval', $menu_ids ) );

	if ( empty( $menu_ids ) ) {
		update_option( 'aat_menu_synced_v135', 1 );
		return;
	}

	$exclude = aat_get_excluded_nav_slugs();

	foreach ( $menu_ids as $menu_id ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( ! $items ) {
			continue;
		}

		foreach ( $items as $item ) {
			if ( 'page' !== $item->object ) {
				continue;
			}
			$page = get_post( $item->object_id );
			if ( $page && in_array( $page->post_name, $exclude, true ) ) {
				wp_delete_post( $item->ID, true );
			}
		}
	}

	update_option( 'aat_menu_synced_v135', 1 );
}
add_action( 'init', 'aat_sync_primary_menu_items' );
