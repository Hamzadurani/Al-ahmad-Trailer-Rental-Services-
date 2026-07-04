<form role="search" method="get" class="aat-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="aat-search-field"><?php esc_html_e( 'Search', 'al-ahmad-trailer' ); ?></label>
	<input type="search" id="aat-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search...', 'al-ahmad-trailer' ); ?>">
	<button type="submit" class="aat-btn aat-btn-primary aat-btn-sm"><?php esc_html_e( 'Search', 'al-ahmad-trailer' ); ?></button>
</form>
