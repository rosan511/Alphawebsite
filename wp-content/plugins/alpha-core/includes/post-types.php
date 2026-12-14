<?php
/**
 * Custom post types and taxonomies.
 *
 * URL structure (matches the redirect map in docs/phase-1-content-audit.md):
 *   /services/{slug}/   Services
 *   /projects/          Projects archive, /projects/{slug}/
 *   /notices/           Notices archive, /notices/{slug}/
 *   Team, Testimonials, FAQs, Downloads and Inquiries have no URLs of their own:
 *   they are shown on the homepage, About, FAQ and Downloads pages.
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'alpha_core_register_post_types' );

/**
 * Build a full label set from singular/plural names.
 */
function alpha_core_labels( $singular, $plural ) {
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'add_new'            => __( 'Add new', 'alpha-core' ),
		/* translators: %s: item name */
		'add_new_item'       => sprintf( __( 'Add new %s', 'alpha-core' ), $singular ),
		/* translators: %s: item name */
		'edit_item'          => sprintf( __( 'Edit %s', 'alpha-core' ), $singular ),
		/* translators: %s: item name */
		'new_item'           => sprintf( __( 'New %s', 'alpha-core' ), $singular ),
		/* translators: %s: item name */
		'view_item'          => sprintf( __( 'View %s', 'alpha-core' ), $singular ),
		/* translators: %s: items name */
		'search_items'       => sprintf( __( 'Search %s', 'alpha-core' ), $plural ),
		/* translators: %s: items name */
		'not_found'          => sprintf( __( 'No %s found', 'alpha-core' ), strtolower( $plural ) ),
		'all_items'          => $plural,
		'menu_name'          => $plural,
	);
}

function alpha_core_register_post_types() {

	register_post_type( 'alpha_service', array(
		'labels'        => alpha_core_labels( __( 'Service', 'alpha-core' ), __( 'Services', 'alpha-core' ) ),
		'public'        => true,
		'has_archive'   => 'services',
		'rewrite'       => array( 'slug' => 'services', 'with_front' => false ),
		'menu_icon'     => 'dashicons-portfolio',
		'menu_position' => 20,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'alpha_project', array(
		'labels'        => alpha_core_labels( __( 'Project', 'alpha-core' ), __( 'Projects', 'alpha-core' ) ),
		'public'        => true,
		'has_archive'   => 'projects',
		'rewrite'       => array( 'slug' => 'projects', 'with_front' => false ),
		'menu_icon'     => 'dashicons-laptop',
		'menu_position' => 21,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'alpha_notice', array(
		'labels'        => alpha_core_labels( __( 'Notice', 'alpha-core' ), __( 'Notices', 'alpha-core' ) ),
		'public'        => true,
		'has_archive'   => 'notices',
		'rewrite'       => array( 'slug' => 'notices', 'with_front' => false ),
		'menu_icon'     => 'dashicons-megaphone',
		'menu_position' => 22,
		'supports'      => array( 'title', 'editor', 'excerpt', 'revisions' ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'alpha_team', array(
		'labels'             => alpha_core_labels( __( 'Team member', 'alpha-core' ), __( 'Team', 'alpha-core' ) ),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-groups',
		'menu_position'      => 23,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
	) );

	register_post_type( 'alpha_testimonial', array(
		'labels'        => array_merge( alpha_core_labels( __( 'Client quote', 'alpha-core' ), __( 'Client quotes', 'alpha-core' ) ), array( 'menu_name' => __( 'Client quotes', 'alpha-core' ) ) ),
		'description'   => __( 'What clients say. Title = client name, text = their words.', 'alpha-core' ),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-format-quote',
		'menu_position' => 24,
		'supports'      => array( 'title', 'editor', 'page-attributes' ),
	) );

	register_post_type( 'alpha_faq', array(
		'labels'        => alpha_core_labels( __( 'Question', 'alpha-core' ), __( 'FAQs', 'alpha-core' ) ),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-editor-help',
		'menu_position' => 26,
		'supports'      => array( 'title', 'editor', 'page-attributes', 'revisions' ),
	) );

	register_post_type( 'alpha_download', array(
		'labels'        => alpha_core_labels( __( 'Download', 'alpha-core' ), __( 'Downloads', 'alpha-core' ) ),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-download',
		'menu_position' => 27,
		'supports'      => array( 'title', 'excerpt', 'page-attributes' ),
	) );

	// Inquiries are created by the contact form (Phase 7). Staff can read but not create them by hand.
	register_post_type( 'alpha_inquiry', array(
		'labels'        => alpha_core_labels( __( 'Inquiry', 'alpha-core' ), __( 'Inquiries', 'alpha-core' ) ),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => false,
		'menu_icon'     => 'dashicons-email-alt',
		'menu_position' => 25,
		'supports'      => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'  => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'  => true,
	) );

	register_taxonomy( 'alpha_project_type', 'alpha_project', array(
		'labels'            => alpha_core_labels( __( 'Project type', 'alpha-core' ), __( 'Project types', 'alpha-core' ) ),
		'hierarchical'      => true,
		'public'            => true,
		'rewrite'           => array( 'slug' => 'project-type', 'with_front' => false ),
		'show_admin_column' => true,
		'show_in_rest'      => true,
	) );

	register_taxonomy( 'alpha_faq_group', 'alpha_faq', array(
		'labels'            => alpha_core_labels( __( 'FAQ topic', 'alpha-core' ), __( 'FAQ topics', 'alpha-core' ) ),
		'hierarchical'      => true,
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
	) );

	register_taxonomy( 'alpha_notice_type', 'alpha_notice', array(
		'labels'            => alpha_core_labels( __( 'Notice type', 'alpha-core' ), __( 'Notice types', 'alpha-core' ) ),
		'hierarchical'      => true,
		'public'            => true,
		'rewrite'           => array( 'slug' => 'notice-type', 'with_front' => false ),
		'show_admin_column' => true,
		'show_in_rest'      => true,
	) );
}

/**
 * Archive order: Services and Projects follow the "Order" number staff set
 * (lowest first), then newest first.
 */
add_action( 'pre_get_posts', function ( WP_Query $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( array( 'alpha_service', 'alpha_project' ) ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		$q->set( 'posts_per_page', 24 );
	}
} );

/**
 * Clearer "title" prompts on the edit screens.
 */
add_filter( 'enter_title_here', function ( $text, $post ) {
	$prompts = array(
		'alpha_testimonial' => __( 'Client name (e.g. Ram Bahadur Shrestha)', 'alpha-core' ),
		'alpha_faq'         => __( 'The question, as a client would ask it', 'alpha-core' ),
		'alpha_download'    => __( 'Name of the file, e.g. TDS rate chart 2083/84', 'alpha-core' ),
	);
	return isset( $prompts[ $post->post_type ] ) ? $prompts[ $post->post_type ] : $text;
}, 10, 2 );
