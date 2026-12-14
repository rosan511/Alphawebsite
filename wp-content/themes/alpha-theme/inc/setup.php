<?php
/**
 * Theme setup.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'alpha', ALPHA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 104,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'alpha' ),
		'footer'  => __( 'Footer quick links', 'alpha' ),
	) );

	// Image sizes used by cards. WordPress generates WebP-friendly srcsets for these.
	add_image_size( 'alpha-card', 800, 500, true );
	add_image_size( 'alpha-portrait', 720, 900, true );
	add_image_size( 'alpha-hero', 1400, 1000, false );
} );

// Content width for embeds.
add_action( 'after_setup_theme', function () {
	$GLOBALS['content_width'] = 1240;
}, 0 );

// Add a "no-js" class that main.js swaps for "js" so reveal animations never hide content without JS.
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'no-js';
	return $classes;
} );
