<?php
/**
 * Plugin Name: Alpha Core
 * Description: Content types, fields and redirects for the Alpha Financial Solutions website. Keep this plugin active: it holds Services, Projects, Team, Notices, Client quotes, FAQs, Downloads and Inquiries independently of the theme.
 * Version:     1.3.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author:      Alpha Financial Solutions & IT Services Pvt. Ltd.
 * Text Domain: alpha-core
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

define( 'ALPHA_CORE_VERSION', '1.2.0' );
define( 'ALPHA_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once ALPHA_CORE_DIR . 'includes/post-types.php';
require_once ALPHA_CORE_DIR . 'includes/meta-boxes.php';
require_once ALPHA_CORE_DIR . 'includes/redirects.php';
require_once ALPHA_CORE_DIR . 'includes/starter-library.php';
require_once ALPHA_CORE_DIR . 'includes/starter-content.php';
require_once ALPHA_CORE_DIR . 'includes/contact-form.php';
require_once ALPHA_CORE_DIR . 'includes/admin.php';

register_activation_hook( __FILE__, function () {
	alpha_core_register_post_types();
	alpha_core_create_starter_content();
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
