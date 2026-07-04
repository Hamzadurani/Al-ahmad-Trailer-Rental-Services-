<?php
/**
 * Template Name: Fleet Page
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/content/page', 'hero', array(
	'title' => __( 'Our Fleet', 'al-ahmad-trailer' ),
	'desc'  => __( 'Browse our trailers, cranes and pickups available for rental across UAE.', 'al-ahmad-trailer' ),
) );

$types = get_terms( array( 'taxonomy' => 'aat_vehicle_type', 'hide_empty' => true ) );
?>

<section class="aat-section aat-fleet-page">
	<div class="aat-container">
		<div class="aat-fleet-filters aat-fade-up" role="search" aria-label="<?php esc_attr_e( 'Filter fleet', 'al-ahmad-trailer' ); ?>">
			<input type="search" id="fleet-search" placeholder="<?php esc_attr_e( 'Search vehicles...', 'al-ahmad-trailer' ); ?>" aria-label="<?php esc_attr_e( 'Search vehicles', 'al-ahmad-trailer' ); ?>">
			<select id="fleet-type-filter" aria-label="<?php esc_attr_e( 'Filter by type', 'al-ahmad-trailer' ); ?>">
				<option value=""><?php esc_html_e( 'All Types', 'al-ahmad-trailer' ); ?></option>
				<?php foreach ( $types as $type ) : ?>
					<option value="<?php echo esc_attr( $type->slug ); ?>"><?php echo esc_html( $type->name ); ?></option>
				<?php endforeach; ?>
			</select>
			<select id="fleet-availability-filter" aria-label="<?php esc_attr_e( 'Filter by availability', 'al-ahmad-trailer' ); ?>">
				<option value=""><?php esc_html_e( 'All Availability', 'al-ahmad-trailer' ); ?></option>
				<option value="available"><?php esc_html_e( 'Available', 'al-ahmad-trailer' ); ?></option>
				<option value="booked"><?php esc_html_e( 'Booked', 'al-ahmad-trailer' ); ?></option>
			</select>
		</div>

		<div class="aat-fleet-grid" id="fleet-grid">
			<?php
			$vehicles = new WP_Query( array(
				'post_type'      => 'aat_vehicle',
				'posts_per_page' => -1,
			) );
			if ( $vehicles->have_posts() ) :
				while ( $vehicles->have_posts() ) :
					$vehicles->the_post();
					get_template_part( 'template-parts/cards/vehicle', 'card' );
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p class="aat-no-results">' . esc_html__( 'No vehicles found. Please check back soon.', 'al-ahmad-trailer' ) . '</p>';
			endif;
			?>
		</div>
		<p class="aat-no-results aat-hidden" id="fleet-no-results"><?php esc_html_e( 'No vehicles match your filters.', 'al-ahmad-trailer' ); ?></p>
	</div>
</section>

<?php get_footer(); ?>
