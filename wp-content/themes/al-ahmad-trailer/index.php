<?php
/**
 * Fallback index template.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();
?>

<section class="aat-section">
	<div class="aat-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
		else :
			echo '<p>' . esc_html__( 'Nothing found.', 'al-ahmad-trailer' ) . '</p>';
		endif;
		?>
	</div>
</section>

<?php get_footer(); ?>
