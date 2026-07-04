<?php
/**
 * Industries we serve – services page.
 *
 * @package Al_Ahmad_Trailer
 */

$industries = aat_get_services_industries();
?>
<section class="aat-svc-industries aat-section" id="industries" aria-labelledby="aat-svc-industries-heading">
	<div class="aat-container">
		<div class="aat-svc-section-head aat-fade-up">
			<span class="aat-svc-tag"><?php esc_html_e( 'Industries We Serve', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-svc-industries-heading"><?php esc_html_e( 'Trusted Across Every Sector', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'From construction and oil & gas to logistics and government projects — we deliver reliable rental and transport support.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-svc-industries-grid">
			<?php foreach ( $industries as $i => $industry ) : ?>
				<article class="aat-svc-industry-card aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( ( $i % 3 ) * 0.07 ); ?>s;">
					<span class="aat-svc-industry-emoji" aria-hidden="true"><?php echo esc_html( $industry['emoji'] ); ?></span>
					<h3><?php echo esc_html( $industry['title'] ); ?></h3>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
