<?php
/**
 * Statistics section.
 *
 * @package Al_Ahmad_Trailer
 */

$stats = array(
	array( 'num' => aat_get_option( 'stat_jobs', '5000' ), 'label' => __( 'Completed Jobs', 'al-ahmad-trailer' ), 'suffix' => '+', 'static' => false ),
	array( 'num' => aat_get_option( 'stat_clients', '1000' ), 'label' => __( 'Corporate Clients', 'al-ahmad-trailer' ), 'suffix' => '+', 'static' => false ),
	array( 'num' => aat_get_option( 'stat_support', '24/7' ), 'label' => __( 'Operations Support', 'al-ahmad-trailer' ), 'suffix' => '', 'static' => true ),
	array( 'num' => aat_get_option( 'stat_fleet', '100' ), 'label' => __( 'Fleet Units', 'al-ahmad-trailer' ), 'suffix' => '+', 'static' => false ),
);
?>
<section class="aat-stats aat-section" aria-label="<?php esc_attr_e( 'Company statistics', 'al-ahmad-trailer' ); ?>">
	<div class="aat-container">
		<div class="aat-stats-grid">
			<?php foreach ( $stats as $stat ) : ?>
				<div class="aat-stat-card aat-fade-up">
					<div class="aat-stat-number" <?php echo empty( $stat['static'] ) ? 'data-counter="' . esc_attr( $stat['num'] ) . '"' : ''; ?>>
						<?php if ( ! empty( $stat['static'] ) ) : ?>
							<?php echo esc_html( $stat['num'] ); ?>
						<?php else : ?>
							0<?php echo esc_html( $stat['suffix'] ); ?>
						<?php endif; ?>
					</div>
					<div class="aat-stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
