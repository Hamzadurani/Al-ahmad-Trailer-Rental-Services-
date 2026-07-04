<?php
/**
 * Fallback menu when no menu assigned.
 */
function aat_fallback_menu() {
	$pages = array( 'home', 'about-us', 'services', 'contact' );
	echo '<ul class="aat-menu">';
	foreach ( $pages as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $page->post_title ) . '</a></li>';
		}
	}
	echo '</ul>';
}
