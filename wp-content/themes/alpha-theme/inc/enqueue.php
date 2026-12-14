<?php
/**
 * Assets.
 *
 * Fonts: Google Fonts is used during development. Before launch, download
 * Mukta (Latin + Devanagari) (woff2) into assets/fonts/ and switch
 * ALPHA_SELF_HOST_FONTS to true for speed and privacy (see docs/INSTALL.md).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'ALPHA_SELF_HOST_FONTS' ) ) {
	define( 'ALPHA_SELF_HOST_FONTS', false );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ALPHA_SELF_HOST_FONTS ) {
		wp_enqueue_style( 'alpha-fonts', ALPHA_URI . '/assets/fonts/fonts.css', array(), ALPHA_VERSION );
	} else {
		wp_enqueue_style(
			'alpha-fonts',
			'https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&display=swap',
			array(),
			null
		);
	}

	wp_enqueue_style( 'alpha-main', ALPHA_URI . '/assets/css/main.css', array( 'alpha-fonts' ), alpha_asset_version( 'assets/css/main.css' ) );
	wp_enqueue_script( 'alpha-main', ALPHA_URI . '/assets/js/main.js', array(), alpha_asset_version( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

// Preconnect to the font host while Google Fonts is in use.
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( ! ALPHA_SELF_HOST_FONTS && 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/**
 * Cache-busting version based on file modification time.
 */
function alpha_asset_version( $relative ) {
	$path = ALPHA_DIR . '/' . $relative;
	return file_exists( $path ) ? (string) filemtime( $path ) : ALPHA_VERSION;
}

// Remove emoji scripts (not needed, saves a request).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// The homepage is built from theme templates, not blocks: skip block CSS there.
add_action( 'wp_enqueue_scripts', function () {
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}, 100 );

// Salary tax calculator: its script and the current year's rules, only on that page.
add_action( 'wp_enqueue_scripts', function () {
	$payroll = is_page( 'payroll-tax-calculator' );
	if ( ! $payroll && ! is_page( 'salary-tax-calculator' ) && ! is_front_page() ) {
		return;
	}
	wp_enqueue_script( 'alpha-tax', ALPHA_URI . '/assets/js/tax-calculator.js', array(), alpha_asset_version( 'assets/js/tax-calculator.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_add_inline_script( 'alpha-tax', 'window.alphaTaxRules = ' . wp_json_encode( alpha_tax_rules() ) . ';', 'before' );
	if ( $payroll ) {
		wp_enqueue_script( 'alpha-payroll', ALPHA_URI . '/assets/js/payroll-calculator.js', array( 'alpha-tax' ), alpha_asset_version( 'assets/js/payroll-calculator.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
} );
