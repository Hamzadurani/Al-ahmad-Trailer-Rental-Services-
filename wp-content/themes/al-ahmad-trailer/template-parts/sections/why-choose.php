<?php
/**
 * Premium Why Choose Us section.
 *
 * @package Al_Ahmad_Trailer
 */

$reasons = array(
	array(
		'icon'  => 'support',
		'title' => __( '24/7 Availability', 'al-ahmad-trailer' ),
		'desc'  => __( 'Round-the-clock dispatch for urgent trailer, crane and pickup requirements across the UAE.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'money',
		'title' => __( 'Affordable Prices', 'al-ahmad-trailer' ),
		'desc'  => __( 'Competitive daily, weekly and monthly rates with transparent pricing and no hidden charges.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'users',
		'title' => __( 'Experienced Drivers', 'al-ahmad-trailer' ),
		'desc'  => __( 'Licensed professionals trained for UAE industrial routes, construction sites and heavy cargo.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'shield',
		'title' => __( 'Fully Insured Fleet', 'al-ahmad-trailer' ),
		'desc'  => __( 'Complete insurance coverage on all vehicles, operators and transportation operations.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'clock',
		'title' => __( 'Fast Response', 'al-ahmad-trailer' ),
		'desc'  => __( 'Quick mobilization across Abu Dhabi, Musaffah, ICAD and all emirates when you need it most.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'location',
		'title' => __( 'UAE Wide Coverage', 'al-ahmad-trailer' ),
		'desc'  => __( 'Serving every emirate with reliable cross-border transport and project-site delivery.', 'al-ahmad-trailer' ),
	),
);

$highlights = array(
	array(
		'value' => '24/7',
		'label' => __( 'Live Support', 'al-ahmad-trailer' ),
	),
	array(
		'value' => '100+',
		'label' => __( 'Fleet Assets', 'al-ahmad-trailer' ),
	),
	array(
		'value' => 'UAE',
		'label' => __( 'Wide Coverage', 'al-ahmad-trailer' ),
	),
);
?>
<section class="aat-why-pro aat-section" id="why-choose-us" aria-labelledby="aat-why-pro-heading">
	<div class="aat-why-pro-bg" aria-hidden="true">
		<span class="aat-why-pro-orb"></span>
		<span class="aat-why-pro-lines"></span>
	</div>

	<div class="aat-container">
		<div class="aat-why-pro-top aat-fade-up">
			<div class="aat-why-pro-intro">
				<span class="aat-why-pro-tag"><?php esc_html_e( 'Why Choose Us', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-why-pro-heading">
					<span class="aat-why-pro-title-dark"><?php esc_html_e( 'Your Trusted Partner', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-why-pro-title-accent"><?php esc_html_e( 'For Heavy Transport & Lifting', 'al-ahmad-trailer' ); ?></span>
				</h2>
				<p class="aat-why-pro-lead">
					<?php esc_html_e( 'We combine modern fleet assets, skilled operators and responsive service to keep your projects moving without delays.', 'al-ahmad-trailer' ); ?>
				</p>
			</div>

			<div class="aat-why-pro-highlights">
				<?php foreach ( $highlights as $item ) : ?>
					<div class="aat-why-pro-highlight aat-fade-up aat-stagger">
						<strong><?php echo esc_html( $item['value'] ); ?></strong>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="aat-why-pro-grid">
			<?php foreach ( $reasons as $i => $reason ) : ?>
				<article
					class="aat-why-pro-card aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s;"
				>
					<span class="aat-why-pro-num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div class="aat-why-pro-icon">
						<?php echo aat_icon( $reason['icon'], 26 ); // phpcs:ignore ?>
					</div>
					<h3><?php echo esc_html( $reason['title'] ); ?></h3>
					<p><?php echo esc_html( $reason['desc'] ); ?></p>
					<span class="aat-why-pro-shine" aria-hidden="true"></span>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
