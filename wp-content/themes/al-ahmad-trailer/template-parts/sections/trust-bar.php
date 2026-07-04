<?php
/**
 * Trust bar below hero.
 *
 * @package Al_Ahmad_Trailer
 */
?>
<section class="aat-trust-bar" aria-label="<?php esc_attr_e( 'Company credentials', 'al-ahmad-trailer' ); ?>">
	<div class="aat-container">
		<div class="aat-trust-grid">
			<div class="aat-trust-item">
				<?php echo aat_icon_box( 'certificate' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( 'Licensed Company', 'al-ahmad-trailer' ); ?></strong>
					<span><?php esc_html_e( 'UAE registered & compliant', 'al-ahmad-trailer' ); ?></span>
				</div>
			</div>
			<div class="aat-trust-item">
				<?php echo aat_icon_box( 'shield' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( 'Fully Insured', 'al-ahmad-trailer' ); ?></strong>
					<span><?php esc_html_e( 'Complete fleet coverage', 'al-ahmad-trailer' ); ?></span>
				</div>
			</div>
			<div class="aat-trust-item">
				<?php echo aat_icon_box( 'support' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( '24/7 Operations', 'al-ahmad-trailer' ); ?></strong>
					<span><?php esc_html_e( 'Emergency dispatch ready', 'al-ahmad-trailer' ); ?></span>
				</div>
			</div>
			<div class="aat-trust-item">
				<?php echo aat_icon_box( 'fleet' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( '100+ Fleet Units', 'al-ahmad-trailer' ); ?></strong>
					<span><?php esc_html_e( 'Trailers, cranes & pickups', 'al-ahmad-trailer' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>
