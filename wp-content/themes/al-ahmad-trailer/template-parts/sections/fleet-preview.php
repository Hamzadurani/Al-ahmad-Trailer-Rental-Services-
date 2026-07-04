<?php
/**
 * Premium fleet showcase – filterable industrial cards.
 *
 * @package Al_Ahmad_Trailer
 */

$filters = aat_get_home_fleet_filter_tabs();
$cards   = aat_get_home_fleet_cards();
?>
<section class="aat-fleet-pro aat-section" id="our-fleet" aria-labelledby="aat-fleet-pro-heading">
	<div class="aat-fleet-pro-bg" aria-hidden="true">
		<span class="aat-fleet-pro-orb aat-fleet-pro-orb-1"></span>
		<span class="aat-fleet-pro-orb aat-fleet-pro-orb-2"></span>
		<span class="aat-fleet-pro-mesh"></span>
	</div>

	<div class="aat-container">
		<div class="aat-fleet-pro-top aat-fade-up">
			<div class="aat-fleet-pro-intro">
				<span class="aat-fleet-pro-tag"><?php esc_html_e( 'Our Fleet', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-fleet-pro-heading">
					<span class="aat-fleet-pro-title-dark"><?php esc_html_e( 'Equipment Built', 'al-ahmad-trailer' ); ?></span>
					<span class="aat-fleet-pro-title-accent"><?php esc_html_e( 'For Demanding Job Sites', 'al-ahmad-trailer' ); ?></span>
				</h2>
			</div>
			<p class="aat-fleet-pro-lead">
				<?php esc_html_e( 'Premium trailers, mobile cranes, pickups, excavators, wheel loaders, forklifts and recovery vehicles — maintained to enterprise standards and available for daily, weekly and monthly rental across Abu Dhabi, Musaffah and UAE-wide.', 'al-ahmad-trailer' ); ?>
			</p>
		</div>

		<div class="aat-fleet-pro-filters-wrap aat-fade-up">
			<nav class="aat-fleet-pro-filters" role="tablist" aria-label="<?php esc_attr_e( 'Search by type', 'al-ahmad-trailer' ); ?>">
				<?php foreach ( $filters as $index => $filter ) : ?>
					<button
						type="button"
						class="aat-fleet-pro-filter<?php echo 0 === $index ? ' is-active' : ''; ?>"
						data-fleet-filter="<?php echo esc_attr( $filter['slug'] ); ?>"
						role="tab"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
					>
						<?php echo esc_html( $filter['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</nav>
		</div>

		<div class="aat-fleet-pro-grid-cards" id="home-fleet-grid">
			<?php foreach ( $cards as $index => $vehicle ) : ?>
				<?php
				get_template_part(
					'template-parts/cards/fleet',
					'pro-card',
					array(
						'vehicle' => $vehicle,
						'index'   => $index,
					)
				);
				?>
			<?php endforeach; ?>
		</div>

		<p class="aat-fleet-pro-empty aat-hidden" id="home-fleet-empty" role="status">
			<?php esc_html_e( 'No vehicles match this category.', 'al-ahmad-trailer' ); ?>
		</p>
	</div>
</section>
