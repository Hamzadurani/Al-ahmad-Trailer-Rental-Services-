<?php
/**
 * Single vehicle template.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id           = get_the_ID();
	$capacity     = aat_get_meta( $id, 'capacity' );
	$length       = aat_get_meta( $id, 'length' );
	$width        = aat_get_meta( $id, 'width' );
	$height       = aat_get_meta( $id, 'height' );
	$weight       = aat_get_meta( $id, 'weight' );
	$daily        = aat_get_meta( $id, 'daily_price' );
	$weekly       = aat_get_meta( $id, 'weekly_price' );
	$monthly      = aat_get_meta( $id, 'monthly_price' );
	$availability = aat_get_meta( $id, 'availability' ) ?: 'available';
	$features     = aat_get_meta( $id, 'features' );
	$specs        = aat_get_meta( $id, 'specifications' );
	?>

	<?php aat_breadcrumbs(); ?>

	<section class="aat-section aat-single-vehicle">
		<div class="aat-container">
			<div class="aat-vehicle-detail-grid">
				<div class="aat-vehicle-gallery aat-fade-up">
							<img src="<?php echo esc_url( aat_get_vehicle_image( $id ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" width="800" height="600">
				</div>
				<div class="aat-vehicle-info aat-fade-up">
					<span class="aat-availability aat-availability-<?php echo esc_attr( $availability ); ?>"><?php echo esc_html( ucfirst( $availability ) ); ?></span>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?><p class="aat-lead"><?php the_excerpt(); ?></p><?php endif; ?>

					<div class="aat-pricing-table">
						<?php if ( $daily ) : ?><div class="aat-price-item"><span><?php esc_html_e( 'Daily', 'al-ahmad-trailer' ); ?></span><strong>AED <?php echo esc_html( number_format( (float) $daily ) ); ?></strong></div><?php endif; ?>
						<?php if ( $weekly ) : ?><div class="aat-price-item"><span><?php esc_html_e( 'Weekly', 'al-ahmad-trailer' ); ?></span><strong>AED <?php echo esc_html( number_format( (float) $weekly ) ); ?></strong></div><?php endif; ?>
						<?php if ( $monthly ) : ?><div class="aat-price-item"><span><?php esc_html_e( 'Monthly', 'al-ahmad-trailer' ); ?></span><strong>AED <?php echo esc_html( number_format( (float) $monthly ) ); ?></strong></div><?php endif; ?>
					</div>

					<table class="aat-specs-table">
						<?php if ( $capacity ) : ?><tr><th><?php esc_html_e( 'Capacity', 'al-ahmad-trailer' ); ?></th><td><?php echo esc_html( $capacity ); ?></td></tr><?php endif; ?>
						<?php if ( $length ) : ?><tr><th><?php esc_html_e( 'Length', 'al-ahmad-trailer' ); ?></th><td><?php echo esc_html( $length ); ?></td></tr><?php endif; ?>
						<?php if ( $width ) : ?><tr><th><?php esc_html_e( 'Width', 'al-ahmad-trailer' ); ?></th><td><?php echo esc_html( $width ); ?></td></tr><?php endif; ?>
						<?php if ( $height ) : ?><tr><th><?php esc_html_e( 'Height', 'al-ahmad-trailer' ); ?></th><td><?php echo esc_html( $height ); ?></td></tr><?php endif; ?>
						<?php if ( $weight ) : ?><tr><th><?php esc_html_e( 'Weight', 'al-ahmad-trailer' ); ?></th><td><?php echo esc_html( $weight ); ?></td></tr><?php endif; ?>
					</table>

					<div class="aat-vehicle-actions">
						<a href="<?php echo esc_url( aat_get_quote_url( array( 'vehicle' => get_the_title() ) ) ); ?>" class="aat-btn aat-btn-primary aat-btn-lg"><?php esc_html_e( 'Book Now', 'al-ahmad-trailer' ); ?></a>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', aat_get_phone() ) ); ?>" class="aat-btn aat-btn-outline aat-btn-lg"><?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?></a>
					</div>
				</div>
			</div>

			<div class="aat-vehicle-content aat-fade-up">
				<div class="aat-content-block">
					<h2><?php esc_html_e( 'Description', 'al-ahmad-trailer' ); ?></h2>
					<?php the_content(); ?>
				</div>
				<?php if ( $features ) : ?>
					<div class="aat-content-block">
						<h2><?php esc_html_e( 'Features', 'al-ahmad-trailer' ); ?></h2>
						<ul class="aat-check-list">
							<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $features ) ) ) as $feature ) : ?>
								<li><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
				<?php if ( $specs ) : ?>
					<div class="aat-content-block">
						<h2><?php esc_html_e( 'Specifications', 'al-ahmad-trailer' ); ?></h2>
						<div class="aat-specs-content"><?php echo wp_kses_post( wpautop( $specs ) ); ?></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
