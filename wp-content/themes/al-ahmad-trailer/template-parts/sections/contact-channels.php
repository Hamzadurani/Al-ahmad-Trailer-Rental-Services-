<?php
/**
 * Quick contact channels strip.
 *
 * @package Al_Ahmad_Trailer
 */

$channels = aat_get_contact_channels();
?>
<section class="aat-contact-channels aat-section" aria-label="<?php esc_attr_e( 'Quick contact options', 'al-ahmad-trailer' ); ?>">
	<div class="aat-container">
		<div class="aat-contact-channels-grid">
			<?php foreach ( $channels as $i => $channel ) : ?>
				<a
					href="<?php echo esc_url( $channel['url'] ); ?>"
					class="aat-contact-channel aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( $i * 0.07 ); ?>s;"
					<?php echo ! empty( $channel['external'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<div class="aat-contact-channel-icon"><?php echo aat_icon( $channel['icon'], 22 ); // phpcs:ignore ?></div>
					<div class="aat-contact-channel-body">
						<strong><?php echo esc_html( $channel['title'] ); ?></strong>
						<span class="aat-contact-channel-value"><?php echo esc_html( $channel['value'] ); ?></span>
						<span class="aat-contact-channel-desc"><?php echo esc_html( $channel['desc'] ); ?></span>
					</div>
					<span class="aat-contact-channel-cta">
						<?php echo esc_html( $channel['cta'] ); ?>
						<?php echo aat_icon( 'arrow', 14 ); // phpcs:ignore ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
