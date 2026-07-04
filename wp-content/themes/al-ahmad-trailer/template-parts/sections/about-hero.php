<?php
/**
 * About page hero – premium split layout.
 *
 * @package Al_Ahmad_Trailer
 */

$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$hero_image = aat_get_about_hero_image();
?>
<section class="aat-about-hero" aria-labelledby="aat-about-hero-heading">
	<div class="aat-about-hero-bg" aria-hidden="true">
		<span class="aat-about-hero-orb aat-about-hero-orb-1"></span>
		<span class="aat-about-hero-orb aat-about-hero-orb-2"></span>
		<span class="aat-about-hero-grid-lines"></span>
	</div>

	<div class="aat-container">
		<?php aat_breadcrumbs(); ?>

		<div class="aat-about-hero-wrap">
			<div class="aat-about-hero-content aat-fade-up">
				<span class="aat-about-hero-tag"><?php esc_html_e( 'About Al Ahmad', 'al-ahmad-trailer' ); ?></span>
				<h1 id="aat-about-hero-heading">
					<span class="aat-about-hero-title-dark"><?php esc_html_e( 'Built on Trust,', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-about-hero-title-accent"><?php esc_html_e( 'Driven by Excellence', 'al-ahmad-trailer' ); ?></span>
				</h1>
				<p class="aat-about-hero-lead">
					<?php esc_html_e( 'Professional trailer, crane and pickup rental partner serving Abu Dhabi with licensed operators, modern fleet and responsive 24/7 dispatch.', 'al-ahmad-trailer' ); ?>
				</p>

				<ul class="aat-about-hero-stats" aria-label="<?php esc_attr_e( 'Company highlights', 'al-ahmad-trailer' ); ?>">
					<li>
						<strong><?php esc_html_e( '15+', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Years Experience', 'al-ahmad-trailer' ); ?></span>
					</li>
					<li>
						<strong><?php esc_html_e( '100+', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Fleet Units', 'al-ahmad-trailer' ); ?></span>
					</li>
					<li>
						<strong><?php esc_html_e( '24/7', 'al-ahmad-trailer' ); ?></strong>
						<span><?php esc_html_e( 'Dispatch', 'al-ahmad-trailer' ); ?></span>
					</li>
				</ul>

				<div class="aat-about-hero-actions">
					<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary aat-btn-lg aat-btn-shine">
						<?php esc_html_e( 'Get Free Quote', 'al-ahmad-trailer' ); ?>
						<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
					</a>
					<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-btn aat-btn-outline aat-btn-lg">
						<?php echo aat_icon( 'phone', 18 ); // phpcs:ignore ?>
						<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
					</a>
				</div>
			</div>

			<div class="aat-about-hero-visual aat-fade-up">
				<div class="aat-about-hero-media">
					<div class="aat-about-hero-frame">
						<div class="aat-about-hero-frame-inner">
							<img
								src="<?php echo esc_url( $hero_image ); ?>"
								alt="<?php esc_attr_e( 'Al Ahmad Trailer Rental Services cranes and fleet in Abu Dhabi', 'al-ahmad-trailer' ); ?>"
								loading="eager"
								fetchpriority="high"
								width="900"
								height="620"
							>
						</div>
					</div>
					<div class="aat-about-hero-media-meta">
						<span class="aat-about-hero-media-pill">
							<?php echo aat_icon( 'location', 14 ); // phpcs:ignore ?>
							<?php esc_html_e( 'Serving Abu Dhabi', 'al-ahmad-trailer' ); ?>
						</span>
						<span class="aat-about-hero-media-areas"><?php esc_html_e( 'Musaffah · ICAD · KIZAD · Al Ain', 'al-ahmad-trailer' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
