<?php
/**
 * About preview section.
 *
 * @package Al_Ahmad_Trailer
 */
?>
<section class="aat-about-preview aat-section">
	<div class="aat-container">
		<div class="aat-about-grid">
			<div class="aat-about-image aat-fade-up">
				<div class="aat-about-image-wrap">
					<img src="<?php echo esc_url( aat_get_default_image( 'about' ) ); ?>" alt="<?php esc_attr_e( 'Al Ahmad fleet and transportation services', 'al-ahmad-trailer' ); ?>" loading="lazy" width="640" height="480">
				</div>
				<div class="aat-about-badge">
					<span class="aat-about-badge-num">15+</span>
					<span><?php esc_html_e( 'Years of Excellence', 'al-ahmad-trailer' ); ?></span>
				</div>
			</div>
			<div class="aat-about-content aat-fade-up">
				<span class="aat-section-tag"><?php esc_html_e( 'About Al Ahmad', 'al-ahmad-trailer' ); ?></span>
				<h2><?php esc_html_e( 'Enterprise-Grade Transport Solutions Built for the UAE', 'al-ahmad-trailer' ); ?></h2>
				<p><?php esc_html_e( 'Al Ahmad Trailer Rental Services delivers mission-critical trailer, crane and pickup solutions for Abu Dhabi, Musaffah, ICAD, Dubai and nationwide operations. We combine modern fleet assets with disciplined safety standards and responsive project management.', 'al-ahmad-trailer' ); ?></p>
				<ul class="aat-check-list">
					<li><?php echo aat_icon( 'check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Certified operators & experienced logistics teams', 'al-ahmad-trailer' ); ?></li>
					<li><?php echo aat_icon( 'check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Premium maintained fleet with GPS tracking', 'al-ahmad-trailer' ); ?></li>
					<li><?php echo aat_icon( 'check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Dedicated 24/7 dispatch & account support', 'al-ahmad-trailer' ); ?></li>
					<li><?php echo aat_icon( 'check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Fully licensed, insured & compliance-ready', 'al-ahmad-trailer' ); ?></li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="aat-btn aat-btn-primary"><?php esc_html_e( 'Discover Our Company', 'al-ahmad-trailer' ); ?></a>
			</div>
		</div>
	</div>
</section>
