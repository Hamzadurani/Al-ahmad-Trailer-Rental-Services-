<?php
/**
 * Al Ahmad Trailer Rental Services Theme Functions
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

define( 'AAT_VERSION', '1.10.6' );
define( 'AAT_THEME_DIR', get_template_directory() );
define( 'AAT_THEME_URI', get_template_directory_uri() );

require_once AAT_THEME_DIR . '/inc/setup.php';
require_once AAT_THEME_DIR . '/inc/enqueue.php';
require_once AAT_THEME_DIR . '/inc/custom-post-types.php';
require_once AAT_THEME_DIR . '/inc/taxonomies.php';
require_once AAT_THEME_DIR . '/inc/meta-fields.php';
require_once AAT_THEME_DIR . '/inc/ajax-handlers.php';
require_once AAT_THEME_DIR . '/inc/quote-management.php';
require_once AAT_THEME_DIR . '/inc/seo.php';
require_once AAT_THEME_DIR . '/inc/customizer.php';
require_once AAT_THEME_DIR . '/inc/admin-dashboard.php';
require_once AAT_THEME_DIR . '/inc/theme-activation.php';
require_once AAT_THEME_DIR . '/inc/fallback-menu.php';
require_once AAT_THEME_DIR . '/inc/nav-menu.php';
require_once AAT_THEME_DIR . '/inc/acf-json.php';
require_once AAT_THEME_DIR . '/inc/icons.php';
require_once AAT_THEME_DIR . '/inc/images.php';
require_once AAT_THEME_DIR . '/inc/home-data.php';
require_once AAT_THEME_DIR . '/inc/services-data.php';
require_once AAT_THEME_DIR . '/inc/contact-data.php';
