<?php
/**
 * FAQ section – services page.
 *
 * @package Al_Ahmad_Trailer
 */

$faqs = aat_get_services_faqs();
?>
<section class="aat-svc-faq aat-section" id="faq" aria-labelledby="aat-svc-faq-heading">
	<div class="aat-container">
		<div class="aat-svc-faq-grid">
			<div class="aat-svc-faq-intro aat-fade-up">
				<span class="aat-svc-tag"><?php esc_html_e( 'FAQ', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-svc-faq-heading"><?php esc_html_e( 'Frequently Asked Questions', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'Quick answers about trailer, crane, pickup and recovery rental across Abu Dhabi and the UAE.', 'al-ahmad-trailer' ); ?></p>
			</div>

			<div class="aat-svc-faq-list aat-fade-up" role="list">
				<?php foreach ( $faqs as $i => $faq ) : ?>
					<div
						class="aat-svc-faq-item aat-stagger<?php echo 0 === $i ? ' active' : ''; ?>"
						style="--delay: <?php echo esc_attr( $i * 0.05 ); ?>s;"
						role="listitem"
					>
						<button
							class="aat-svc-faq-question aat-faq-question"
							aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							aria-controls="svc-faq-answer-<?php echo esc_attr( $i ); ?>"
						>
							<span class="aat-svc-faq-q-text"><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="aat-svc-faq-toggle" aria-hidden="true">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
							</span>
						</button>
						<div class="aat-svc-faq-answer aat-faq-answer" id="svc-faq-answer-<?php echo esc_attr( $i ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
