<?php
/**
 * Premium Service Areas section.
 *
 * @package Al_Ahmad_Trailer
 */

$area_groups = array(
	array(
		'label' => __( 'Industrial Zones', 'al-ahmad-trailer' ),
		'icon'  => 'crane',
		'areas' => array(
			'Musaffah',
			'Mussafah Industrial',
			'ICAD I',
			'ICAD II',
			'ICAD III',
			'M44',
			'Asnad',
		),
	),
	array(
		'label' => __( 'Abu Dhabi Communities', 'al-ahmad-trailer' ),
		'icon'  => 'location',
		'areas' => array(
			'Al Falah',
			'Khalifa City A',
			'Khalifa City B',
			'Shahama',
			'Baniyas',
			'Bani Yas',
			'Mohammed Bin Zayed City',
			'Al Shamkha',
			'Al Rahba',
			'Al Raha',
			'Al Wathba',
		),
	),
	array(
		'label' => __( 'Abu Dhabi City & Islands', 'al-ahmad-trailer' ),
		'icon'  => 'fleet',
		'areas' => array(
			'Abu Dhabi Island',
			'Reem Island',
			'Yas Island',
			'Saadiyat Island',
			'Al Maryah Island',
			'Corniche Area',
		),
	),
	array(
		'label' => __( 'Western Region', 'al-ahmad-trailer' ),
		'icon'  => 'truck',
		'areas' => array(
			'Ruwais',
			'Madinat Zayed',
			'Liwa Oasis',
			'Ghayathi',
			'Sila',
		),
	),
	array(
		'label' => __( 'Al Ain Region', 'al-ahmad-trailer' ),
		'icon'  => 'shield',
		'areas' => array(
			'Al Ain City',
			'Al Wagan',
			'Al Khatim',
			'Mezyad',
			'Remah',
		),
	),
);

$stats = array(
	array(
		'value' => '30+',
		'label' => __( 'Abu Dhabi Areas', 'al-ahmad-trailer' ),
	),
	array(
		'value' => '100%',
		'label' => __( 'Abu Dhabi Focused', 'al-ahmad-trailer' ),
	),
	array(
		'value' => '24/7',
		'label' => __( 'Fast Dispatch', 'al-ahmad-trailer' ),
	),
);

$delay = 0;
?>
<section class="aat-areas-pro aat-section" id="service-areas" aria-labelledby="aat-areas-pro-heading">
	<div class="aat-areas-pro-bg" aria-hidden="true">
		<span class="aat-areas-pro-orb aat-areas-pro-orb-1"></span>
		<span class="aat-areas-pro-orb aat-areas-pro-orb-2"></span>
		<span class="aat-areas-pro-map"></span>
	</div>

	<div class="aat-container">
		<div class="aat-areas-pro-header aat-fade-up">
			<div class="aat-areas-pro-intro">
				<span class="aat-areas-pro-tag"><?php esc_html_e( 'Service Areas', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-areas-pro-heading">
					<span class="aat-areas-pro-title-light"><?php esc_html_e( 'Trailer Rental Across', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-areas-pro-title-accent"><?php esc_html_e( 'All Abu Dhabi Areas', 'al-ahmad-trailer' ); ?></span>
				</h2>
				<p class="aat-areas-pro-lead">
					<?php esc_html_e( 'We operate exclusively in Abu Dhabi — from Musaffah and ICAD industrial zones to Khalifa City, Shahama, Ruwais, Al Ain and every district across the emirate.', 'al-ahmad-trailer' ); ?>
				</p>
				<div class="aat-areas-pro-actions">
					<a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>" class="aat-btn aat-btn-primary">
						<?php esc_html_e( 'View All Locations', 'al-ahmad-trailer' ); ?>
						<?php echo aat_icon( 'arrow', 18 ); // phpcs:ignore ?>
					</a>
					<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-outline">
						<?php esc_html_e( 'Get a Quote', 'al-ahmad-trailer' ); ?>
					</a>
				</div>
			</div>

			<div class="aat-areas-pro-stats">
				<?php foreach ( $stats as $i => $stat ) : ?>
					<div class="aat-areas-pro-stat aat-fade-up aat-stagger" style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s;">
						<strong><?php echo esc_html( $stat['value'] ); ?></strong>
						<span><?php echo esc_html( $stat['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="aat-areas-pro-grid">
			<?php foreach ( $area_groups as $g => $group ) : ?>
				<article
					class="aat-areas-pro-group aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( ( $g % 3 ) * 0.08 ); ?>s;"
				>
					<div class="aat-areas-pro-group-head">
						<span class="aat-areas-pro-group-icon">
							<?php echo aat_icon( $group['icon'], 20 ); // phpcs:ignore ?>
						</span>
						<h3><?php echo esc_html( $group['label'] ); ?></h3>
					</div>
					<div class="aat-areas-pro-tags">
						<?php foreach ( $group['areas'] as $area ) : ?>
							<a
								href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"
								class="aat-areas-pro-tag aat-stagger"
								style="--delay: <?php echo esc_attr( $delay * 0.03 ); ?>s;"
							>
								<?php echo aat_icon( 'location', 14 ); // phpcs:ignore ?>
								<?php echo esc_html( $area ); ?>
							</a>
							<?php ++$delay; ?>
						<?php endforeach; ?>
					</div>
					<span class="aat-areas-pro-shine" aria-hidden="true"></span>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="aat-areas-pro-banner aat-fade-up">
			<div class="aat-areas-pro-banner-icon" aria-hidden="true">
				<?php echo aat_icon( 'location', 28 ); // phpcs:ignore ?>
			</div>
			<div class="aat-areas-pro-banner-text">
				<strong><?php esc_html_e( 'Need delivery anywhere in Abu Dhabi?', 'al-ahmad-trailer' ); ?></strong>
				<p><?php esc_html_e( 'Industrial parks, residential communities, western region and Al Ain — we mobilize trailers, cranes and pickups across the full emirate. Call us for same-day service.', 'al-ahmad-trailer' ); ?></p>
			</div>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', aat_get_phone() ) ); ?>" class="aat-btn aat-btn-primary aat-btn-sm">
				<?php echo aat_icon( 'phone', 16 ); // phpcs:ignore ?>
				<?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?>
			</a>
		</div>
	</div>
</section>
