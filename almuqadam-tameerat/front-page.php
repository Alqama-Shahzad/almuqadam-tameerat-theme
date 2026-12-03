<?php
/**
 * Homepage Template — Al-Muqadam Tameerat (Pvt) Ltd
 *
 * @package AlMuqadamTameerat
 */

get_header();

get_template_part( 'template-parts/section', 'hero' );
get_template_part( 'template-parts/section', 'clients' );
get_template_part( 'template-parts/section', 'about' );
get_template_part( 'template-parts/section', 'services' );
get_template_part( 'template-parts/section', 'projects' );
get_template_part( 'template-parts/section', 'fleet' );
get_template_part( 'template-parts/section', 'process' );
get_template_part( 'template-parts/section', 'cta' );

get_footer();
