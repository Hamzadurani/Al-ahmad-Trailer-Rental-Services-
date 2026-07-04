<?php
/**
 * Load ACF JSON from theme.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'acf/settings/save_json', function () {
	return AAT_THEME_DIR . '/acf-json';
} );

add_filter( 'acf/settings/load_json', function ( $paths ) {
	$paths[] = AAT_THEME_DIR . '/acf-json';
	return $paths;
} );
