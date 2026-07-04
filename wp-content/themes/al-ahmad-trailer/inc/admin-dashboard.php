<?php
/**
 * Premium admin dashboard.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register admin menu.
 */
function aat_admin_menu() {
	add_menu_page(
		__( 'Al Ahmad Dashboard', 'al-ahmad-trailer' ),
		__( 'Al Ahmad', 'al-ahmad-trailer' ),
		'manage_options',
		'aat-dashboard',
		'aat_dashboard_page',
		'dashicons-admin-site-alt3',
		3
	);

	add_submenu_page(
		'aat-dashboard',
		__( 'Dashboard', 'al-ahmad-trailer' ),
		__( 'Dashboard', 'al-ahmad-trailer' ),
		'manage_options',
		'aat-dashboard',
		'aat_dashboard_page'
	);

	add_submenu_page(
		'aat-dashboard',
		__( 'Quote Requests', 'al-ahmad-trailer' ),
		__( 'Quotes', 'al-ahmad-trailer' ),
		'manage_options',
		'edit.php?post_type=aat_quote'
	);

	add_submenu_page(
		'aat-dashboard',
		__( 'Fleet Management', 'al-ahmad-trailer' ),
		__( 'Fleet', 'al-ahmad-trailer' ),
		'edit_posts',
		'edit.php?post_type=aat_vehicle'
	);

	add_submenu_page(
		'aat-dashboard',
		__( 'Services', 'al-ahmad-trailer' ),
		__( 'Services', 'al-ahmad-trailer' ),
		'edit_posts',
		'edit.php?post_type=aat_service'
	);
}
add_action( 'admin_menu', 'aat_admin_menu' );

/**
 * Dashboard page render.
 */
function aat_dashboard_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$counts = array(
		'vehicles'     => wp_count_posts( 'aat_vehicle' )->publish,
		'services'     => wp_count_posts( 'aat_service' )->publish,
		'quotes'       => wp_count_posts( 'aat_quote' )->publish,
		'testimonials' => wp_count_posts( 'aat_testimonial' )->publish,
		'projects'     => wp_count_posts( 'aat_project' )->publish,
		'faqs'         => wp_count_posts( 'aat_faq' )->publish,
	);

	$pending_quotes = get_posts( array(
		'post_type'      => 'aat_quote',
		'posts_per_page' => 5,
		'meta_query'     => array(
			array(
				'key'   => 'aat_quote_status',
				'value' => 'pending',
			),
		),
	) );

	$export_url = wp_nonce_url( admin_url( 'admin-post.php?action=aat_export_quotes' ), 'aat_export_quotes' );
	?>
	<div class="wrap aat-admin-wrap">
		<div class="aat-admin-header">
			<h1><?php esc_html_e( 'Al Ahmad Trailer Rental Services', 'al-ahmad-trailer' ); ?></h1>
			<p><?php esc_html_e( 'Premium website management dashboard', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-admin-stats">
			<div class="aat-admin-stat-card">
				<span class="aat-admin-stat-num"><?php echo esc_html( $counts['vehicles'] ); ?></span>
				<span class="aat-admin-stat-label"><?php esc_html_e( 'Fleet Vehicles', 'al-ahmad-trailer' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aat_vehicle' ) ); ?>" class="button"><?php esc_html_e( 'Manage Fleet', 'al-ahmad-trailer' ); ?></a>
			</div>
			<div class="aat-admin-stat-card">
				<span class="aat-admin-stat-num"><?php echo esc_html( $counts['services'] ); ?></span>
				<span class="aat-admin-stat-label"><?php esc_html_e( 'Services', 'al-ahmad-trailer' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aat_service' ) ); ?>" class="button"><?php esc_html_e( 'Manage Services', 'al-ahmad-trailer' ); ?></a>
			</div>
			<div class="aat-admin-stat-card accent">
				<span class="aat-admin-stat-num"><?php echo esc_html( $counts['quotes'] ); ?></span>
				<span class="aat-admin-stat-label"><?php esc_html_e( 'Quote Requests', 'al-ahmad-trailer' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aat_quote' ) ); ?>" class="button button-primary"><?php esc_html_e( 'View Quotes', 'al-ahmad-trailer' ); ?></a>
			</div>
			<div class="aat-admin-stat-card">
				<span class="aat-admin-stat-num"><?php echo esc_html( $counts['testimonials'] ); ?></span>
				<span class="aat-admin-stat-label"><?php esc_html_e( 'Testimonials', 'al-ahmad-trailer' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aat_testimonial' ) ); ?>" class="button"><?php esc_html_e( 'Manage', 'al-ahmad-trailer' ); ?></a>
			</div>
		</div>

		<div class="aat-admin-grid">
			<div class="aat-admin-panel">
				<h2><?php esc_html_e( 'Quick Actions', 'al-ahmad-trailer' ); ?></h2>
				<div class="aat-quick-actions">
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=aat_vehicle' ) ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-plus-alt"></span> <?php esc_html_e( 'Add Vehicle', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=aat_service' ) ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-plus-alt"></span> <?php esc_html_e( 'Add Service', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-edit"></span> <?php esc_html_e( 'Add Blog Post', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-format-gallery"></span> <?php esc_html_e( 'Manage Gallery', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aat_testimonial' ) ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-format-quote"></span> <?php esc_html_e( 'Testimonials', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=aat_faq' ) ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-editor-help"></span> <?php esc_html_e( 'Manage FAQs', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( $export_url ); ?>" class="aat-quick-btn"><span class="dashicons dashicons-download"></span> <?php esc_html_e( 'Export Quotes CSV', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aat-quick-btn" target="_blank"><span class="dashicons dashicons-external"></span> <?php esc_html_e( 'View Website', 'al-ahmad-trailer' ); ?></a>
				</div>
			</div>

			<div class="aat-admin-panel">
				<h2><?php esc_html_e( 'Recent Quote Requests', 'al-ahmad-trailer' ); ?></h2>
				<?php if ( empty( $pending_quotes ) ) : ?>
					<p><?php esc_html_e( 'No pending quote requests.', 'al-ahmad-trailer' ); ?></p>
				<?php else : ?>
					<table class="widefat striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Customer', 'al-ahmad-trailer' ); ?></th>
								<th><?php esc_html_e( 'Phone', 'al-ahmad-trailer' ); ?></th>
								<th><?php esc_html_e( 'Vehicle', 'al-ahmad-trailer' ); ?></th>
								<th><?php esc_html_e( 'Date', 'al-ahmad-trailer' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $pending_quotes as $quote ) : ?>
								<tr>
									<td><a href="<?php echo esc_url( get_edit_post_link( $quote->ID ) ); ?>"><?php echo esc_html( aat_get_quote_meta( $quote->ID, 'customer_name' ) ); ?></a></td>
									<td><?php echo esc_html( aat_get_quote_meta( $quote->ID, 'phone' ) ); ?></td>
									<td><?php echo esc_html( aat_get_quote_meta( $quote->ID, 'vehicle_required' ) ); ?></td>
									<td><?php echo esc_html( get_the_date( '', $quote ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Admin footer branding.
 *
 * @param string $text Footer text.
 * @return string
 */
function aat_admin_footer( $text ) {
	return sprintf(
		/* translators: %s: theme name */
		__( 'Powered by %s Theme', 'al-ahmad-trailer' ),
		'<strong>Al Ahmad Trailer Rental Services</strong>'
	);
}
add_filter( 'admin_footer_text', 'aat_admin_footer' );
