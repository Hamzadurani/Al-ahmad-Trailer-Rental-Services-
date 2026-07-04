<?php
/**
 * Template Name: Gallery Page
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/content/page', 'hero', array(
	'title' => __( 'Gallery', 'al-ahmad-trailer' ),
	'desc'  => __( 'Explore our fleet, projects and operations across UAE.', 'al-ahmad-trailer' ),
) );

$projects = new WP_Query( array(
	'post_type'      => 'aat_project',
	'posts_per_page' => -1,
) );
?>

<section class="aat-section">
	<div class="aat-container">
		<div class="aat-gallery-tabs aat-fade-up" role="tablist">
			<button class="aat-tab active" data-tab="images" role="tab" aria-selected="true"><?php esc_html_e( 'Image Gallery', 'al-ahmad-trailer' ); ?></button>
			<button class="aat-tab" data-tab="videos" role="tab" aria-selected="false"><?php esc_html_e( 'Video Gallery', 'al-ahmad-trailer' ); ?></button>
			<button class="aat-tab" data-tab="projects" role="tab" aria-selected="false"><?php esc_html_e( 'Project Gallery', 'al-ahmad-trailer' ); ?></button>
		</div>

		<div class="aat-tab-panel active" id="tab-images" role="tabpanel">
			<div class="aat-gallery-grid">
				<?php
				$gallery = aat_get_gallery_images();
				foreach ( $gallery as $i => $url ) :
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="aat-gallery-item aat-fade-up" data-lightbox>
						<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( sprintf( __( 'Project gallery %d', 'al-ahmad-trailer' ), $i + 1 ) ); ?>" loading="lazy">
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="aat-tab-panel" id="tab-videos" role="tabpanel" hidden>
			<div class="aat-video-grid">
				<div class="aat-video-item aat-fade-up">
					<div class="aat-video-placeholder">
						<p><?php esc_html_e( 'Add your project videos via WordPress Media or embed YouTube URLs in project posts.', 'al-ahmad-trailer' ); ?></p>
					</div>
				</div>
			</div>
		</div>

		<div class="aat-tab-panel" id="tab-projects" role="tabpanel" hidden>
			<?php if ( $projects->have_posts() ) : ?>
				<div class="aat-projects-grid">
					<?php
					while ( $projects->have_posts() ) :
						$projects->the_post();
						?>
						<article class="aat-project-card aat-fade-up">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'aat-gallery' ); else : ?>
								<img src="<?php echo esc_url( AAT_THEME_URI . '/assets/images/project-placeholder.svg' ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
							<?php endif; ?>
							<div class="aat-project-body">
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'Add projects from the WordPress admin to showcase your work here.', 'al-ahmad-trailer' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<div class="aat-lightbox" id="aat-lightbox" aria-hidden="true" role="dialog">
	<button class="aat-lightbox-close" aria-label="<?php esc_attr_e( 'Close', 'al-ahmad-trailer' ); ?>">&times;</button>
	<img src="" alt="" id="aat-lightbox-img">
</div>

<?php get_footer(); ?>
