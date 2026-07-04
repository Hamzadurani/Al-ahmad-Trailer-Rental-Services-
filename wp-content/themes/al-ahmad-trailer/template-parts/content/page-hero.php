<?php
/**
 * Page banner partial.
 *
 * @package Al_Ahmad_Trailer
 */

$title = $args['title'] ?? get_the_title();
$desc  = $args['desc'] ?? '';
$bg    = $args['bg'] ?? aat_get_default_image( 'page' );
$class = $args['class'] ?? '';
?>
<section class="aat-page-hero<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>" style="--page-hero-bg: url('<?php echo esc_url( $bg ); ?>')">
	<div class="aat-page-hero-overlay"></div>
	<div class="aat-container">
		<?php aat_breadcrumbs(); ?>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $desc ) : ?>
			<p><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
	</div>
</section>
