<?php
/**
 * Contact form panel.
 *
 * @package Al_Ahmad_Trailer
 */
?>
<section class="aat-contact-main aat-section" id="contact-form" aria-labelledby="aat-contact-main-heading">
	<div class="aat-container">
		<div class="aat-contact-main-grid">
			<div class="aat-contact-form-panel aat-fade-up">
				<div class="aat-contact-form-head">
					<span class="aat-contact-tag"><?php esc_html_e( 'Send a Message', 'al-ahmad-trailer' ); ?></span>
					<h2 id="aat-contact-main-heading"><?php esc_html_e( 'Tell Us About Your Project', 'al-ahmad-trailer' ); ?></h2>
					<p><?php esc_html_e( 'Fill in the form below and our team will get back to you with the best rental or transport solution for your requirements.', 'al-ahmad-trailer' ); ?></p>
				</div>

				<form class="aat-form aat-contact-form aat-contact-form-pro" id="aat-contact-form" novalidate>
					<input type="text" name="aat_website" class="aat-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
					<div class="aat-form-row">
						<div class="aat-form-group">
							<label for="contact_name"><?php esc_html_e( 'Full Name', 'al-ahmad-trailer' ); ?> *</label>
							<input type="text" id="contact_name" name="name" required aria-required="true" placeholder="<?php esc_attr_e( 'Your name', 'al-ahmad-trailer' ); ?>">
						</div>
						<div class="aat-form-group">
							<label for="contact_email"><?php esc_html_e( 'Email Address', 'al-ahmad-trailer' ); ?> *</label>
							<input type="email" id="contact_email" name="email" required aria-required="true" placeholder="<?php esc_attr_e( 'you@company.com', 'al-ahmad-trailer' ); ?>">
						</div>
					</div>
					<div class="aat-form-row">
						<div class="aat-form-group">
							<label for="contact_phone"><?php esc_html_e( 'Phone Number', 'al-ahmad-trailer' ); ?></label>
							<input type="tel" id="contact_phone" name="phone" placeholder="<?php esc_attr_e( '+971 50 000 0000', 'al-ahmad-trailer' ); ?>">
						</div>
						<div class="aat-form-group">
							<label for="contact_subject"><?php esc_html_e( 'Subject', 'al-ahmad-trailer' ); ?></label>
							<input type="text" id="contact_subject" name="subject" placeholder="<?php esc_attr_e( 'e.g. Crane Rental Inquiry', 'al-ahmad-trailer' ); ?>">
						</div>
					</div>
					<div class="aat-form-group">
						<label for="contact_message"><?php esc_html_e( 'Your Message', 'al-ahmad-trailer' ); ?> *</label>
						<textarea id="contact_message" name="message" rows="6" required aria-required="true" placeholder="<?php esc_attr_e( 'Share location, equipment type, weight/dimensions and rental duration...', 'al-ahmad-trailer' ); ?>"></textarea>
					</div>
					<button type="submit" class="aat-btn aat-btn-primary aat-btn-lg">
						<?php esc_html_e( 'Send Message', 'al-ahmad-trailer' ); ?>
						<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
					</button>
					<div class="aat-form-message" role="alert" aria-live="polite"></div>
				</form>
			</div>
		</div>
	</div>
</section>
