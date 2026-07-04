</main>

<?php
$phone_raw = preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$wa_link   = 'https://wa.me/' . aat_get_whatsapp() . '?text=' . rawurlencode( __( 'Hello, I would like to inquire about Al Ahmad Trailer Rental Services.', 'al-ahmad-trailer' ) );
?>
<footer class="aat-footer-pro" role="contentinfo">
	<div class="aat-footer-pro-bg" aria-hidden="true">
		<span class="aat-footer-pro-orb aat-footer-pro-orb-1"></span>
		<span class="aat-footer-pro-orb aat-footer-pro-orb-2"></span>
		<span class="aat-footer-pro-grid-lines"></span>
	</div>

	<div class="aat-footer-pro-main">
		<div class="aat-container">
			<div class="aat-footer-pro-grid">
				<div class="aat-footer-pro-col aat-footer-pro-brand aat-fade-up">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aat-footer-pro-logo aat-logo-text">
						<span class="aat-logo-mark" aria-hidden="true"></span>
						<span class="aat-logo-copy">
							<span class="aat-logo-primary">Al Ahmad</span>
							<span class="aat-logo-secondary">Trailer Rental Services</span>
						</span>
					</a>
					<p class="aat-footer-pro-tagline">
						<?php esc_html_e( 'Professional trailer, crane and pickup rental across Abu Dhabi. Licensed, insured and operational around the clock.', 'al-ahmad-trailer' ); ?>
					</p>

					<div class="aat-footer-pro-badges">
						<span class="aat-footer-pro-badge"><?php echo aat_icon( 'clock', 14 ); // phpcs:ignore ?> <?php esc_html_e( '24/7 Dispatch', 'al-ahmad-trailer' ); ?></span>
						<span class="aat-footer-pro-badge"><?php echo aat_icon( 'shield', 14 ); // phpcs:ignore ?> <?php esc_html_e( 'Fully Insured', 'al-ahmad-trailer' ); ?></span>
						<span class="aat-footer-pro-badge"><?php echo aat_icon( 'location', 14 ); // phpcs:ignore ?> <?php esc_html_e( 'Musaffah · Abu Dhabi', 'al-ahmad-trailer' ); ?></span>
					</div>
				</div>

				<div class="aat-footer-pro-col aat-fade-up aat-stagger" style="--delay: 0.08s;">
					<h4 class="aat-footer-pro-heading">
						<span class="aat-footer-pro-heading-line" aria-hidden="true"></span>
						<?php esc_html_e( 'Quick Links', 'al-ahmad-trailer' ); ?>
					</h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'aat-footer-pro-links',
							'fallback_cb'    => 'aat_fallback_menu',
							'depth'          => 1,
						)
					);
					?>
				</div>

				<div class="aat-footer-pro-col aat-fade-up aat-stagger" style="--delay: 0.16s;">
					<h4 class="aat-footer-pro-heading">
						<span class="aat-footer-pro-heading-line" aria-hidden="true"></span>
						<?php esc_html_e( 'Our Services', 'al-ahmad-trailer' ); ?>
					</h4>
					<ul class="aat-footer-pro-links">
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Trailer Rental', 'al-ahmad-trailer' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Crane Rental', 'al-ahmad-trailer' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Pickup Rental', 'al-ahmad-trailer' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Heavy Equipment Transport', 'al-ahmad-trailer' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/fleet/' ) ); ?>"><?php esc_html_e( 'View Our Fleet', 'al-ahmad-trailer' ); ?></a></li>
					</ul>
				</div>

				<div class="aat-footer-pro-col aat-fade-up aat-stagger" style="--delay: 0.24s;">
					<h4 class="aat-footer-pro-heading">
						<span class="aat-footer-pro-heading-line" aria-hidden="true"></span>
						<?php esc_html_e( 'Contact Us', 'al-ahmad-trailer' ); ?>
					</h4>
					<ul class="aat-footer-pro-contact">
						<li class="aat-footer-pro-contact-item">
							<div class="aat-footer-pro-contact-icon"><?php echo aat_icon( 'location', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Location', 'al-ahmad-trailer' ); ?></strong>
								<span><?php echo esc_html( aat_get_option( 'address', 'Musaffah Industrial Area, Abu Dhabi, UAE' ) ); ?></span>
							</div>
						</li>
						<li class="aat-footer-pro-contact-item">
							<div class="aat-footer-pro-contact-icon"><?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Phone', 'al-ahmad-trailer' ); ?></strong>
								<a href="tel:<?php echo esc_attr( $phone_raw ); ?>"><?php echo esc_html( aat_get_phone() ); ?></a>
							</div>
						</li>
						<li class="aat-footer-pro-contact-item">
							<div class="aat-footer-pro-contact-icon aat-footer-pro-contact-icon-wa"><?php echo aat_icon( 'whatsapp', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'WhatsApp', 'al-ahmad-trailer' ); ?></strong>
								<a href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( aat_get_phone() ); ?></a>
							</div>
						</li>
						<li class="aat-footer-pro-contact-item">
							<div class="aat-footer-pro-contact-icon"><?php echo aat_icon( 'email', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Email', 'al-ahmad-trailer' ); ?></strong>
								<a href="mailto:<?php echo esc_attr( aat_get_email() ); ?>"><?php echo esc_html( aat_get_email() ); ?></a>
							</div>
						</li>
						<li class="aat-footer-pro-contact-item">
							<div class="aat-footer-pro-contact-icon"><?php echo aat_icon( 'clock', 18 ); // phpcs:ignore ?></div>
							<div>
								<strong><?php esc_html_e( 'Availability', 'al-ahmad-trailer' ); ?></strong>
								<span><?php echo esc_html( aat_get_option( 'office_timing', '24/7 Available' ) ); ?></span>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>

	<div class="aat-footer-pro-bottom">
		<div class="aat-container aat-footer-pro-bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'al-ahmad-trailer' ); ?></p>
		</div>
	</div>
</footer>

<a href="<?php echo esc_url( $wa_link ); ?>" class="aat-float-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'al-ahmad-trailer' ); ?>">
	<span class="aat-float-whatsapp-pulse" aria-hidden="true"></span>
	<?php echo aat_icon( 'whatsapp', 28 ); // phpcs:ignore ?>
</a>

<button type="button" class="aat-back-top" id="aat-back-top" aria-label="<?php esc_attr_e( 'Back to top', 'al-ahmad-trailer' ); ?>">
	<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
