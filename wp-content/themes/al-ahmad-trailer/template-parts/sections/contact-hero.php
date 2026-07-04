<?php
/**
 * Contact page hero.
 *
 * @package Al_Ahmad_Trailer
 */

$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$wa_link    = 'https://wa.me/' . aat_get_whatsapp() . '?text=' . rawurlencode( __( 'Hello, I would like to contact Al Ahmad Trailer Rental Services.', 'al-ahmad-trailer' ) );
$details    = aat_get_contact_office_details();
$trust      = aat_get_contact_trust_points();
?>
<section class="aat-contact-hero" aria-labelledby="aat-contact-hero-heading">
	<div class="aat-contact-hero-bg" aria-hidden="true">
		<span class="aat-contact-hero-orb aat-contact-hero-orb-1"></span>
		<span class="aat-contact-hero-orb aat-contact-hero-orb-2"></span>
		<span class="aat-contact-hero-grid-lines"></span>
	</div>

	<div class="aat-container">
		<?php aat_breadcrumbs(); ?>

		<div class="aat-contact-hero-wrap">
			<div class="aat-contact-hero-content aat-fade-up">
				<span class="aat-contact-hero-tag"><?php esc_html_e( 'Contact Us', 'al-ahmad-trailer' ); ?></span>
				<h1 id="aat-contact-hero-heading">
					<span class="aat-contact-hero-title-dark"><?php esc_html_e( 'Get in Touch for Trailer, Crane', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-contact-hero-title-accent"><?php esc_html_e( '& Transport Rental in Abu Dhabi', 'al-ahmad-trailer' ); ?></span>
				</h1>
				<p class="aat-contact-hero-lead">
					<?php esc_html_e( 'Our operations team is ready to help with trailer rental, crane rental, pickup rental, recovery services and heavy equipment transportation across Abu Dhabi and all UAE emirates.', 'al-ahmad-trailer' ); ?>
				</p>

				<ul class="aat-contact-hero-trust" aria-label="<?php esc_attr_e( 'Why contact us', 'al-ahmad-trailer' ); ?>">
					<?php foreach ( array_slice( $trust, 0, 3 ) as $point ) : ?>
						<li><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>

				<div class="aat-contact-hero-actions">
					<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-btn aat-btn-primary aat-btn-lg aat-btn-shine">
						<?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?>
						<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
					</a>
					<a href="<?php echo esc_url( $wa_link ); ?>" class="aat-btn aat-btn-outline aat-btn-lg" target="_blank" rel="noopener noreferrer">
						<?php echo aat_icon( 'whatsapp', 18 ); // phpcs:ignore ?>
						<?php esc_html_e( 'WhatsApp', 'al-ahmad-trailer' ); ?>
					</a>
				</div>
			</div>

			<aside class="aat-contact-hero-panel aat-fade-up" aria-label="<?php esc_attr_e( 'Office contact details', 'al-ahmad-trailer' ); ?>">
				<div class="aat-contact-hero-panel-head">
					<div class="aat-contact-hero-panel-icon"><?php echo aat_icon( 'location', 22 ); // phpcs:ignore ?></div>
					<div>
						<strong><?php esc_html_e( 'Reach Our Team', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Fast quotes & 24/7 dispatch support', 'al-ahmad-trailer' ); ?></span>
					</div>
				</div>

				<ul class="aat-contact-hero-panel-list">
					<?php foreach ( $details as $item ) : ?>
						<li>
							<div class="aat-contact-hero-panel-item-icon"><?php echo aat_icon( $item['icon'], 18 ); // phpcs:ignore ?></div>
							<div>
								<span class="aat-contact-hero-panel-label"><?php echo esc_html( $item['label'] ); ?></span>
								<?php if ( ! empty( $item['link'] ) ) : ?>
									<a href="<?php echo esc_url( $item['link'] ); ?>"><?php echo esc_html( $item['value'] ); ?></a>
								<?php else : ?>
									<strong><?php echo esc_html( $item['value'] ); ?></strong>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-contact-hero-panel-cta">
					<?php esc_html_e( 'Request a Free Quote', 'al-ahmad-trailer' ); ?>
					<?php echo aat_icon( 'arrow', 16 ); // phpcs:ignore ?>
				</a>
			</aside>
		</div>
	</div>
</section>
