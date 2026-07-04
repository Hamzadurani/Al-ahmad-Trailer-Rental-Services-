<?php
/**
 * Mission & Vision – warm timeline panels.
 *
 * @package Al_Ahmad_Trailer
 */

$items = array(
	array(
		'num'    => '01',
		'icon'   => 'mission',
		'label'  => __( 'Our Mission', 'al-ahmad-trailer' ),
		'title'  => __( 'Safe, Reliable Rental — Every Project, Every Time', 'al-ahmad-trailer' ),
		'desc'   => __( 'We deliver dependable trailer, crane and pickup rental across Abu Dhabi with transparent pricing, certified operators and rapid mobilization.', 'al-ahmad-trailer' ),
		'points' => array(
			__( 'Safety-first on every mobilization', 'al-ahmad-trailer' ),
			__( 'Affordable daily, weekly & monthly rates', 'al-ahmad-trailer' ),
			__( 'Fast response across all Abu Dhabi', 'al-ahmad-trailer' ),
		),
		'mod'    => 'mission',
	),
	array(
		'num'    => '02',
		'icon'   => 'vision',
		'label'  => __( 'Our Vision', 'al-ahmad-trailer' ),
		'title'  => __( 'Abu Dhabi\'s Most Trusted Transport Partner', 'al-ahmad-trailer' ),
		'desc'   => __( 'We aim to set the benchmark for heavy equipment rental — recognized for fleet quality, technical excellence and uncompromising service.', 'al-ahmad-trailer' ),
		'points' => array(
			__( 'Industry-leading fleet maintenance', 'al-ahmad-trailer' ),
			__( 'Long-term client partnerships', 'al-ahmad-trailer' ),
			__( 'Continuous investment in people & assets', 'al-ahmad-trailer' ),
		),
		'mod'    => 'vision',
	),
);
?>
<section class="aat-mv-edit aat-section" id="mission-vision" aria-labelledby="aat-mv-edit-heading">
	<div class="aat-container">
		<div class="aat-mv-edit-head aat-fade-up">
			<h2 id="aat-mv-edit-heading"><?php esc_html_e( 'Mission & Vision', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Our purpose and ambition guide every dispatch, every lift and every kilometre across Abu Dhabi.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-mv-edit-track">
			<?php foreach ( $items as $i => $item ) : ?>
				<article class="aat-mv-edit-panel aat-mv-edit-panel--<?php echo esc_attr( $item['mod'] ); ?> aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( $i * 0.12 ); ?>s;">
					<div class="aat-mv-edit-marker">
						<span class="aat-mv-edit-num"><?php echo esc_html( $item['num'] ); ?></span>
						<span class="aat-mv-edit-line" aria-hidden="true"></span>
					</div>
					<div class="aat-mv-edit-panel-inner">
						<div class="aat-mv-edit-panel-top">
							<span class="aat-mv-edit-icon"><?php echo aat_icon( $item['icon'], 22 ); // phpcs:ignore ?></span>
							<span class="aat-mv-edit-label"><?php echo esc_html( $item['label'] ); ?></span>
						</div>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['desc'] ); ?></p>
						<ul class="aat-mv-edit-points">
							<?php foreach ( $item['points'] as $point ) : ?>
								<li><?php echo esc_html( $point ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
