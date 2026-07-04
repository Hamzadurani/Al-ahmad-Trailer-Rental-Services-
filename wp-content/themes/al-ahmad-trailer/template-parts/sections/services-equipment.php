<?php
/**
 * Heavy equipment transport grid.
 *
 * @package Al_Ahmad_Trailer
 */

$section    = aat_get_services_equipment_section();
$highlights = $section['highlights'] ?? array();
$items      = $section['items'] ?? array();
?>
<section class="aat-svc-equipment aat-section" id="equipment-transport" aria-labelledby="aat-svc-equipment-heading">
	<div class="aat-svc-equipment-bg" aria-hidden="true"></div>
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up is-light">
			<span class="aat-svc-tag is-light"><?php esc_html_e( 'Transportation', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-equipment-heading"><?php esc_html_e( 'Heavy Equipment We Transport', 'al-ahmad-trailer' ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ?? '' ); ?></p>
		</div>

		<?php if ( ! empty( $highlights ) ) : ?>
			<div class="aat-svc-equipment-highlights">
				<?php foreach ( $highlights as $i => $highlight ) : ?>
					<article
						class="aat-svc-equipment-highlight aat-fade-up aat-stagger"
						style="--delay: <?php echo esc_attr( $i * 0.07 ); ?>s;"
					>
						<span class="aat-svc-equipment-highlight-icon" aria-hidden="true">
							<?php echo aat_icon( $highlight['icon'] ?? 'truck', 22 ); // phpcs:ignore ?>
						</span>
						<div>
							<h3><?php echo esc_html( $highlight['title'] ); ?></h3>
							<p><?php echo esc_html( $highlight['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="aat-svc-equipment-grid-head aat-fade-up">
			<h3><?php esc_html_e( 'Complete Shifting & Transport Coverage', 'al-ahmad-trailer' ); ?></h3>
			<span class="aat-svc-equipment-count">
				<?php
				printf(
					/* translators: %d: number of equipment types */
					esc_html__( '%d+ Equipment Types', 'al-ahmad-trailer' ),
					count( $items )
				);
				?>
			</span>
		</div>

		<div class="aat-svc-equipment-grid">
			<?php foreach ( $items as $i => $item ) : ?>
				<div class="aat-svc-equipment-item aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( ( $i % 6 ) * 0.05 ); ?>s;">
					<span class="aat-svc-equipment-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( $item ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
