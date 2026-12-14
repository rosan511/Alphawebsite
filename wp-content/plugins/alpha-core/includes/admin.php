<?php
/**
 * Admin experience and security hardening.
 *
 * - Dashboard panel with plain-language shortcuts for staff
 * - Tidier admin menu for Editors (comments hidden; the site does not use them)
 * - Security: XML-RPC off, WordPress version hidden, user list hidden from
 *   the public REST API, generic login errors, uploads limited to safe types
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

/* ---- Dashboard ---------------------------------------------------------- */

add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'alpha_quick_links', __( 'Manage the Alpha website', 'alpha-core' ), function () {
		$links = array(
			array( __( 'Edit homepage text and company details', 'alpha-core' ), admin_url( 'customize.php?autofocus[panel]=alpha_panel' ), 'edit_theme_options' ),
			array( __( 'Read website inquiries', 'alpha-core' ), admin_url( 'edit.php?post_type=alpha_inquiry' ), 'edit_posts' ),
			array( __( 'Write an article (Insights)', 'alpha-core' ), admin_url( 'post-new.php' ), 'edit_posts' ),
			array( __( 'Publish a notice', 'alpha-core' ), admin_url( 'post-new.php?post_type=alpha_notice' ), 'edit_posts' ),
			array( __( 'Edit services', 'alpha-core' ), admin_url( 'edit.php?post_type=alpha_service' ), 'edit_posts' ),
			array( __( 'Add a project', 'alpha-core' ), admin_url( 'post-new.php?post_type=alpha_project' ), 'edit_posts' ),
			array( __( 'Update team members', 'alpha-core' ), admin_url( 'edit.php?post_type=alpha_team' ), 'edit_posts' ),
			array( __( 'Add a client name and quote', 'alpha-core' ), admin_url( 'post-new.php?post_type=alpha_testimonial' ), 'edit_posts' ),
			array( __( 'Edit FAQs', 'alpha-core' ), admin_url( 'edit.php?post_type=alpha_faq' ), 'edit_posts' ),
			array( __( 'Add or replace a download (PDF)', 'alpha-core' ), admin_url( 'edit.php?post_type=alpha_download' ), 'edit_posts' ),
			array( __( 'Change photos, prices and WhatsApp/Viber number', 'alpha-core' ), admin_url( 'customize.php?autofocus[panel]=alpha_panel' ), 'edit_theme_options' ),
			array( __( 'Upload images and files', 'alpha-core' ), admin_url( 'media-new.php' ), 'upload_files' ),
		);
		echo '<ul>';
		foreach ( $links as $l ) {
			if ( current_user_can( $l[2] ) ) {
				printf( '<li><a href="%s">%s</a></li>', esc_url( $l[1] ), esc_html( $l[0] ) );
			}
		}
		echo '</ul><p>' . esc_html__( 'Full instructions are in the Administrator Guide supplied with the website.', 'alpha-core' ) . '</p>';
	} );
	// Remove panels staff do not need.
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
} );

/* ---- Comments are not used on this site -------------------------------- */

add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
} );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/* ---- Security ----------------------------------------------------------- */

add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Do not reveal whether a username exists.
add_filter( 'login_errors', function () {
	return __( 'The login details are incorrect.', 'alpha-core' );
} );

// Hide the user list from visitors who are not logged in.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// Block ?author=N username discovery.
add_action( 'template_redirect', function () {
	if ( isset( $_GET['author'] ) && ! is_admin() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// Uploads: images, PDF and common office documents only.
add_filter( 'upload_mimes', function () {
	return array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
		'gif'          => 'image/gif',
		'pdf'          => 'application/pdf',
		'doc'          => 'application/msword',
		'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'xls'          => 'application/vnd.ms-excel',
		'xlsx'         => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
	);
} );

// Keep uploaded images at a sensible size (large phone photos are scaled down by WordPress).
add_filter( 'big_image_size_threshold', function () {
	return 2400;
} );
