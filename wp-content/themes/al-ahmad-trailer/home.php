<?php
/**
 * Blog archive and index.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/content/page', 'hero', array(
	'title' => is_home() ? __( 'Blog', 'al-ahmad-trailer' ) : get_the_archive_title(),
	'desc'  => __( 'Latest news, tips and insights about trailer and crane rental in UAE.', 'al-ahmad-trailer' ),
) );
?>

<section class="aat-section aat-blog-section">
	<div class="aat-container">
		<div class="aat-blog-layout">
			<div class="aat-blog-main">
				<?php if ( have_posts() ) : ?>
					<div class="aat-blog-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content/content', 'blog' );
						endwhile;
						?>
					</div>
					<?php
					the_posts_pagination( array(
						'mid_size'  => 2,
						'prev_text' => '&larr; ' . __( 'Previous', 'al-ahmad-trailer' ),
						'next_text' => __( 'Next', 'al-ahmad-trailer' ) . ' &rarr;',
					) );
					?>
				<?php else : ?>
					<p><?php esc_html_e( 'No posts found.', 'al-ahmad-trailer' ); ?></p>
				<?php endif; ?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
