<?php
/**
 * One-time theme setup script.
 * Run via browser: /wp-content/themes/al-ahmad-trailer/setup-theme.php
 * Or CLI: php setup-theme.php
 * Delete this file after setup for security.
 */

define( 'WP_USE_THEMES', false );
require_once dirname( __DIR__, 3 ) . '/wp-load.php';

if ( ! current_user_can( 'switch_themes' ) && 'cli' !== php_sapi_name() ) {
	wp_die( 'Unauthorized. Please log in as admin or run via CLI.' );
}

switch_theme( 'al-ahmad-trailer' );

if ( function_exists( 'aat_theme_activation' ) ) {
	delete_option( 'aat_theme_setup_done' );
	aat_theme_activation();
}

flush_rewrite_rules();

echo "Theme activated successfully!\n";
echo "Home URL: " . home_url( '/' ) . "\n";
echo "Admin: " . admin_url( '/' ) . "\n";
