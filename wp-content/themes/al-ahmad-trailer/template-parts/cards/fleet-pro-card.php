<?php
/**
 * Premium fleet showcase card.
 *
 * @package Al_Ahmad_Trailer
 */

$vehicle = $args['vehicle'] ?? array();
$index   = isset( $args['index'] ) ? (int) $args['index'] : 0;

if ( empty( $vehicle ) ) {
	return;
}

$rows     = $vehicle['rows'] ?? array();
$badge    = $vehicle['badge'] ?? __( 'Abu Dhabi', 'al-ahmad-trailer' );
$type     = $vehicle['type'] ?? 'trailer';
$desc     = $vehicle['desc'] ?? '';
$img_zoom       = ! empty( $vehicle['image_zoom'] );
$img_no_bg      = ! empty( $vehicle['image_no_bg'] );
$img_wrap_class = '';
if ( $img_zoom ) {
	$img_wrap_class .= ' aat-fleet-pro-image-wrap--zoom';
}
if ( $img_no_bg ) {
	$img_wrap_class .= ' aat-fleet-pro-image-wrap--no-bg';
}
$img_classes = array();
if ( $img_zoom ) {
	$img_classes[] = 'aat-fleet-pro-image--zoom';
}
if ( $img_no_bg ) {
	$img_classes[] = 'aat-fleet-pro-image--no-bg';
}
$img_class_attr = $img_classes ? ' class="' . esc_attr( implode( ' ', $img_classes ) ) . '"' : '';
$wa_link = 'https://wa.me/' . aat_get_whatsapp() . '?text=' . rawurlencode(
	sprintf(
		/* translators: %s: vehicle name */
		__( 'Hello, I would like a quote for %s.', 'al-ahmad-trailer' ),
		$vehicle['title']
	)
);
$delay   = min( $index * 55, 440 );

$type_labels = array(
	'trailer'   => __( 'Trailer', 'al-ahmad-trailer' ),
	'crane'     => __( 'Mobile Crane', 'al-ahmad-trailer' ),
	'pickup'    => __( 'Pickup', 'al-ahmad-trailer' ),
	'equipment' => __( 'Heavy Equipment', 'al-ahmad-trailer' ),
	'recovery'  => __( 'Recovery', 'al-ahmad-trailer' ),
);
$type_label = $type_labels[ $type ] ?? __( 'Fleet', 'al-ahmad-trailer' );

$spec_icons = array(
	'capacity'         => 'weight',
	'lifting capacity' => 'weight',
	'load capacity'    => 'weight',
	'rental'           => 'calendar',
	'service area'     => 'location',
	'operator'         => 'users',
	'driver'           => 'users',
);
?>
<article
	class="aat-fleet-pro-card aat-fade-up aat-stagger"
	data-type="<?php echo esc_attr( $type ); ?>"
	style="--fleet-delay: <?php echo esc_attr( $delay ); ?>ms;"
>
	<div class="aat-fleet-pro-card-inner">
		<div class="aat-fleet-pro-visual">
			<span class="aat-fleet-pro-chip"><?php echo esc_html( $type_label ); ?></span>
			<div class="aat-fleet-pro-image-wrap<?php echo esc_attr( $img_wrap_class ); ?>">
				<img<?php echo $img_class_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					src="<?php echo esc_url( $vehicle['image'] ); ?>"
					alt="<?php echo esc_attr( $vehicle['title'] ); ?>"
					loading="lazy"
					width="720"
					height="520"
				>
			</div>
		</div>

		<div class="aat-fleet-pro-content">
			<div class="aat-fleet-pro-head">
				<h3 class="aat-fleet-pro-title">
					<?php echo esc_html( $vehicle['title'] ); ?>
				</h3>
				<p class="aat-fleet-pro-loc">
					<?php echo aat_icon( 'location', 14 ); // phpcs:ignore ?>
					<span><?php echo esc_html( $badge ); ?> · <?php esc_html_e( 'UAE', 'al-ahmad-trailer' ); ?></span>
				</p>
			</div>

			<?php if ( $desc ) : ?>
				<p class="aat-fleet-pro-desc"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>

			<ul class="aat-fleet-pro-spec-grid">
				<?php foreach ( $rows as $row ) : ?>
					<?php
					if ( empty( $row['value'] ) ) {
						continue;
					}
					$icon_key = strtolower( $row['label'] ?? '' );
					$icon     = $spec_icons[ $icon_key ] ?? 'check';
					?>
					<li class="aat-fleet-pro-spec">
						<span class="aat-fleet-pro-spec-icon" aria-hidden="true">
							<?php echo aat_icon( $icon, 16 ); // phpcs:ignore ?>
						</span>
						<span class="aat-fleet-pro-spec-text">
							<span class="aat-fleet-pro-spec-label"><?php echo esc_html( $row['label'] ); ?></span>
							<span class="aat-fleet-pro-spec-value"><?php echo esc_html( $row['value'] ); ?></span>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>

			<div class="aat-fleet-pro-foot">
				<a href="<?php echo esc_url( $wa_link ); ?>" class="aat-fleet-pro-btn aat-fleet-pro-btn-wa" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'WhatsApp %1$s on %2$s', 'al-ahmad-trailer' ), $vehicle['title'], aat_get_phone() ) ); ?>">
					<?php echo aat_icon( 'whatsapp', 18 ); // phpcs:ignore ?>
					<span><?php esc_html_e( 'WhatsApp Now', 'al-ahmad-trailer' ); ?></span>
				</a>
			</div>
		</div>
	</div>
</article>
