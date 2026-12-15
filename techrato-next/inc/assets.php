<?php
/**
 * Stylesheet and script loading.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end assets.
 *
 * The tokens go in as an inline stylesheet attached to the main one: they must
 * arrive before any rule that reads them, and they are small enough that an
 * extra request would cost more than it saves.
 */
function techrato_next_assets() {
	wp_enqueue_style(
		'techrato-next',
		get_stylesheet_uri(),
		array(),
		TECHRATO_NEXT_VERSION
	);

	wp_add_inline_style( 'techrato-next', techrato_next_token_css() );

	wp_enqueue_script(
		'techrato-next',
		TECHRATO_NEXT_URI . '/assets/js/main.js',
		array(),
		TECHRATO_NEXT_VERSION,
		true
	);

	/*
	 * The address is also printed into the markup by the components that need
	 * it. A caching plugin that combines or defers scripts can separate this
	 * object from the file, and a control that silently gives up looks broken
	 * to the reader — so nothing may depend on this object alone.
	 */
	wp_localize_script( 'techrato-next', 'techratoNext', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'restUrl' => esc_url_raw( rest_url( 'techrato/v1/' ) ),
		'nonce'   => wp_create_nonce( 'wp_rest' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'techrato_next_assets' );

/**
 * Start the font download without waiting for the stylesheet to be parsed.
 *
 * A @font-face is only discovered after the stylesheet has arrived and been
 * read, and the download only starts once something on the page actually
 * needs that face. On a slow connection that is two round trips of fallback
 * text before the real typeface appears. The preload runs the two requests
 * side by side instead.
 *
 * crossorigin is required even for a font on our own domain: fonts are
 * fetched in CORS mode, and without the attribute the preloaded file does
 * not match the later request and is downloaded a second time.
 */
function techrato_next_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( TECHRATO_NEXT_URI . '/assets/fonts/vazirmatn.woff2' )
	);
}
add_action( 'wp_head', 'techrato_next_preload_font', 1 );

/**
 * Mark the theme's own script so optimisation plugins leave it alone.
 *
 * Deferring or delaying it until the first tap makes the menu, the search and
 * every other control look dead until the reader happens to touch something
 * unrelated. This is the one file that must run on its own schedule.
 *
 * @param string $tag    The script tag.
 * @param string $handle Script handle.
 * @return string
 */
function techrato_next_protect_script( $tag, $handle ) {
	if ( 'techrato-next' !== $handle ) {
		return $tag;
	}

	return str_replace( ' src=', ' data-no-optimize="1" data-no-defer="1" src=', $tag );
}
add_filter( 'script_loader_tag', 'techrato_next_protect_script', 10, 2 );

add_filter( 'rocket_delay_js_exclusions', 'techrato_next_asset_exclusions' );
add_filter( 'rocket_exclude_js', 'techrato_next_asset_exclusions' );
add_filter( 'litespeed_optimize_js_excludes', 'techrato_next_asset_exclusions' );

/**
 * Shared exclusion list for caching plugins.
 *
 * @param array $items Existing exclusions.
 * @return array
 */
function techrato_next_asset_exclusions( $items ) {
	$items   = is_array( $items ) ? $items : array();
	$items[] = 'themes/techrato-next/assets/js/main.js';

	return $items;
}
