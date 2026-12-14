<?php
/**
 * Lightweight SEO output.
 *
 * - Meta description and Open Graph / Twitter tags (per-page values come
 *   from the "SEO" box added by Alpha Core; otherwise the excerpt).
 * - Organization / ProfessionalService JSON-LD built from Company details.
 *
 * If Yoast SEO or Rank Math is installed later, this file steps aside so
 * tags are never printed twice. XML sitemaps use WordPress core (/wp-sitemap.xml).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

/** True when a dedicated SEO plugin is active. */
function alpha_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** Description for the current view. */
function alpha_meta_description() {
	$desc = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		$desc = get_post_meta( $post->ID, '_alpha_seo_description', true );
		if ( ! $desc && ! is_front_page() ) {
			$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 28, '' );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}
	if ( ! $desc ) {
		$desc = alpha_default_description();
	}
	if ( ! $desc ) {
		$desc = alpha_mod( 'hero_text' );
	}
	return wp_trim_words( wp_strip_all_tags( $desc ), 32, '' );
}

/**
 * Built-in descriptions for template pages and archives that have no text of
 * their own, so each page gets a distinct meta description. An entry in the
 * page's SEO box always wins.
 */
function alpha_default_description() {
	$map = array(
		'about-us'              => 'Who we are: a Kathmandu business consultancy for accounting, tax, internal audit, company registration and business software, founded in 2078 BS.',
		'contact'               => 'Visit us in Anamnagar, Kathmandu, call +977 986-1331823 or message us on WhatsApp or Viber. Open Sunday to Friday, 9 AM to 6 PM.',
		'faq'                   => 'Answers to common questions about our fees, income tax and VAT deadlines in Nepal, company registration and annual filings with the Office of the Company Registrar.',
		'downloads'             => 'Free PDFs for Nepali businesses: TDS rate chart and tax deadline checklist for 2083/84, company registration documents and OCR annual filing steps.',
		'salary-tax-calculator' => 'Work out your income tax on salary for FY 2083/84 in Nepal, with SSF, provident fund, insurance, tuition and remote area deductions and the female rebate.',
		'payroll-tax-calculator' => 'Free payroll tax calculator for employers in Nepal, FY 2083/84: upload your staff list and get each employee\'s TDS, SST (11211), remuneration tax (11112), SSF and CIT totals.',
		'privacy-policy'        => 'How Alpha Financial Solutions collects, uses and protects the information you share through this website and as a client.',
	);
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		return isset( $map[ $slug ] ) ? $map[ $slug ] : '';
	}
	if ( is_home() ) {
		return 'Plain-language articles on Nepal tax, VAT, TDS, salary tax and company law, written for business owners and finance staff.';
	}
	if ( is_post_type_archive( 'alpha_service' ) ) {
		return 'Accounting and bookkeeping, taxation, internal audit support, company registration and OCR work, business consultancy and software development in Kathmandu.';
	}
	if ( is_post_type_archive( 'alpha_project' ) ) {
		return 'Business software we have built for Nepali companies, including inventory, restaurant and travel agency accounting systems.';
	}
	if ( is_post_type_archive( 'alpha_notice' ) ) {
		return 'Tax and regulatory notices for businesses in Nepal, including deadlines and amnesty schemes, from Alpha Financial Solutions.';
	}
	if ( is_category() ) {
		return sprintf( 'Articles on %s for businesses in Nepal, from Alpha Financial Solutions, Kathmandu.', single_cat_title( '', false ) );
	}
	return '';
}

/** Custom SEO title from the SEO box, if set. */
add_filter( 'pre_get_document_title', function ( $title ) {
	if ( alpha_seo_plugin_active() || ! is_singular() ) {
		return $title;
	}
	$custom = get_post_meta( get_queried_object_id(), '_alpha_seo_title', true );
	if ( $custom ) {
		return $custom;
	}
	// Long article titles: drop the site name so search results don't cut them.
	$plain = wp_strip_all_tags( get_the_title( get_queried_object_id() ) );
	if ( is_singular( 'post' ) && mb_strlen( $plain ) > 45 ) {
		return $plain;
	}
	return $title;
} );

add_filter( 'document_title_separator', function () {
	return '|';
} );

add_action( 'wp_head', function () {
	if ( alpha_seo_plugin_active() ) {
		return;
	}

	$desc  = alpha_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	$image = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'alpha-hero' );
	} elseif ( has_custom_logo() ) {
		$image = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}
	if ( ! $image ) {
		// Share preview falls back to the homepage photo (uploaded or stock).
		$image = alpha_mod( 'hero_image_url' );
	}

	$noindex = is_singular() && get_post_meta( get_queried_object_id(), '_alpha_seo_noindex', true );

	echo "\n<!-- Alpha SEO -->\n";
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	if ( $noindex ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( alpha_mod( 'company_name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	echo '<meta property="og:locale" content="en_US">' . "\n";
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 2 );

// WordPress core prints its own canonical on singular views; avoid duplicates.
add_action( 'init', function () {
	if ( ! alpha_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

/**
 * Organization + local business structured data, on the homepage only.
 * Only facts entered in Company details are output. Nothing is invented.
 */
add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}

	$data = array(
		'@context'  => 'https://schema.org',
		'@type'     => array( 'Organization', 'ProfessionalService' ),
		'@id'       => home_url( '/#organization' ),
		'name'      => alpha_mod( 'company_name' ),
		'url'       => home_url( '/' ),
		'telephone' => alpha_mod( 'phone' ),
		'email'     => alpha_mod( 'email' ),
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => alpha_mod( 'address' ),
			'addressLocality' => 'Kathmandu',
			'addressCountry'  => 'NP',
		),
		'openingHours' => alpha_mod( 'hours_schema' ),
		'geo'        => array( '@type' => 'GeoCoordinates', 'latitude' => 27.692728, 'longitude' => 85.3281579 ),
		'hasMap'     => alpha_mod( 'map_url' ),
		'areaServed' => 'NP',
		'description' => alpha_mod( 'hero_text' ),
	);

	if ( has_custom_logo() ) {
		$data['logo'] = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}

	$same_as = array_filter( array( alpha_mod( 'facebook' ), alpha_mod( 'linkedin' ) ) );
	if ( $same_as ) {
		$data['sameAs'] = array_values( $same_as );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 5 );

/**
 * FAQPage structured data on service pages, from the FAQ box.
 */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'alpha_service' ) || ! function_exists( 'alpha_pairs' ) ) {
		return;
	}
	$faqs = alpha_pairs( get_post_meta( get_queried_object_id(), '_alpha_faqs', true ) );
	if ( ! $faqs ) {
		return;
	}
	$items = array();
	foreach ( $faqs as $f ) {
		$answer  = alpha_split_placeholder( $f['text'] );
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $f['title'],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $answer['text'] ),
		);
	}
	$data = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items );
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 6 );

// Simple brand favicon until a Site Icon is set under Appearance > Customize > Site Identity.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) );
	}
}, 3 );
