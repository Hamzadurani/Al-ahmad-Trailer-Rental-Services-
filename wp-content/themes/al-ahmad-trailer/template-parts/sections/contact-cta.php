<?php
/**
 * Contact page bottom CTA.
 *
 * @package Al_Ahmad_Trailer
 */

$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$wa_link    = 'https://wa.me/' . aat_get_whatsapp();
?>
<section class="aat-contact-cta aat-section" aria-labelledby="aat-contact-cta-heading">
	<div class="aat-container">
		<div class="aat-contact-cta-box aat-fade-up">
			<div class="aat-contact-cta-glow" aria-hidden="true"></div>
			<div class="aat-contact-cta-content">
				<span class="aat-contact-tag is-light"><?php esc_html_e( 'Available 24/7', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-contact-cta-heading"><?php esc_html_e( 'Need Immediate Trailer or Crane Support?', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'Our dispatch team is standing by for urgent rental requests, recovery services and heavy equipment transport across Abu Dhabi and the UAE.', 'al-ahmad-trailer' ); ?></p>
			</div>
			<div class="aat-contact-cta-actions">
				<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary aat-btn-lg aat-btn-shine">
					<?php esc_html_e( 'Request Free Quote', 'al-ahmad-trailer' ); ?>
					<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
				</a>
				<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-btn aat-btn-outline-light aat-btn-lg">
					<?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?>
					<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
				</a>
				<a href="<?php echo esc_url( $wa_link ); ?>" class="aat-btn aat-btn-whatsapp aat-btn-lg" target="_blank" rel="noopener noreferrer">
					<?php echo aat_icon( 'whatsapp', 18 ); // phpcs:ignore ?>
					<?php esc_html_e( 'WhatsApp', 'al-ahmad-trailer' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
