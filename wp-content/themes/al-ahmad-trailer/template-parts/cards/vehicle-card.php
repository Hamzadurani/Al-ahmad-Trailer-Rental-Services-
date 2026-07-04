<?php
/**
 * Vehicle card component.
 *
 * @package Al_Ahmad_Trailer
 */

$id           = get_the_ID();
$capacity     = aat_get_meta( $id, 'capacity' );
$length       = aat_get_meta( $id, 'length' );
$daily        = aat_get_meta( $id, 'daily_price' );
$availability = aat_get_meta( $id, 'availability' ) ?: 'available';
$image        = aat_get_vehicle_image( $id );
$type_slug    = wp_get_post_terms( $id, 'aat_vehicle_type', array( 'fields' => 'slugs' ) );
$type_slug    = ( $type_slug && ! is_wp_error( $type_slug ) ) ? $type_slug[0] : '';
?>
<article class="aat-vehicle-card aat-fade-up" data-type="<?php echo esc_attr( $type_slug ); ?>">
	<div class="aat-vehicle-card-image">
		<img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" width="800" height="600">
		<span class="aat-availability aat-availability-<?php echo esc_attr( $availability ); ?>"><?php echo esc_html( ucfirst( $availability ) ); ?></span>
	</div>
	<div class="aat-vehicle-card-body">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div class="aat-vehicle-meta">
			<?php if ( $capacity ) : ?><span><?php echo esc_html( $capacity ); ?></span><?php endif; ?>
			<?php if ( $length ) : ?><span><?php echo esc_html( $length ); ?></span><?php endif; ?>
		</div>
		<?php if ( $daily ) : ?>
			<div class="aat-vehicle-price">
				<small><?php esc_html_e( 'From', 'al-ahmad-trailer' ); ?></small>
				<strong>AED <?php echo esc_html( number_format( (float) $daily ) ); ?></strong>
				<small>/<?php esc_html_e( 'day', 'al-ahmad-trailer' ); ?></small>
			</div>
		<?php endif; ?>
		<div class="aat-vehicle-actions">
			<a href="<?php the_permalink(); ?>" class="aat-btn aat-btn-dark aat-btn-sm"><?php esc_html_e( 'Details', 'al-ahmad-trailer' ); ?></a>
			<a href="<?php echo esc_url( aat_get_quote_url( array( 'vehicle' => get_the_title() ) ) ); ?>" class="aat-btn aat-btn-primary aat-btn-sm"><?php esc_html_e( 'Book Now', 'al-ahmad-trailer' ); ?></a>
		</div>
	</div>
</article>
