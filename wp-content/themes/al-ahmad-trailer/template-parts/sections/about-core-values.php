<?php
/**
 * Core Values – About page.
 *
 * @package Al_Ahmad_Trailer
 */

$values = array(
	array(
		'icon'  => 'shield',
		'title' => __( 'Safety First', 'al-ahmad-trailer' ),
		'desc'  => __( 'Every mobilization follows strict loading, securing and route safety protocols to protect people, cargo and equipment.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'certificate',
		'title' => __( 'Integrity', 'al-ahmad-trailer' ),
		'desc'  => __( 'Honest pricing, clear communication and full compliance with UAE regulations in every client interaction.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'clock',
		'title' => __( 'Reliability', 'al-ahmad-trailer' ),
		'desc'  => __( 'We deliver on our commitments — on-time dispatch, dependable fleet and consistent service you can count on.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'users',
		'title' => __( 'Customer Focus', 'al-ahmad-trailer' ),
		'desc'  => __( 'Your project timelines drive our operations. We listen, respond fast and tailor solutions to your exact requirements.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'mission',
		'title' => __( 'Excellence', 'al-ahmad-trailer' ),
		'desc'  => __( 'From fleet maintenance to operator training, we pursue the highest standards in everything we do.', 'al-ahmad-trailer' ),
	),
	array(
		'icon'  => 'support',
		'title' => __( 'Accountability', 'al-ahmad-trailer' ),
		'desc'  => __( 'We take ownership of every job — transparent reporting, responsible operations and dependable follow-through.', 'al-ahmad-trailer' ),
	),
);
?>
<section class="aat-values-edit aat-section" id="core-values" aria-labelledby="aat-values-edit-heading">
	<div class="aat-container">
		<div class="aat-values-edit-layout">
			<div class="aat-values-edit-side aat-fade-up">
				<span class="aat-values-edit-tag"><?php esc_html_e( 'Core Values', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-values-edit-heading"><?php esc_html_e( 'The Principles That Guide Everything We Do', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'These values shape how we serve clients, manage our fleet and operate across Abu Dhabi every single day.', 'al-ahmad-trailer' ); ?></p>
				<div class="aat-values-edit-accent" aria-hidden="true">
					<span></span><span></span><span></span>
				</div>
			</div>

			<div class="aat-values-edit-list">
				<?php foreach ( $values as $i => $value ) : ?>
					<article
						class="aat-values-edit-item aat-fade-up aat-stagger"
						style="--delay: <?php echo esc_attr( ( $i % 3 ) * 0.07 ); ?>s;"
					>
						<span class="aat-values-edit-index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div class="aat-values-edit-icon"><?php echo aat_icon( $value['icon'], 22 ); // phpcs:ignore ?></div>
						<div class="aat-values-edit-body">
							<h3><?php echo esc_html( $value['title'] ); ?></h3>
							<p><?php echo esc_html( $value['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
