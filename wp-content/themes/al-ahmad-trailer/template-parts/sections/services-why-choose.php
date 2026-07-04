<?php
/**
 * Why choose us – services page.
 *
 * @package Al_Ahmad_Trailer
 */

$benefits = aat_get_services_why_choose();
?>
<section class="aat-svc-why aat-section" id="why-choose" aria-labelledby="aat-svc-why-heading">
	<div class="aat-svc-why-bg" aria-hidden="true">
		<span class="aat-svc-why-orb"></span>
	</div>
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up">
			<span class="aat-svc-tag"><?php esc_html_e( 'Why Choose Us', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-why-heading"><?php esc_html_e( 'Why Choose Al Ahmad Trailer Rental Services', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Professional service, competitive rates and a commitment to safe, on-time delivery on every project.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-svc-why-grid">
			<?php foreach ( $benefits as $i => $benefit ) : ?>
				<div class="aat-svc-why-card aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( ( $i % 5 ) * 0.05 ); ?>s;">
					<span class="aat-svc-why-check" aria-hidden="true">✔</span>
					<span><?php echo esc_html( $benefit ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
