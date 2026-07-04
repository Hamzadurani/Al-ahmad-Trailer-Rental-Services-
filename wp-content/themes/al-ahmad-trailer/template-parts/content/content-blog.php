<?php
/**
 * Blog post card.
 *
 * @package Al_Ahmad_Trailer
 */
?>
<article <?php post_class( 'aat-blog-card aat-fade-up' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="aat-blog-card-image"><?php the_post_thumbnail( 'aat-card' ); ?></a>
	<?php endif; ?>
	<div class="aat-blog-card-body">
		<div class="aat-blog-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php the_category( ', ' ); ?>
		</div>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<a href="<?php the_permalink(); ?>" class="aat-btn aat-btn-link"><?php esc_html_e( 'Read More', 'al-ahmad-trailer' ); ?> &rarr;</a>
	</div>
</article>
