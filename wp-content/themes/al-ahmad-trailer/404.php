<?php
/**
 * 404 page.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();
?>

<section class="aat-section aat-404">
	<div class="aat-container">
		<div class="aat-404-content aat-fade-up">
			<h1>404</h1>
			<h2><?php esc_html_e( 'Page Not Found', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'The page you are looking for might have been moved or deleted.', 'al-ahmad-trailer' ); ?></p>
			<div class="aat-404-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aat-btn aat-btn-primary"><?php esc_html_e( 'Back to Home', 'al-ahmad-trailer' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aat-btn aat-btn-outline"><?php esc_html_e( 'Contact Us', 'al-ahmad-trailer' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
