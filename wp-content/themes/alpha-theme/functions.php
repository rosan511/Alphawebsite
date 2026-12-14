<?php
/**
 * Alpha Theme bootstrap.
 *
 * Each concern lives in its own file under /inc so the theme stays easy to
 * maintain. Content types (services, projects, team, notices...) are NOT
 * registered here: they live in the "Alpha Core" plugin so content survives
 * a future theme change.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

define( 'ALPHA_VERSION', '1.3.0' );
define( 'ALPHA_DIR', get_template_directory() );
define( 'ALPHA_URI', get_template_directory_uri() );

$alpha_includes = array(
	'inc/setup.php',         // Theme supports, menus, image sizes.
	'inc/enqueue.php',       // Styles, scripts, fonts.
	'inc/icons.php',         // Inline SVG icon set.
	'inc/content-defaults.php', // Default homepage copy (used until edited in the Customizer).
	'inc/template-tags.php', // Small helpers used in templates.
	'inc/customizer.php',    // Homepage + company details settings.
	'inc/nav-walker.php',    // Accessible dropdown menu markup.
	'inc/seo.php',           // Meta description, Open Graph, Organization schema.
	'inc/tax-rates.php',     // Salary tax rules for the calculator page.
);

foreach ( $alpha_includes as $file ) {
	require_once ALPHA_DIR . '/' . $file;
}
