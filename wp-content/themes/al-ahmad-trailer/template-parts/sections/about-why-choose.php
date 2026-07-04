<?php
/**
 * Why Choose – bento list layout.
 *
 * @package Al_Ahmad_Trailer
 */

$reasons = array(
	array( 'icon' => 'users', 'title' => __( 'Experienced Drivers', 'al-ahmad-trailer' ), 'desc' => __( 'Licensed professionals for Abu Dhabi industrial routes and construction sites.', 'al-ahmad-trailer' ), 'wide' => true ),
	array( 'icon' => 'money', 'title' => __( 'Competitive Rates', 'al-ahmad-trailer' ), 'desc' => __( 'Transparent packages with no hidden charges.', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'support', 'title' => __( '24/7 Support', 'al-ahmad-trailer' ), 'desc' => __( 'Urgent mobilization anywhere in Abu Dhabi.', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'fleet', 'title' => __( 'Modern Fleet', 'al-ahmad-trailer' ), 'desc' => __( 'Trailers, cranes and pickups meeting UAE standards.', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'certificate', 'title' => __( 'Licensed Company', 'al-ahmad-trailer' ), 'desc' => __( 'Fully registered for commercial heavy transport.', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'shield', 'title' => __( 'Full Insurance', 'al-ahmad-trailer' ), 'desc' => __( 'Coverage on fleet, operators and cargo.', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'check', 'title' => __( 'Safety First', 'al-ahmad-trailer' ), 'desc' => __( 'Structured loading and route planning every job.', 'al-ahmad-trailer' ), 'wide' => true ),
);
?>
<section class="aat-why-edit aat-section" id="why-choose" aria-labelledby="aat-why-edit-heading">
	<div class="aat-container">
		<div class="aat-why-edit-head aat-fade-up">
			<span class="aat-why-edit-line-left" aria-hidden="true"></span>
			<div class="aat-why-edit-head-text">
				<span class="aat-why-edit-eyebrow"><?php esc_html_e( 'Our Advantages', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-why-edit-heading"><?php esc_html_e( 'Why Choose Al Ahmad Trailer Rental Services', 'al-ahmad-trailer' ); ?></h2>
			</div>
			<span class="aat-why-edit-line-right" aria-hidden="true"></span>
		</div>
		<p class="aat-why-edit-sub aat-fade-up"><?php esc_html_e( 'Clients across Abu Dhabi trust us for dependable fleet, skilled operators and responsive service.', 'al-ahmad-trailer' ); ?></p>

		<div class="aat-why-edit-bento">
			<?php foreach ( $reasons as $i => $reason ) : ?>
				<article
					class="aat-why-edit-item<?php echo ! empty( $reason['wide'] ) ? ' aat-why-edit-item--wide' : ''; ?> aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( ( $i % 4 ) * 0.06 ); ?>s;"
				>
					<div class="aat-why-edit-item-icon"><?php echo aat_icon( $reason['icon'], 22 ); // phpcs:ignore ?></div>
					<div class="aat-why-edit-item-body">
						<h3><?php echo esc_html( $reason['title'] ); ?></h3>
						<p><?php echo esc_html( $reason['desc'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
