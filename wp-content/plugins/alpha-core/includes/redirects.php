<?php
/**
 * 301 redirects from the old website's URLs.
 *
 * Source: docs/phase-1-content-audit.md, section 6.
 * Add more lines to the map if Search Console shows other old URLs.
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

function alpha_core_redirect_map() {
	return apply_filters( 'alpha_core_redirect_map', array(
		'/team'                                            => '/about-us/#team',
		'/services/finance-services'                       => '/services/',
		'/services/it-service'                             => '/services/it-software-development/',
		'/service/audit-taxation-and-financial-advisory'   => '/services/internal-audit/',
		'/service/corporate-and-regulatory-services'       => '/services/corporate-regulatory-services/',
		'/service/software-development-and-it-solutions'   => '/services/it-software-development/',
		'/service/business-registration-licensing'         => '/services/corporate-regulatory-services/',
		'/service/accounting-book-keeping'                 => '/services/accounting-bookkeeping/',
		'/service/taxation-compliance'                     => '/services/taxation-compliance/',
		'/service'                                         => '/services/',
	) );
}

add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}

	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	if ( ! $request ) {
		return;
	}

	// Support sites installed in a sub-folder.
	$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '/' !== $home_path && 0 === strpos( $request, rtrim( $home_path, '/' ) ) ) {
		$request = substr( $request, strlen( rtrim( $home_path, '/' ) ) );
	}

	$path = '/' . trim( strtolower( $request ), '/' );
	$map  = alpha_core_redirect_map();

	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301, 'Alpha Core' );
		exit;
	}
}, 1 );
