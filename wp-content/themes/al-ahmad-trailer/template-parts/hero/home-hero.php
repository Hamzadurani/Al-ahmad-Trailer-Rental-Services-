<?php
/**
 * Hero section – cinematic slideshow (trailer, crane, pickup).
 *
 * @package Al_Ahmad_Trailer
 */

$slides     = aat_get_hero_slides();
$phone_link = 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() );
$wa_link    = 'https://wa.me/' . aat_get_whatsapp();
$quote_url  = aat_get_quote_url();
$slide_count = count( $slides );
?>
<section class="aat-hero aat-hero-cinematic" aria-label="<?php esc_attr_e( 'Hero section', 'al-ahmad-trailer' ); ?>" data-hero-autoplay="6500">
	<div class="aat-hero-slideshow" aria-hidden="true">
		<?php foreach ( $slides as $i => $slide ) : ?>
			<div
				class="aat-hero-slide<?php echo 0 === $i ? ' is-active' : ''; ?>"
				data-slide="<?php echo esc_attr( $slide['key'] ); ?>"
				style="--hero-img-pos: <?php echo esc_attr( $slide['position'] ?? 'center center' ); ?>; --hero-img-fit: <?php echo esc_attr( $slide['fit'] ?? 'cover' ); ?>;"
			>
				<img
					src="<?php echo esc_url( $slide['image'] ); ?>"
					alt="<?php echo esc_attr( $slide['alt'] ); ?>"
					class="aat-hero-slide-img"
					loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>"
					<?php echo 0 === $i ? 'fetchpriority="high"' : ''; ?>
				>
			</div>
		<?php endforeach; ?>
		<div class="aat-hero-overlay"></div>
		<div class="aat-hero-vignette"></div>
	</div>

	<div class="aat-container aat-hero-inner">
		<div class="aat-hero-copy">
			<div class="aat-hero-slide-counter aat-animate-item visible" aria-hidden="true">
				<span class="aat-hero-counter-current">01</span>
				<span class="aat-hero-counter-sep">/</span>
				<span class="aat-hero-counter-total"><?php echo esc_html( str_pad( (string) $slide_count, 2, '0', STR_PAD_LEFT ) ); ?></span>
			</div>

			<div class="aat-hero-content-stage">
				<?php foreach ( $slides as $i => $slide ) : ?>
					<div
						class="aat-hero-content-panel<?php echo 0 === $i ? ' is-active' : ''; ?>"
						data-hero-content="<?php echo esc_attr( $i ); ?>"
						role="tabpanel"
						id="hero-slide-<?php echo esc_attr( $slide['key'] ); ?>"
					>
						<div class="aat-hero-badge aat-hero-slide-el">
							<span class="aat-hero-badge-dot" aria-hidden="true"></span>
							<?php echo esc_html( $slide['badge'] ); ?>
						</div>

						<h1 class="aat-hero-title aat-hero-slide-el">
							<span class="aat-hero-line"><?php echo esc_html( $slide['title'] ); ?></span>
							<span class="aat-hero-line aat-hero-line-accent"><?php echo esc_html( $slide['title_accent'] ); ?></span>
						</h1>

						<p class="aat-hero-subtitle aat-hero-slide-el"><?php echo esc_html( $slide['desc'] ); ?></p>

						<div class="aat-hero-actions aat-hero-slide-el">
							<a href="<?php echo esc_url( $quote_url ); ?>" class="aat-btn aat-btn-hero aat-btn-shine">
								<?php esc_html_e( 'Get a Quote', 'al-ahmad-trailer' ); ?>
								<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="aat-hero-fleet-tabs aat-animate-item visible" role="tablist" aria-label="<?php esc_attr_e( 'Fleet categories', 'al-ahmad-trailer' ); ?>">
				<?php foreach ( $slides as $i => $slide ) : ?>
					<button
						type="button"
						class="aat-hero-fleet-tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
						data-hero-slide="<?php echo esc_attr( $i ); ?>"
						role="tab"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						aria-controls="hero-slide-<?php echo esc_attr( $slide['key'] ); ?>"
					>
						<span class="aat-hero-tab-label"><?php echo esc_html( $slide['label'] ); ?></span>
						<span class="aat-hero-tab-progress" aria-hidden="true"></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<a href="<?php echo esc_url( $phone_link ); ?>" class="aat-hero-float-call" aria-label="<?php esc_attr_e( 'Call us now', 'al-ahmad-trailer' ); ?>">
		<?php echo aat_icon( 'phone', 24 ); // phpcs:ignore ?>
	</a>

	<a href="<?php echo esc_url( $wa_link ); ?>" class="aat-hero-float-wa" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'WhatsApp us', 'al-ahmad-trailer' ); ?>">
		<?php echo aat_icon( 'whatsapp', 26 ); // phpcs:ignore ?>
	</a>
</section>
