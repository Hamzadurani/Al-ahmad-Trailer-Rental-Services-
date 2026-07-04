<?php
/**
 * Template Name: Locations Page
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/content/page', 'hero', array(
	'title' => __( 'Service Locations', 'al-ahmad-trailer' ),
	'desc'  => __( 'Trailer, crane and pickup rental services across all UAE emirates.', 'al-ahmad-trailer' ),
) );

$locations = array(
	array(
		'slug'  => 'abu-dhabi',
		'title' => 'Abu Dhabi',
		'desc'  => 'Al Ahmad Trailer Rental Services provides comprehensive trailer, crane and pickup rental across Abu Dhabi including Musaffah, ICAD, Mussafah Industrial Area and all commercial zones. Our fleet serves construction projects, oil & gas facilities and logistics operations with 24/7 availability.',
	),
	array(
		'slug'  => 'musaffah',
		'title' => 'Musaffah',
		'desc'  => 'Located in the heart of Musaffah Industrial Area, we offer fast response trailer and crane rental for factories, warehouses and construction sites. Daily, weekly and monthly rental packages available with experienced drivers.',
	),
	array(
		'slug'  => 'icad',
		'title' => 'ICAD',
		'desc'  => 'Serving ICAD I, II and III industrial zones with flatbed trailers, lowbed trailers and heavy equipment transportation. Ideal for steel, machinery and construction material movement within Abu Dhabi industrial city.',
	),
	array(
		'slug'  => 'dubai',
		'title' => 'Dubai',
		'desc'  => 'Professional trailer and crane rental services across Dubai including Jebel Ali, Dubai Industrial City, Al Quoz and all major construction zones. Cross-emirate transportation between Abu Dhabi and Dubai available.',
	),
	array(
		'slug'  => 'sharjah',
		'title' => 'Sharjah',
		'desc'  => 'Reliable pickup and trailer rental in Sharjah industrial areas, Hamriyah Free Zone and Sharjah Airport International Free Zone. Competitive rates for construction and manufacturing sector clients.',
	),
	array(
		'slug'  => 'ajman',
		'title' => 'Ajman',
		'desc'  => 'Trailer and pickup rental services for Ajman construction projects, free zones and commercial areas. Fast delivery and professional cargo handling guaranteed.',
	),
	array(
		'slug'  => 'al-ain',
		'title' => 'Al Ain',
		'desc'  => 'Heavy equipment transportation and trailer rental in Al Ain for industrial, agricultural and construction projects. Serving all districts with licensed and insured fleet vehicles.',
	),
	array(
		'slug'  => 'fujairah',
		'title' => 'Fujairah',
		'desc'  => 'Container transportation and trailer rental services in Fujairah port area and industrial zones. Connecting eastern emirate logistics with Abu Dhabi and Dubai corridors.',
	),
);
?>

<section class="aat-section">
	<div class="aat-container">
		<?php foreach ( $locations as $index => $location ) : ?>
			<article class="aat-location-block aat-fade-up" id="<?php echo esc_attr( $location['slug'] ); ?>">
				<div class="aat-location-header">
					<span class="aat-location-num"><?php echo esc_html( str_pad( $index + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h2><?php echo esc_html( $location['title'] ); ?> <?php esc_html_e( 'Trailer & Crane Rental', 'al-ahmad-trailer' ); ?></h2>
				</div>
				<p><?php echo esc_html( $location['desc'] ); ?></p>
				<div class="aat-location-actions">
					<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary aat-btn-sm"><?php esc_html_e( 'Get Quote', 'al-ahmad-trailer' ); ?></a>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', aat_get_phone() ) ); ?>" class="aat-btn aat-btn-outline aat-btn-sm"><?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?></a>
				</div>
			</article>
		<?php endforeach; ?>

		<div class="aat-location-all aat-fade-up">
			<h2><?php esc_html_e( 'All UAE Coverage', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'We also serve Ras Al Khaimah, Umm Al Quwain and all remote project locations across the United Arab Emirates. Contact us for cross-emirate transportation and specialized heavy cargo movement.', 'al-ahmad-trailer' ); ?></p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
