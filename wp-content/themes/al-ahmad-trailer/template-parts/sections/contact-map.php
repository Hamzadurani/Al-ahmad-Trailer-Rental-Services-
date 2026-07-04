<?php
/**
 * Map section with location panel.
 *
 * @package Al_Ahmad_Trailer
 */

$location = aat_get_contact_map_location();
?>
<section class="aat-contact-map aat-section" aria-labelledby="aat-contact-map-heading">
	<div class="aat-container">
		<div class="aat-contact-map-head aat-fade-up">
			<span class="aat-contact-tag"><?php esc_html_e( 'Find Us', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-contact-map-heading"><?php esc_html_e( 'Visit Our Musaffah Office', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Located in Musaffah Industrial Area — easy access for fleet inspections, project meetings and dispatch coordination across Abu Dhabi.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-contact-map-layout">
			<aside class="aat-contact-map-info aat-fade-up" aria-label="<?php esc_attr_e( 'Office location details', 'al-ahmad-trailer' ); ?>">
				<div class="aat-contact-map-card">
					<span class="aat-contact-map-area"><?php echo esc_html( $location['area'] ); ?></span>
					<h3><?php esc_html_e( 'Office Location', 'al-ahmad-trailer' ); ?></h3>
					<p class="aat-contact-map-address"><?php echo esc_html( $location['address'] ); ?></p>

					<ul class="aat-contact-map-meta">
						<li>
							<div class="aat-contact-map-meta-icon"><?php echo aat_icon( 'location', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Area', 'al-ahmad-trailer' ); ?></strong>
								<span><?php echo esc_html( $location['city'] ); ?></span>
							</div>
						</li>
						<li>
							<div class="aat-contact-map-meta-icon"><?php echo aat_icon( 'clock', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Office Timing', 'al-ahmad-trailer' ); ?></strong>
								<span><?php echo esc_html( $location['timing'] ); ?></span>
							</div>
						</li>
						<li>
							<div class="aat-contact-map-meta-icon"><?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Phone', 'al-ahmad-trailer' ); ?></strong>
								<a href="<?php echo esc_url( $location['phone_link'] ); ?>"><?php echo esc_html( $location['phone'] ); ?></a>
							</div>
						</li>
					</ul>

					<div class="aat-contact-map-actions">
						<a href="<?php echo esc_url( $location['directions_url'] ); ?>" class="aat-btn aat-btn-primary aat-btn-lg" target="_blank" rel="noopener noreferrer">
							<?php echo aat_icon( 'location', 18 ); // phpcs:ignore ?>
							<?php esc_html_e( 'Get Directions', 'al-ahmad-trailer' ); ?>
						</a>
						<a href="<?php echo esc_url( $location['maps_url'] ); ?>" class="aat-btn aat-btn-outline aat-btn-lg" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Open in Google Maps', 'al-ahmad-trailer' ); ?>
							<?php echo aat_icon( 'arrow', 16 ); // phpcs:ignore ?>
						</a>
					</div>
				</div>

				<div class="aat-contact-map-nearby">
					<span><?php esc_html_e( 'Nearby zones we serve', 'al-ahmad-trailer' ); ?></span>
					<ul>
						<?php foreach ( $location['nearby'] as $zone ) : ?>
							<li><?php echo esc_html( $zone ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</aside>

			<div class="aat-contact-map-visual aat-fade-up">
				<div class="aat-contact-map-frame">
					<iframe
						src="<?php echo esc_url( $location['embed_url'] ); ?>"
						width="100%"
						height="100%"
						style="border:0;"
						allowfullscreen=""
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						title="<?php esc_attr_e( 'Al Ahmad Trailer Rental Services Musaffah office location', 'al-ahmad-trailer' ); ?>"
					></iframe>
					<div class="aat-contact-map-badge">
						<?php echo aat_icon( 'location', 16 ); // phpcs:ignore ?>
						<span><?php esc_html_e( 'Musaffah, Abu Dhabi', 'al-ahmad-trailer' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
