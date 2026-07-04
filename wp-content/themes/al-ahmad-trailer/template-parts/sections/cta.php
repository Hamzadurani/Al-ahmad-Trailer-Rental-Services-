<?php
/**
 * CTA section – landing page.
 *
 * @package Al_Ahmad_Trailer
 */

$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$wa_link    = 'https://wa.me/' . aat_get_whatsapp();
?>
<section class="aat-cta aat-section aat-cta-landing" id="contact-cta">
	<div class="aat-container">
		<div class="aat-cta-box aat-fade-up aat-cta-pulse">
			<div class="aat-cta-glow"></div>
			<div class="aat-cta-content">
				<span class="aat-section-tag aat-section-tag-light"><?php esc_html_e( 'Available 24/7', 'al-ahmad-trailer' ); ?></span>
				<h2><?php esc_html_e( 'Need a Trailer Today?', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'Get immediate assistance from our operations team. Fast dispatch across Abu Dhabi, Musaffah, ICAD and all UAE emirates.', 'al-ahmad-trailer' ); ?></p>
			</div>
			<div class="aat-cta-actions">
				<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-btn aat-btn-primary aat-btn-lg aat-btn-shine">
					<?php echo aat_icon( 'phone', 20 ); // phpcs:ignore ?>
					<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
				</a>
				<a href="<?php echo esc_url( $wa_link ); ?>" class="aat-btn aat-btn-whatsapp aat-btn-lg" target="_blank" rel="noopener noreferrer">
					<?php echo aat_icon( 'whatsapp', 20 ); // phpcs:ignore ?>
					<?php esc_html_e( 'WhatsApp', 'al-ahmad-trailer' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
