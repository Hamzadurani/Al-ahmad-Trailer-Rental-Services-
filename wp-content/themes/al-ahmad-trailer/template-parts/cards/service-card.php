<?php
/**
 * Service card component.
 *
 * @package Al_Ahmad_Trailer
 */

$desc  = aat_get_meta( get_the_ID(), 'short_description' ) ?: get_the_excerpt();
$image = aat_get_service_image( get_the_ID() );
$terms = get_the_terms( get_the_ID(), 'aat_service_category' );
$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Rental Service', 'al-ahmad-trailer' );
?>
<article class="aat-service-card aat-fade-up">
	<a href="<?php the_permalink(); ?>" class="aat-service-card-image">
		<img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" width="600" height="400">
		<div class="aat-service-card-overlay"></div>
		<span class="aat-service-cat"><?php echo esc_html( $cat ); ?></span>
	</a>
	<div class="aat-service-card-body">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( $desc, 16 ) ); ?></p>
		<a href="<?php the_permalink(); ?>" class="aat-service-link">
			<?php esc_html_e( 'View Service', 'al-ahmad-trailer' ); ?>
			<?php echo aat_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</article>
