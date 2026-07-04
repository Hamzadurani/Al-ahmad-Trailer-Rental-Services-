<?php
/**
 * How it works timeline – services page.
 *
 * @package Al_Ahmad_Trailer
 */

$steps = aat_get_services_process_steps();
?>
<section class="aat-svc-process aat-section" id="how-it-works" aria-labelledby="aat-svc-process-heading">
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up">
			<span class="aat-svc-tag"><?php esc_html_e( 'How It Works', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-process-heading"><?php esc_html_e( 'Simple Booking Process', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'From first contact to safe project completion — our team makes rental and transport straightforward.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<ol class="aat-svc-process-timeline">
			<?php foreach ( $steps as $i => $step ) : ?>
				<li class="aat-svc-process-step aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s;">
					<span class="aat-svc-process-num"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
					<span class="aat-svc-process-label"><?php echo esc_html( $step ); ?></span>
					<?php if ( $i < count( $steps ) - 1 ) : ?>
						<span class="aat-svc-process-arrow" aria-hidden="true">↓</span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
