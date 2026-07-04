<?php
/**
 * Search results.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/content/page', 'hero', array(
	'title' => sprintf( __( 'Search: %s', 'al-ahmad-trailer' ), get_search_query() ),
) );
?>

<section class="aat-section">
	<div class="aat-container">
		<?php if ( have_posts() ) : ?>
			<div class="aat-blog-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/content', 'blog' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No results found. Try a different search term.', 'al-ahmad-trailer' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
