<?php
/**
 * Front page template.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero/home', 'hero' ); ?>
<?php get_template_part( 'template-parts/sections/fleet', 'preview' ); ?>
<?php get_template_part( 'template-parts/sections/why', 'choose' ); ?>
<?php get_template_part( 'template-parts/sections/services', 'home' ); ?>
<?php get_template_part( 'template-parts/sections/industries' ); ?>
<?php get_template_part( 'template-parts/sections/service', 'areas' ); ?>
<?php get_template_part( 'template-parts/sections/testimonials' ); ?>
<?php get_template_part( 'template-parts/sections/faq', 'home' ); ?>

<?php get_footer(); ?>
