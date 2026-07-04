<?php
/**
 * Sidebar template.
 *
 * @package Al_Ahmad_Trailer
 */
?>
<aside class="aat-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Blog sidebar', 'al-ahmad-trailer' ); ?>">
	<div class="widget aat-search-widget">
		<h3 class="widget-title"><?php esc_html_e( 'Search', 'al-ahmad-trailer' ); ?></h3>
		<?php get_search_form(); ?>
	</div>

	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Categories', 'al-ahmad-trailer' ); ?></h3>
		<ul class="aat-sidebar-list">
			<?php wp_list_categories( array( 'title_li' => '' ) ); ?>
		</ul>
	</div>

	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Tags', 'al-ahmad-trailer' ); ?></h3>
		<div class="aat-tag-cloud">
			<?php wp_tag_cloud( array( 'smallest' => 12, 'largest' => 12, 'unit' => 'px' ) ); ?>
		</div>
	</div>

	<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'blog-sidebar' ); ?>
	<?php endif; ?>

	<div class="widget aat-cta-widget">
		<h3 class="widget-title"><?php esc_html_e( 'Need a Quote?', 'al-ahmad-trailer' ); ?></h3>
		<p><?php esc_html_e( 'Get competitive rates for trailer and crane rental.', 'al-ahmad-trailer' ); ?></p>
		<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary aat-btn-sm"><?php esc_html_e( 'Get Quote', 'al-ahmad-trailer' ); ?></a>
	</div>
</aside>
