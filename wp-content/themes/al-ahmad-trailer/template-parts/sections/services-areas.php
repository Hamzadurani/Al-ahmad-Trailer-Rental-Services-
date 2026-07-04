<?php
/**
 * Service areas – services page.
 *
 * @package Al_Ahmad_Trailer
 */

$areas = aat_get_services_areas();
?>
<section class="aat-svc-areas aat-section" id="service-areas" aria-labelledby="aat-svc-areas-heading">
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up">
			<span class="aat-svc-tag"><?php esc_html_e( 'Service Areas', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-areas-heading"><?php esc_html_e( 'Serving All Areas of Abu Dhabi', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Fast dispatch and reliable coverage across Abu Dhabi industrial zones, communities, ports and project sites throughout the emirate.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-svc-areas-grid">
			<?php foreach ( $areas as $i => $area ) : ?>
				<div class="aat-svc-area-card aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( ( $i % 4 ) * 0.05 ); ?>s;">
					<span class="aat-svc-area-pin"><?php echo aat_icon( 'location', 18 ); // phpcs:ignore ?></span>
					<span><?php echo esc_html( $area ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
