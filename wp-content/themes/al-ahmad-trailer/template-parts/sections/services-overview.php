<?php
/**
 * Services overview – premium editorial section.
 *
 * @package Al_Ahmad_Trailer
 */

$highlights = array(
	array(
		'icon'  => 'truck',
		'title' => __( 'Trailer Rental', 'al-ahmad-trailer' ),
		'desc'  => __( 'Flatbed & lowbed solutions', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'crane',
		'title' => __( 'Crane Rental', 'al-ahmad-trailer' ),
		'desc'  => __( '25 to 250 ton capacity', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'support',
		'title' => __( 'Pickup & Recovery', 'al-ahmad-trailer' ),
		'desc'  => __( '3 to 12 ton fleet', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'weight',
		'title' => __( 'Heavy Transport', 'al-ahmad-trailer' ),
		'desc'  => __( 'Equipment & machinery', 'al-ahmad-trailer' ),
	),
);

?>
<section class="aat-svc-overview aat-section" id="services-overview" aria-labelledby="aat-svc-overview-heading">
	<div class="aat-svc-overview-bg" aria-hidden="true">
		<span class="aat-svc-overview-orb"></span>
	</div>

	<div class="aat-container">
		<div class="aat-svc-overview-wrap aat-fade-up">
			<aside class="aat-svc-overview-aside">
				<span class="aat-svc-tag is-light"><?php esc_html_e( 'Services Overview', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-svc-overview-heading">
					<span class="aat-svc-overview-title-main"><?php esc_html_e( 'Complete Transport', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-svc-overview-title-accent"><?php esc_html_e( '& Lifting Solutions', 'al-ahmad-trailer' ); ?></span>
				</h2>

				<ul class="aat-svc-overview-metrics">
					<li>
						<strong><?php esc_html_e( '11+', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Services', 'al-ahmad-trailer' ); ?></span>
					</li>
					<li>
						<strong><?php esc_html_e( '100+', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Fleet Units', 'al-ahmad-trailer' ); ?></span>
					</li>
					<li>
						<strong><?php esc_html_e( '24/7', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Support', 'al-ahmad-trailer' ); ?></span>
					</li>
				</ul>
			</aside>

			<div class="aat-svc-overview-main">
				<p class="aat-svc-overview-lead">
					<?php esc_html_e( 'We offer comprehensive transport and lifting solutions for construction companies, logistics providers, industrial facilities, oil & gas projects, and infrastructure developments across the UAE. Our well-maintained fleet ensures safe, reliable, and cost-effective transportation for projects of every size.', 'al-ahmad-trailer' ); ?>
				</p>

				<div class="aat-svc-overview-highlights">
					<?php foreach ( $highlights as $i => $item ) : ?>
						<div class="aat-svc-overview-highlight aat-stagger" style="--delay: <?php echo esc_attr( $i * 0.06 ); ?>s;">
							<span class="aat-svc-overview-highlight-icon" aria-hidden="true">
								<?php echo aat_icon( $item['icon'], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<div class="aat-svc-overview-highlight-text">
								<strong><?php echo esc_html( $item['title'] ); ?></strong>
								<span><?php echo esc_html( $item['desc'] ); ?></span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
