<?php
/**
 * Theme setup: what WordPress is allowed to do, and the shapes images come in.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme support and the site's structural vocabulary.
 */
function techrato_next_setup() {
	load_theme_textdomain( 'techrato-next', TECHRATO_NEXT_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 180,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Real elements rather than divs, so landmarks and captions mean something
	// to a screen reader without extra ARIA.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );

	/*
	 * Three crops of every picture. Discover wants at least 1200px on the long
	 * edge and the blueprint asks for 1600×900, so the landscape crop is cut to
	 * that and the others follow the same long edge.
	 */
	add_image_size( 'tk-16x9', 1600, 900, true );
	add_image_size( 'tk-4x3', 1200, 900, true );
	add_image_size( 'tk-1x1', 1200, 1200, true );
	add_image_size( 'tk-thumb', 400, 225, true );

	register_nav_menus( array(
		'primary'   => __( 'منوی اصلی', 'techrato-next' ),
		'footer'    => __( 'فوتر', 'techrato-next' ),
		'policies'  => __( 'سیاست‌ها و قوانین', 'techrato-next' ),
		'social'    => __( 'شبکه‌های اجتماعی', 'techrato-next' ),
	) );
}
add_action( 'after_setup_theme', 'techrato_next_setup' );

/**
 * The editor should look like the site, so writers see what readers get.
 */
function techrato_next_editor_styles() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'techrato_next_editor_styles' );

/**
 * Width used by oEmbed and wide blocks.
 */
function techrato_next_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'techrato_next_content_width', 0 );
