<?php
/**
 * Single service template.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

while ( have_posts() ) :
	the_post();
	$id = get_the_ID();
	?>

	<?php aat_breadcrumbs(); ?>

	<section class="aat-section aat-single-service">
		<div class="aat-container">
			<div class="aat-service-detail-grid">
				<div class="aat-service-main aat-fade-up">
					<?php
					$service_image = function_exists( 'aat_get_service_detail_image' )
						? aat_get_service_detail_image( $id )
						: ( has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'large' ) : '' );
					if ( $service_image ) :
						?>
						<div class="aat-service-featured">
							<img src="<?php echo esc_url( $service_image ); ?>" alt="<?php the_title_attribute(); ?>" loading="eager" width="960" height="540">
						</div>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( aat_get_meta( $id, 'short_description' ) ) : ?>
						<p class="aat-lead"><?php echo esc_html( aat_get_meta( $id, 'short_description' ) ); ?></p>
					<?php endif; ?>
					<div class="aat-entry-content"><?php the_content(); ?></div>

					<?php if ( aat_get_meta( $id, 'benefits' ) ) : ?>
						<div class="aat-content-block">
							<h2><?php esc_html_e( 'Benefits', 'al-ahmad-trailer' ); ?></h2>
							<div><?php echo wp_kses_post( wpautop( aat_get_meta( $id, 'benefits' ) ) ); ?></div>
						</div>
					<?php endif; ?>

					<?php if ( aat_get_meta( $id, 'process' ) ) : ?>
						<div class="aat-content-block">
							<h2><?php esc_html_e( 'Our Process', 'al-ahmad-trailer' ); ?></h2>
							<div><?php echo wp_kses_post( wpautop( aat_get_meta( $id, 'process' ) ) ); ?></div>
						</div>
					<?php endif; ?>

					<?php if ( aat_get_meta( $id, 'service_area' ) ) : ?>
						<div class="aat-content-block">
							<h2><?php esc_html_e( 'Service Area', 'al-ahmad-trailer' ); ?></h2>
							<p><?php echo esc_html( aat_get_meta( $id, 'service_area' ) ); ?></p>
						</div>
					<?php endif; ?>
				</div>

				<aside class="aat-service-sidebar aat-fade-up">
					<div class="aat-sidebar-box">
						<h3><?php esc_html_e( 'Request This Service', 'al-ahmad-trailer' ); ?></h3>
						<p><?php esc_html_e( 'Get a free quote for this service across Abu Dhabi and all UAE.', 'al-ahmad-trailer' ); ?></p>
						<a href="<?php echo esc_url( aat_get_quote_url( array( 'vehicle' => get_the_title() ) ) ); ?>" class="aat-btn aat-btn-primary"><?php esc_html_e( 'Get Quote', 'al-ahmad-trailer' ); ?></a>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', aat_get_phone() ) ); ?>" class="aat-btn aat-btn-outline"><?php esc_html_e( 'Call Now', 'al-ahmad-trailer' ); ?></a>
					</div>

					<?php
					$faqs = new WP_Query( array(
						'post_type'      => 'aat_faq',
						'posts_per_page' => 5,
					) );
					if ( $faqs->have_posts() ) :
						?>
						<div class="aat-sidebar-box">
							<h3><?php esc_html_e( 'FAQs', 'al-ahmad-trailer' ); ?></h3>
							<div class="aat-faq-list">
								<?php while ( $faqs->have_posts() ) : $faqs->the_post(); ?>
									<details>
										<summary><?php the_title(); ?></summary>
										<div><?php the_content(); ?></div>
									</details>
								<?php endwhile; wp_reset_postdata(); ?>
							</div>
						</div>
					<?php endif; ?>
				</aside>
			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
