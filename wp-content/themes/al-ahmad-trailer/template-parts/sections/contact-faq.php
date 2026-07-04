<?php
/**
 * Contact page FAQ.
 *
 * @package Al_Ahmad_Trailer
 */

$faqs = aat_get_contact_faqs();
?>
<section class="aat-contact-faq aat-section" id="faq" aria-labelledby="aat-contact-faq-heading">
	<div class="aat-contact-faq-bg" aria-hidden="true"></div>
	<div class="aat-container">
		<div class="aat-contact-faq-grid">
			<div class="aat-contact-faq-intro aat-fade-up">
				<span class="aat-contact-tag"><?php esc_html_e( 'FAQ', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-contact-faq-heading"><?php esc_html_e( 'Common Questions Before You Contact Us', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'Quick answers to help you reach us with the right information for a faster quote and dispatch.', 'al-ahmad-trailer' ); ?></p>

				<div class="aat-contact-faq-help">
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', aat_get_phone() ) ); ?>" class="aat-btn aat-btn-primary">
						<?php echo aat_icon( 'phone', 16 ); // phpcs:ignore ?>
						<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
					</a>
					<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-outline">
						<?php esc_html_e( 'Get Free Quote', 'al-ahmad-trailer' ); ?>
					</a>
				</div>
			</div>

			<div class="aat-contact-faq-list aat-fade-up" role="list">
				<?php foreach ( $faqs as $i => $faq ) : ?>
					<div
						class="aat-contact-faq-item aat-stagger<?php echo 0 === $i ? ' active' : ''; ?>"
						style="--delay: <?php echo esc_attr( $i * 0.05 ); ?>s;"
						role="listitem"
					>
						<button
							class="aat-contact-faq-question aat-faq-question"
							aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							aria-controls="contact-faq-answer-<?php echo esc_attr( $i ); ?>"
						>
							<span class="aat-contact-faq-num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="aat-contact-faq-q-text"><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="aat-contact-faq-toggle" aria-hidden="true">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
							</span>
						</button>
						<div class="aat-contact-faq-answer aat-faq-answer" id="contact-faq-answer-<?php echo esc_attr( $i ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
