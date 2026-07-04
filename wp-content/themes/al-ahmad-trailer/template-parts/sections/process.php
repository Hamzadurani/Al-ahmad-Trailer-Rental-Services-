<?php
/**
 * Process section.
 *
 * @package Al_Ahmad_Trailer
 */

$steps = array(
	array( 'num' => '01', 'title' => __( 'Request Quote', 'al-ahmad-trailer' ), 'desc' => __( 'Share project details, locations and equipment requirements.', 'al-ahmad-trailer' ) ),
	array( 'num' => '02', 'title' => __( 'Fleet Assignment', 'al-ahmad-trailer' ), 'desc' => __( 'We allocate the right vehicle, operator and route plan.', 'al-ahmad-trailer' ) ),
	array( 'num' => '03', 'title' => __( 'Safe Delivery', 'al-ahmad-trailer' ), 'desc' => __( 'Professional loading, transit and on-site placement.', 'al-ahmad-trailer' ) ),
	array( 'num' => '04', 'title' => __( 'Project Support', 'al-ahmad-trailer' ), 'desc' => __( 'Ongoing coordination with 24/7 operational assistance.', 'al-ahmad-trailer' ) ),
);
?>
<section class="aat-process aat-section">
	<div class="aat-container">
		<div class="aat-section-header aat-fade-up">
			<span class="aat-section-tag"><?php esc_html_e( 'How It Works', 'al-ahmad-trailer' ); ?></span>
			<h2><?php esc_html_e( 'Streamlined Rental Process', 'al-ahmad-trailer' ); ?></h2>
		</div>
		<div class="aat-process-grid">
			<?php foreach ( $steps as $step ) : ?>
				<div class="aat-process-step aat-fade-up">
					<span class="aat-process-num"><?php echo esc_html( $step['num'] ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
