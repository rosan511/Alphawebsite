<?php
/**
 * Homepage. Each section is a template part in template-parts/home/.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

get_header();

$alpha_sections = apply_filters( 'alpha_home_sections', array( 'hero', 'about', 'services', 'taxcheck', 'calendar', 'who', 'working', 'quotes', 'team', 'updates', 'visit' ) );
foreach ( $alpha_sections as $alpha_section ) {
	get_template_part( 'template-parts/home/' . $alpha_section );
}

get_footer();
