<?php
/**
 * Template Name: Get Quote Page
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

$vehicle_prefill = isset( $_GET['vehicle'] ) ? sanitize_text_field( wp_unslash( $_GET['vehicle'] ) ) : '';

get_template_part( 'template-parts/content/page', 'hero', array(
	'title' => __( 'Get a Quote', 'al-ahmad-trailer' ),
	'desc'  => __( 'Request a free quote for trailer, crane or pickup rental.', 'al-ahmad-trailer' ),
) );
?>

<section class="aat-section">
	<div class="aat-container">
		<div class="aat-quote-wrap aat-fade-up">
			<form class="aat-form aat-quote-form" id="aat-quote-form" novalidate>
				<input type="text" name="aat_website" class="aat-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
				<div class="aat-form-row">
					<div class="aat-form-group">
						<label for="customer_name"><?php esc_html_e( 'Customer Name', 'al-ahmad-trailer' ); ?> *</label>
						<input type="text" id="customer_name" name="customer_name" required aria-required="true">
					</div>
					<div class="aat-form-group">
						<label for="company"><?php esc_html_e( 'Company', 'al-ahmad-trailer' ); ?></label>
						<input type="text" id="company" name="company">
					</div>
				</div>
				<div class="aat-form-row">
					<div class="aat-form-group">
						<label for="email"><?php esc_html_e( 'Email', 'al-ahmad-trailer' ); ?> *</label>
						<input type="email" id="email" name="email" required aria-required="true">
					</div>
					<div class="aat-form-group">
						<label for="phone"><?php esc_html_e( 'Phone', 'al-ahmad-trailer' ); ?> *</label>
						<input type="tel" id="phone" name="phone" required aria-required="true">
					</div>
				</div>
				<div class="aat-form-row">
					<div class="aat-form-group">
						<label for="pickup_location"><?php esc_html_e( 'Pickup Location', 'al-ahmad-trailer' ); ?></label>
						<input type="text" id="pickup_location" name="pickup_location" placeholder="<?php esc_attr_e( 'e.g. Musaffah, Abu Dhabi', 'al-ahmad-trailer' ); ?>">
					</div>
					<div class="aat-form-group">
						<label for="dropoff_location"><?php esc_html_e( 'Dropoff Location', 'al-ahmad-trailer' ); ?></label>
						<input type="text" id="dropoff_location" name="dropoff_location" placeholder="<?php esc_attr_e( 'e.g. Dubai Industrial City', 'al-ahmad-trailer' ); ?>">
					</div>
				</div>
				<div class="aat-form-row">
					<div class="aat-form-group">
						<label for="material_details"><?php esc_html_e( 'Material Details', 'al-ahmad-trailer' ); ?></label>
						<input type="text" id="material_details" name="material_details">
					</div>
					<div class="aat-form-group">
						<label for="vehicle_required"><?php esc_html_e( 'Vehicle Required', 'al-ahmad-trailer' ); ?></label>
						<input type="text" id="vehicle_required" name="vehicle_required" value="<?php echo esc_attr( $vehicle_prefill ); ?>">
					</div>
				</div>
				<div class="aat-form-group">
					<label for="rental_duration"><?php esc_html_e( 'Rental Duration', 'al-ahmad-trailer' ); ?></label>
					<select id="rental_duration" name="rental_duration">
						<option value=""><?php esc_html_e( 'Select duration', 'al-ahmad-trailer' ); ?></option>
						<option value="daily"><?php esc_html_e( 'Daily', 'al-ahmad-trailer' ); ?></option>
						<option value="weekly"><?php esc_html_e( 'Weekly', 'al-ahmad-trailer' ); ?></option>
						<option value="monthly"><?php esc_html_e( 'Monthly', 'al-ahmad-trailer' ); ?></option>
						<option value="custom"><?php esc_html_e( 'Custom', 'al-ahmad-trailer' ); ?></option>
					</select>
				</div>
				<div class="aat-form-group">
					<label for="message"><?php esc_html_e( 'Message', 'al-ahmad-trailer' ); ?></label>
					<textarea id="message" name="message" rows="5"></textarea>
				</div>
				<button type="submit" class="aat-btn aat-btn-primary aat-btn-lg"><?php esc_html_e( 'Submit Quote Request', 'al-ahmad-trailer' ); ?></button>
				<div class="aat-form-message" role="alert" aria-live="polite"></div>
			</form>
		</div>
	</div>
</section>

<?php get_footer(); ?>
