<?php
/**
 * Detailed rental service blocks.
 *
 * @package Al_Ahmad_Trailer
 */

$blocks = aat_get_services_rental_blocks();
?>
<section class="aat-svc-rental aat-section" id="rental-services" aria-labelledby="aat-svc-rental-heading">
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up">
			<span class="aat-svc-tag"><?php esc_html_e( 'Our Rental Services', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-rental-heading"><?php esc_html_e( 'Trailer, Crane, Pickup & Equipment Rental', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Explore our core rental categories with flexible daily, weekly and monthly packages backed by experienced operators and certified drivers.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-svc-rental-list">
			<?php foreach ( $blocks as $i => $block ) : ?>
				<article
					id="<?php echo esc_attr( $block['id'] ); ?>"
					class="aat-svc-rental-block aat-fade-up aat-stagger<?php echo 0 !== $i % 2 ? ' is-reverse' : ''; ?>"
					style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s;"
				>
					<div class="aat-svc-rental-media">
						<img src="<?php echo esc_url( $block['image_url'] ); ?>" alt="<?php echo esc_attr( $block['title'] ); ?>" loading="lazy" width="640" height="480">
						<span class="aat-svc-rental-media-accent" aria-hidden="true"></span>
					</div>
					<div class="aat-svc-rental-content">
						<h3><?php echo esc_html( $block['title'] ); ?></h3>

						<?php if ( ! empty( $block['items'] ) ) : ?>
							<div class="aat-svc-rental-items">
								<?php if ( $block['label'] ) : ?>
									<strong><?php echo esc_html( $block['label'] ); ?></strong>
								<?php endif; ?>
								<ul>
									<?php foreach ( $block['items'] as $item ) : ?>
										<li><?php echo esc_html( $item ); ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<p><?php echo esc_html( $block['description'] ); ?></p>

						<a href="<?php echo esc_url( $block['url'] ); ?>" class="aat-btn aat-btn-primary">
							<?php esc_html_e( 'Learn More', 'al-ahmad-trailer' ); ?>
							<?php echo aat_icon( 'arrow', 16 ); // phpcs:ignore ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
