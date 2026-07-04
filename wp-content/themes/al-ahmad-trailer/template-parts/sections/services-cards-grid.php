<?php
/**
 * Professional service cards grid – 11 services.
 *
 * @package Al_Ahmad_Trailer
 */

$cards = aat_get_services_page_cards();
?>
<section class="aat-svc-cards aat-section" id="all-services" aria-labelledby="aat-svc-cards-heading">
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up">
			<span class="aat-svc-tag"><?php esc_html_e( 'All Services', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-cards-heading"><?php esc_html_e( 'Professional Rental & Transport Services', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Browse our complete range of trailer, crane, pickup, recovery and equipment transportation services across the UAE.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-svc-cards-grid">
			<?php foreach ( $cards as $i => $card ) : ?>
				<a
					href="<?php echo esc_url( $card['url'] ); ?>"
					class="aat-svc-card aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( ( $i % 4 ) * 0.06 ); ?>s;"
				>
					<div class="aat-svc-card-image">
						<img src="<?php echo esc_url( $card['image_url'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy" width="480" height="320">
						<span class="aat-svc-card-icon"><?php echo aat_icon( $card['icon'], 22 ); // phpcs:ignore ?></span>
					</div>
					<div class="aat-svc-card-body">
						<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<p><?php echo esc_html( $card['desc'] ); ?></p>
						<span class="aat-svc-card-link">
							<?php esc_html_e( 'Learn More', 'al-ahmad-trailer' ); ?>
							<?php echo aat_icon( 'arrow', 16 ); // phpcs:ignore ?>
						</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
