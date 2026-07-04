<?php
/**
 * Service areas on contact page.
 *
 * @package Al_Ahmad_Trailer
 */

$areas = aat_get_contact_service_areas();
?>
<section class="aat-contact-areas aat-section" aria-labelledby="aat-contact-areas-heading">
	<div class="aat-container">
		<div class="aat-contact-areas-head aat-fade-up">
			<span class="aat-contact-tag"><?php esc_html_e( 'Service Areas', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-contact-areas-heading"><?php esc_html_e( 'We Serve Abu Dhabi & Across the UAE', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Fast dispatch to industrial zones, ports, construction sites and project locations throughout the emirates.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-contact-areas-grid">
			<?php foreach ( $areas as $i => $area ) : ?>
				<div class="aat-contact-area-chip aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( ( $i % 4 ) * 0.05 ); ?>s;">
					<span class="aat-contact-area-icon"><?php echo aat_icon( 'location', 16 ); // phpcs:ignore ?></span>
					<?php echo esc_html( $area ); ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="aat-contact-areas-links aat-fade-up">
			<a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>" class="aat-btn aat-btn-outline">
				<?php esc_html_e( 'View All Locations', 'al-ahmad-trailer' ); ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="aat-btn aat-btn-primary">
				<?php esc_html_e( 'Browse Services', 'al-ahmad-trailer' ); ?>
				<?php echo aat_icon( 'arrow', 16 ); // phpcs:ignore ?>
			</a>
		</div>
	</div>
</section>
