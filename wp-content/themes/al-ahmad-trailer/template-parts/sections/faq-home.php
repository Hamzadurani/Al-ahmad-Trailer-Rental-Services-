<?php
/**
 * Premium FAQ section for home page.
 *
 * @package Al_Ahmad_Trailer
 */

$faqs = aat_get_home_faqs();
?>
<section class="aat-faq-pro aat-section" id="faq" aria-labelledby="aat-faq-pro-heading">
	<div class="aat-faq-pro-bg" aria-hidden="true">
		<span class="aat-faq-pro-orb"></span>
		<span class="aat-faq-pro-lines"></span>
	</div>

	<div class="aat-container">
		<div class="aat-faq-pro-grid">
			<div class="aat-faq-pro-intro aat-fade-up">
				<span class="aat-faq-pro-tag"><?php esc_html_e( 'FAQ', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-faq-pro-heading">
					<span class="aat-faq-pro-title-light"><?php esc_html_e( 'Questions', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-faq-pro-title-accent"><?php esc_html_e( 'Answered Clearly', 'al-ahmad-trailer' ); ?></span>
				</h2>
				<p class="aat-faq-pro-lead">
					<?php esc_html_e( 'Quick answers about trailer, crane and pickup rental in Abu Dhabi. Need more detail? Our team is ready to help.', 'al-ahmad-trailer' ); ?>
				</p>

				<div class="aat-faq-pro-help">
					<div class="aat-faq-pro-help-item">
						<span class="aat-faq-pro-help-icon"><?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?></span>
						<div>
							<strong><?php esc_html_e( 'Call Us', 'al-ahmad-trailer' ); ?></strong>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', aat_get_phone() ) ); ?>"><?php echo esc_html( aat_get_phone() ); ?></a>
						</div>
					</div>
					<div class="aat-faq-pro-help-item">
						<span class="aat-faq-pro-help-icon"><?php echo aat_icon( 'whatsapp', 18 ); // phpcs:ignore ?></span>
						<div>
							<strong><?php esc_html_e( 'WhatsApp', 'al-ahmad-trailer' ); ?></strong>
							<a href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', aat_get_whatsapp() ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Message Us', 'al-ahmad-trailer' ); ?></a>
						</div>
					</div>
				</div>

				<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary">
					<?php esc_html_e( 'Get a Quote', 'al-ahmad-trailer' ); ?>
					<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
				</a>
			</div>

			<div class="aat-faq-pro-list aat-fade-up" role="list">
				<?php foreach ( $faqs as $i => $faq ) : ?>
					<div
						class="aat-faq-pro-item aat-stagger<?php echo 0 === $i ? ' active' : ''; ?>"
						style="--delay: <?php echo esc_attr( $i * 0.06 ); ?>s;"
						role="listitem"
					>
						<button
							class="aat-faq-pro-question aat-faq-question"
							aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							aria-controls="faq-answer-<?php echo esc_attr( $i ); ?>"
						>
							<span class="aat-faq-pro-num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="aat-faq-pro-q-text"><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="aat-faq-pro-toggle" aria-hidden="true">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
							</span>
						</button>
						<div class="aat-faq-pro-answer aat-faq-answer" id="faq-answer-<?php echo esc_attr( $i ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
