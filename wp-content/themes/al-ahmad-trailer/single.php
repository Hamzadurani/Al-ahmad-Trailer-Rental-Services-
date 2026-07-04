<?php
/**
 * Single blog post.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<?php aat_breadcrumbs(); ?>

	<section class="aat-section aat-single-post">
		<div class="aat-container">
			<div class="aat-blog-layout">
				<article <?php post_class( 'aat-blog-main' ); ?>>
					<header class="aat-post-header">
						<div class="aat-blog-meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<?php the_category( ', ' ); ?>
						</div>
						<h1><?php the_title(); ?></h1>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="aat-post-featured"><?php the_post_thumbnail( 'large' ); ?></div>
						<?php endif; ?>
					</header>

					<div class="aat-entry-content"><?php the_content(); ?></div>

					<?php if ( get_the_tags() ) : ?>
						<div class="aat-post-tags">
							<strong><?php esc_html_e( 'Tags:', 'al-ahmad-trailer' ); ?></strong>
							<?php the_tags( '', ', ' ); ?>
						</div>
					<?php endif; ?>

					<div class="aat-share-buttons">
						<strong><?php esc_html_e( 'Share:', 'al-ahmad-trailer' ); ?></strong>
						<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">Facebook</a>
						<a href="https://twitter.com/intent/tweet?url=<?php echo esc_url( get_permalink() ); ?>&text=<?php echo esc_attr( get_the_title() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">Twitter</a>
						<a href="https://wa.me/?text=<?php echo esc_attr( urlencode( get_the_title() . ' ' . get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">WhatsApp</a>
						<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">LinkedIn</a>
					</div>

					<?php
					$related = new WP_Query( array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
						'post__not_in'   => array( get_the_ID() ),
						'category__in'   => wp_get_post_categories( get_the_ID() ),
					) );
					if ( $related->have_posts() ) :
						?>
						<div class="aat-related-posts">
							<h3><?php esc_html_e( 'Related Posts', 'al-ahmad-trailer' ); ?></h3>
							<div class="aat-blog-grid">
								<?php
								while ( $related->have_posts() ) :
									$related->the_post();
									get_template_part( 'template-parts/content/content', 'blog' );
								endwhile;
								wp_reset_postdata();
								?>
							</div>
						</div>
					<?php endif; ?>
				</article>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
