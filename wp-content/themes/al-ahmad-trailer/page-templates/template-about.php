<?php
/**
 * About page template.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/sections/about', 'hero' );
?>

<?php get_template_part( 'template-parts/sections/about', 'who-we-are' ); ?>

<?php get_template_part( 'template-parts/sections/about', 'mission-vision' ); ?>

<?php get_template_part( 'template-parts/sections/about', 'why-choose' ); ?>

<?php get_template_part( 'template-parts/sections/about', 'core-values' ); ?>

<?php get_template_part( 'template-parts/sections/about', 'team' ); ?>

<?php get_footer(); ?>
