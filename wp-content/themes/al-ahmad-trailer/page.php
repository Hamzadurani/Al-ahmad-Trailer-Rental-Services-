<?php
/**
 * Default page template.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/page', 'hero' );
	?>
	<section class="aat-section">
		<div class="aat-container">
			<div class="aat-entry-content aat-fade-up"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
