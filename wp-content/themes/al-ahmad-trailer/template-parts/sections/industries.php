<?php
/**
 * Premium Industries We Serve section.
 *
 * @package Al_Ahmad_Trailer
 */

$industries = array(
	array(
		'icon'  => 'weight',
		'title' => __( 'Oil & Gas', 'al-ahmad-trailer' ),
		'desc'  => __( 'Heavy lift, equipment transport and project logistics for energy sector operations.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'truck',
		'title' => __( 'Construction', 'al-ahmad-trailer' ),
		'desc'  => __( 'Material, steel and machinery movement for residential and commercial projects.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'fleet',
		'title' => __( 'Marine', 'al-ahmad-trailer' ),
		'desc'  => __( 'Boat transportation and port-to-site marine cargo handling solutions.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'crane',
		'title' => __( 'Industrial', 'al-ahmad-trailer' ),
		'desc'  => __( 'Factory relocations, plant equipment and industrial zone logistics.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'certificate',
		'title' => __( 'Government', 'al-ahmad-trailer' ),
		'desc'  => __( 'Compliant transport for government infrastructure and public sector projects.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'users',
		'title' => __( 'Manufacturing', 'al-ahmad-trailer' ),
		'desc'  => __( 'Supply chain support for production facilities and warehouse operations.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'support',
		'title' => __( 'Power Plants', 'al-ahmad-trailer' ),
		'desc'  => __( 'Heavy component delivery for energy generation and utility projects.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'shield',
		'title' => __( 'Warehouses', 'al-ahmad-trailer' ),
		'desc'  => __( 'Container shifting and distribution center transport across UAE.', 'al-ahmad-trailer' ),
	),
);
?>
<section class="aat-industries-pro aat-section" id="industries" aria-labelledby="aat-industries-pro-heading">
	<div class="aat-industries-pro-bg" aria-hidden="true">
		<span class="aat-industries-pro-orb aat-industries-pro-orb-1"></span>
		<span class="aat-industries-pro-orb aat-industries-pro-orb-2"></span>
		<span class="aat-industries-pro-grid-lines"></span>
	</div>

	<div class="aat-container">
		<div class="aat-industries-pro-top aat-fade-up">
			<span class="aat-industries-pro-tag"><?php esc_html_e( 'Industries We Serve', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-industries-pro-heading">
				<span class="aat-industries-pro-title-light"><?php esc_html_e( 'Specialized Solutions', 'al-ahmad-trailer' ); ?></span>
				<span class="aat-industries-pro-title-accent"><?php esc_html_e( 'For Every Sector', 'al-ahmad-trailer' ); ?></span>
			</h2>
			<p class="aat-industries-pro-lead">
				<?php esc_html_e( 'Trusted by leading organizations across the UAE for mission-critical transport, lifting and rental requirements.', 'al-ahmad-trailer' ); ?>
			</p>
		</div>

		<div class="aat-industries-pro-grid">
			<?php foreach ( $industries as $i => $industry ) : ?>
				<article
					class="aat-industries-pro-card aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( ( $i % 4 ) * 0.07 ); ?>s;"
				>
					<span class="aat-industries-pro-num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div class="aat-industries-pro-icon">
						<?php echo aat_icon( $industry['icon'], 24 ); // phpcs:ignore ?>
					</div>
					<h3><?php echo esc_html( $industry['title'] ); ?></h3>
					<p><?php echo esc_html( $industry['desc'] ); ?></p>
					<span class="aat-industries-pro-shine" aria-hidden="true"></span>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
