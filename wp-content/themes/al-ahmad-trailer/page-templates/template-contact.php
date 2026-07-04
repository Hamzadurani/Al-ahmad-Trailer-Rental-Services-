<?php
/**
 * Template Name: Contact Page
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/sections/contact', 'hero' );
get_template_part( 'template-parts/sections/contact', 'channels' );
get_template_part( 'template-parts/sections/contact', 'map' );
get_template_part( 'template-parts/sections/contact', 'faq' );
get_template_part( 'template-parts/sections/contact', 'cta' );

get_footer();
