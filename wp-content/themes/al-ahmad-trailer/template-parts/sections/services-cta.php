<?php
/**
 * Services page CTA.
 *
 * @package Al_Ahmad_Trailer
 */

$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
?>
<section class="aat-svc-cta aat-section" id="contact-cta" aria-labelledby="aat-svc-cta-heading">
	<div class="aat-container">
		<div class="aat-svc-cta-box aat-fade-up">
			<div class="aat-svc-cta-glow" aria-hidden="true"></div>
			<div class="aat-svc-cta-content">
				<h2 id="aat-svc-cta-heading"><?php esc_html_e( 'Need Reliable Trailer, Crane or Transport Rental Services?', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'Our experienced team is ready to provide safe, efficient, and affordable transportation solutions for your next project.', 'al-ahmad-trailer' ); ?></p>
			</div>
			<div class="aat-svc-cta-actions">
				<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary aat-btn-lg aat-btn-shine">
					<?php esc_html_e( 'Request Free Quote', 'al-ahmad-trailer' ); ?>
					<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
				</a>
				<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-btn aat-btn-outline-light aat-btn-lg">
					<?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?>
					<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
