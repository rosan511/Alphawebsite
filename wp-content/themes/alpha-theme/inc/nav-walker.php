<?php
/**
 * Menu helpers: adds a toggle button to dropdown parents for keyboard and
 * touch users, and a fallback menu that matches the brief's navigation
 * until a menu is built in Appearance > Menus.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add aria attributes to parent items.
 */
add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';
	}
	return $atts;
}, 10, 3 );

/**
 * Fallback menu, used before an admin creates the Primary menu.
 */
function alpha_fallback_menu() {
	$services = array(
		'/services/internal-audit/'              => __( 'Internal Audit & Audit Support', 'alpha' ),
		'/services/business-consultancy/'         => __( 'Business Consultancy', 'alpha' ),
		'/services/accounting-bookkeeping/'       => __( 'Accounting & Bookkeeping', 'alpha' ),
		'/services/taxation-compliance/'          => __( 'Taxation & Compliance', 'alpha' ),
		'/services/corporate-regulatory-services/'=> __( 'Corporate Services', 'alpha' ),
		'/services/it-software-development/'      => __( 'IT & Software Solutions', 'alpha' ),
	);
	$items = array(
		array( __( 'Home', 'alpha' ), '/' ),
		array( __( 'About Us', 'alpha' ), '/about-us/' ),
		array( __( 'Services', 'alpha' ), '/services/', $services ),
		array( __( 'Our Projects', 'alpha' ), '/projects/' ),
		array( __( 'Resources', 'alpha' ), '/insights/', array(
			'/insights/'  => __( 'Insights and articles', 'alpha' ),
			'/faq/'       => __( 'FAQs', 'alpha' ),
			'/downloads/' => __( 'Downloads', 'alpha' ),
			'/notices/'   => __( 'Notices', 'alpha' ),
		) ),
		array( __( 'Tax Calculator', 'alpha' ), '/salary-tax-calculator/', array(
			'/salary-tax-calculator/'  => __( 'Salary tax calculator', 'alpha' ),
			'/payroll-tax-calculator/' => __( 'Payroll tax calculator (employers)', 'alpha' ),
		) ),
		array( __( 'Contact Us', 'alpha' ), '/contact/' ),
	);

	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		$has_children = ! empty( $item[2] );
		$path         = (string) wp_parse_url( add_query_arg( array() ), PHP_URL_PATH );
		$is_current   = '/' === $item[1] ? is_front_page() : ( 0 === strpos( trailingslashit( $path ), $item[1] ) || ( $has_children && in_array( trailingslashit( $path ), array_keys( $item[2] ), true ) ) );
		printf(
			'<li class="menu-item%1$s%2$s"><a href="%3$s"%4$s>%5$s</a>',
			$has_children ? ' menu-item-has-children' : '',
			$is_current ? ( $has_children ? ' current-menu-ancestor' : ' current-menu-item' ) : '',
			esc_url( home_url( $item[1] ) ),
			$has_children ? ' aria-haspopup="true" aria-expanded="false"' : ( $is_current ? ' aria-current="page"' : '' ),
			esc_html( $item[0] )
		);
		if ( $has_children ) {
			echo '<ul class="sub-menu">';
			foreach ( $item[2] as $slug => $label ) {
				printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( $slug ) ), esc_html( $label ) );
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
