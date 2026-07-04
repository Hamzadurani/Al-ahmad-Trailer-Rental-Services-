<?php
/**
 * Services archive – full services page layout.
 *
 * @package Al_Ahmad_Trailer
 */

get_header();

get_template_part( 'template-parts/sections/services', 'hero' );
get_template_part( 'template-parts/sections/services', 'overview' );
get_template_part( 'template-parts/sections/services', 'rental' );
get_template_part( 'template-parts/sections/services', 'equipment' );
get_template_part( 'template-parts/sections/services', 'industries' );
get_template_part( 'template-parts/sections/services', 'why-choose' );
get_template_part( 'template-parts/sections/services', 'areas' );
get_template_part( 'template-parts/sections/services', 'process' );
get_template_part( 'template-parts/sections/services', 'faq' );
get_template_part( 'template-parts/sections/services', 'cta' );

get_footer();
