<?php
/**
 * Services page hero.
 *
 * @package Al_Ahmad_Trailer
 */

$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$hero_image = aat_get_services_hero_image();
?>
<section class="aat-svc-hero" aria-labelledby="aat-svc-hero-heading">
	<div class="aat-svc-hero-bg" aria-hidden="true">
		<img
			class="aat-svc-hero-bg-img"
			src="<?php echo esc_url( $hero_image ); ?>"
			alt=""
			loading="eager"
			fetchpriority="high"
			decoding="async"
		>
		<span class="aat-svc-hero-bg-blur"></span>
		<span class="aat-svc-hero-overlay"></span>
		<span class="aat-svc-hero-mesh"></span>
	</div>

	<div class="aat-container">
		<?php aat_breadcrumbs(); ?>

		<div class="aat-svc-hero-grid">
			<div class="aat-svc-hero-content aat-fade-up">
				<span class="aat-svc-hero-tag"><?php esc_html_e( 'Our Services', 'al-ahmad-trailer' ); ?></span>
				<h1 id="aat-svc-hero-heading">
					<?php esc_html_e( 'Reliable Trailer, Crane & Transport Rental Services in Abu Dhabi & Across UAE', 'al-ahmad-trailer' ); ?>
				</h1>
				<p class="aat-svc-hero-lead">
					<?php esc_html_e( 'Al Ahmad Trailer Rental Services provides professional trailer rental, crane rental, pickup rental, forklift rental, recovery vehicle rental, and heavy equipment transportation services with a modern fleet, experienced operators, and competitive pricing.', 'al-ahmad-trailer' ); ?>
				</p>

				<ul class="aat-svc-hero-trust" aria-label="<?php esc_attr_e( 'Service highlights', 'al-ahmad-trailer' ); ?>">
					<li>
						<?php echo aat_icon( 'clock', 16 ); // phpcs:ignore ?>
						<?php esc_html_e( '24/7 Dispatch', 'al-ahmad-trailer' ); ?>
					</li>
					<li>
						<?php echo aat_icon( 'certificate', 16 ); // phpcs:ignore ?>
						<?php esc_html_e( 'Licensed & Insured', 'al-ahmad-trailer' ); ?>
					</li>
					<li>
						<?php echo aat_icon( 'location', 16 ); // phpcs:ignore ?>
						<?php esc_html_e( 'UAE Wide Coverage', 'al-ahmad-trailer' ); ?>
					</li>
				</ul>

				<div class="aat-svc-hero-actions">
					<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary aat-btn-lg aat-btn-shine">
						<?php esc_html_e( 'Get Free Quote', 'al-ahmad-trailer' ); ?>
						<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
					</a>
					<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-btn aat-btn-outline-light aat-btn-lg">
						<?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?>
						<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
					</a>
				</div>
			</div>

			<div class="aat-svc-hero-visual aat-fade-up">
				<div class="aat-svc-hero-frame">
					<img
						src="<?php echo esc_url( $hero_image ); ?>"
						alt="<?php esc_attr_e( 'Al Ahmad Trailer Rental Services fleet — trailers, cranes and transport equipment in Abu Dhabi', 'al-ahmad-trailer' ); ?>"
						loading="eager"
						fetchpriority="high"
						width="900"
						height="620"
					>
					<span class="aat-svc-hero-frame-accent" aria-hidden="true"></span>
					<div class="aat-svc-hero-frame-badge aat-svc-hero-frame-badge-top">
						<strong><?php esc_html_e( '11+', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Rental Services', 'al-ahmad-trailer' ); ?></span>
					</div>
					<div class="aat-svc-hero-frame-badge aat-svc-hero-frame-badge-bottom">
						<strong><?php esc_html_e( 'Abu Dhabi', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Musaffah · ICAD · UAE', 'al-ahmad-trailer' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
