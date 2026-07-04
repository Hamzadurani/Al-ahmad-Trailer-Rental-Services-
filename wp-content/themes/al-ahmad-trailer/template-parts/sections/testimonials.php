<?php
/**
 * Testimonials – Google Reviews style.
 *
 * @package Al_Ahmad_Trailer
 */

$testimonials = new WP_Query( array(
	'post_type'      => 'aat_testimonial',
	'posts_per_page' => 6,
) );

$reviews = array();
if ( $testimonials->have_posts() ) {
	while ( $testimonials->have_posts() ) {
		$testimonials->the_post();
		$name = aat_get_meta( get_the_ID(), 'client_name' ) ?: get_the_title();
		$reviews[] = array(
			'name'    => $name,
			'company' => aat_get_meta( get_the_ID(), 'company' ),
			'rating'  => (int) aat_get_meta( get_the_ID(), 'rating' ) ?: 5,
			'text'    => wp_strip_all_tags( get_the_content() ),
			'initial' => strtoupper( substr( $name, 0, 1 ) ),
			'date'    => human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'al-ahmad-trailer' ),
		);
	}
	wp_reset_postdata();
}

if ( empty( $reviews ) ) {
	$reviews = array(
		array( 'name' => 'Ahmed Al Mansoori', 'company' => 'ABC Construction LLC', 'rating' => 5, 'text' => 'Excellent trailer rental service for our Musaffah project. Professional team, on-time delivery and competitive rates. Highly recommended for construction companies.', 'initial' => 'A', 'date' => '2 weeks ago' ),
		array( 'name' => 'Rajesh Kumar', 'company' => 'Gulf Engineering', 'rating' => 5, 'text' => 'We rented a 100 ton crane for our industrial project. Operators were skilled, safety standards were excellent and response time was very fast.', 'initial' => 'R', 'date' => '1 month ago' ),
		array( 'name' => 'Mohammed Hassan', 'company' => 'Emirates Logistics', 'rating' => 5, 'text' => 'Best pickup rental service in Abu Dhabi. Affordable rates, 24/7 support and well-maintained fleet. Our go-to transport partner.', 'initial' => 'M', 'date' => '3 weeks ago' ),
		array( 'name' => 'Sarah Al Ketbi', 'company' => 'Industrial Projects UAE', 'rating' => 5, 'text' => 'Reliable lowbed trailer for heavy equipment transport. Al Ahmad handled everything professionally from loading to delivery.', 'initial' => 'S', 'date' => '1 week ago' ),
		array( 'name' => 'James Wilson', 'company' => 'Marine Services Co.', 'rating' => 5, 'text' => 'Outstanding boat transportation service. Experienced drivers and proper securing of cargo. Will use again for future projects.', 'initial' => 'J', 'date' => '2 months ago' ),
		array( 'name' => 'Khalid Al Shamsi', 'company' => 'PowerGen LLC', 'rating' => 5, 'text' => 'Fast response for urgent crane rental at our power plant site. Professional coordination and transparent pricing throughout.', 'initial' => 'K', 'date' => '3 weeks ago' ),
	);
}
?>
<section class="aat-testimonials aat-section aat-section-gray" id="testimonials">
	<div class="aat-container">
		<div class="aat-section-header aat-fade-up">
			<span class="aat-section-tag"><?php esc_html_e( 'Client Reviews', 'al-ahmad-trailer' ); ?></span>
			<h2><?php esc_html_e( 'What Our Clients Say', 'al-ahmad-trailer' ); ?></h2>
			<div class="aat-google-rating aat-fade-up">
				<div class="aat-google-logo">
					<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
					<strong>Google Reviews</strong>
				</div>
				<div class="aat-google-stars">
					<?php for ( $s = 0; $s < 5; $s++ ) : echo aat_icon( 'star', 18 ); endfor; // phpcs:ignore ?>
					<span>5.0</span>
				</div>
			</div>
		</div>

		<div class="aat-google-reviews-grid">
			<?php foreach ( $reviews as $i => $review ) : ?>
				<div class="aat-google-review-card aat-fade-up aat-stagger" style="--delay:<?php echo esc_attr( ( $i % 3 ) * 0.1 ); ?>s">
					<div class="aat-google-review-header">
						<div class="aat-google-avatar"><?php echo esc_html( $review['initial'] ); ?></div>
						<div>
							<strong><?php echo esc_html( $review['name'] ); ?></strong>
							<span class="aat-google-date"><?php echo esc_html( $review['date'] ); ?></span>
						</div>
						<svg class="aat-google-icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
					</div>
					<div class="aat-google-review-stars">
						<?php for ( $r = 0; $r < $review['rating']; $r++ ) : echo aat_icon( 'star', 14 ); endfor; // phpcs:ignore ?>
					</div>
					<p><?php echo esc_html( $review['text'] ); ?></p>
					<?php if ( ! empty( $review['company'] ) ) : ?>
						<span class="aat-google-company"><?php echo esc_html( $review['company'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
