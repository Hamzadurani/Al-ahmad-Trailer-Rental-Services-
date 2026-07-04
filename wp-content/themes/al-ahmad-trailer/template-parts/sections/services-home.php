<?php
/**
 * Premium services section – icon cards, no images.
 *
 * @package Al_Ahmad_Trailer
 */

$services = aat_get_home_services();
?>
<section class="aat-services-pro aat-section" id="services" aria-labelledby="aat-services-pro-heading">
	<div class="aat-services-pro-bg" aria-hidden="true">
		<span class="aat-services-pro-orb"></span>
		<span class="aat-services-pro-mesh"></span>
	</div>

	<div class="aat-container">
		<div class="aat-services-pro-top aat-fade-up">
			<span class="aat-services-pro-tag"><?php esc_html_e( 'Our Services', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-services-pro-heading">
				<span class="aat-services-pro-title-dark"><?php esc_html_e( 'Complete Transport', 'al-ahmad-trailer' ); ?></span>
				<span class="aat-services-pro-title-accent"><?php esc_html_e( '& Rental Solutions', 'al-ahmad-trailer' ); ?></span>
			</h2>
			<p class="aat-services-pro-lead">
				<?php esc_html_e( 'From heavy equipment movement to crane and pickup rental — we deliver end-to-end logistics support across Abu Dhabi, Musaffah and all UAE emirates.', 'al-ahmad-trailer' ); ?>
			</p>
		</div>

		<div class="aat-services-pro-grid">
			<?php foreach ( $services as $i => $service ) : ?>
				<article
					class="aat-services-pro-card aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( ( $i % 3 ) * 0.08 ); ?>s;"
				>
					<span class="aat-services-pro-num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div class="aat-services-pro-icon">
						<?php echo aat_icon( $service['icon'] ?? 'truck', 24 ); // phpcs:ignore ?>
					</div>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['desc'] ); ?></p>
					<span class="aat-services-pro-shine" aria-hidden="true"></span>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="aat-services-pro-cta aat-fade-up">
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="aat-btn aat-btn-primary aat-btn-lg">
				<?php esc_html_e( 'View All Services', 'al-ahmad-trailer' ); ?>
				<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
			</a>
		</div>
	</div>
</section>
