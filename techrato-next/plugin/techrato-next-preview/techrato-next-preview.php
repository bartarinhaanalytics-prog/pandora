<?php
/**
 * Plugin Name: تکراتو نکست — پیش‌نمایش روی /next
 * Description: قالب techrato-next را فقط زیر نشانی /next سرو می‌کند؛ بقیه‌ی سایت با قالب فعلی می‌ماند. یک وردپرس، یک دیتابیس، دو قالب.
 * Version: 1.1.0
 * Author: Techrato
 * Text Domain: techrato-next
 *
 * WordPress has exactly one active theme, so a second one cannot simply be
 * switched on. This swaps the theme for requests that begin with /next and
 * leaves every other request completely alone.
 *
 * Install it like any plugin: Plugins → Add New → Upload. It works just as
 * well dropped into wp-content/mu-plugins/ as a single file, for anyone who
 * would rather it could not be switched off by accident.
 *
 * Either way it is in place in time: WordPress loads plugins before it reads
 * which theme to use, which is the moment this has to act.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The theme folder under wp-content/themes. */
const TK_NEXT_THEME = 'techrato-next';

/** The path the preview answers at, with no slashes. */
const TK_NEXT_PREFIX = 'next';

/**
 * Whether a request address belongs to the preview.
 *
 * Matches /next and anything below it, and nothing else — /nextcloud or
 * /next-year are ordinary pages of the live site.
 *
 * @param string $uri Request address.
 * @return bool
 */
function tk_next_is_preview( $uri ) {
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$path = '/' . ltrim( $path, '/' );

	return (bool) preg_match( '#^/' . TK_NEXT_PREFIX . '(/|$)#', $path );
}

/**
 * The address with the preview segment removed, so WordPress resolves the
 * rest of it exactly as it would on the live site.
 *
 * @param string $uri Request address.
 * @return string
 */
function tk_next_strip_prefix( $uri ) {
	$parts = wp_parse_url( $uri );
	$path  = isset( $parts['path'] ) ? $parts['path'] : '/';

	$path = preg_replace( '#^/' . TK_NEXT_PREFIX . '(/|$)#', '/', $path );
	$path = '' === $path ? '/' : $path;

	return $path . ( isset( $parts['query'] ) && '' !== $parts['query'] ? '?' . $parts['query'] : '' );
}

/**
 * Put the preview segment back into an address the theme generated, so a
 * reader clicking around inside the preview stays inside it.
 *
 * Addresses that are not pages of the site — the dashboard, the REST API,
 * uploads and the login screen — are left exactly as they are.
 *
 * @param string $url An absolute address.
 * @return string
 */
function tk_next_add_prefix( $url ) {
	$parts = wp_parse_url( $url );

	if ( empty( $parts['path'] ) ) {
		$parts['path'] = '/';
	}

	$untouched = array( '/wp-admin', '/wp-login', '/wp-json', '/wp-content', '/wp-includes', '/xmlrpc.php' );

	foreach ( $untouched as $skip ) {
		if ( 0 === strpos( $parts['path'], $skip ) ) {
			return $url;
		}
	}

	// Already carries it.
	if ( preg_match( '#^/' . TK_NEXT_PREFIX . '(/|$)#', $parts['path'] ) ) {
		return $url;
	}

	$parts['path'] = '/' . TK_NEXT_PREFIX . $parts['path'];

	$rebuilt = ( isset( $parts['scheme'] ) ? $parts['scheme'] . '://' : '' )
		. ( isset( $parts['host'] ) ? $parts['host'] : '' )
		. ( isset( $parts['port'] ) ? ':' . $parts['port'] : '' )
		. $parts['path']
		. ( isset( $parts['query'] ) ? '?' . $parts['query'] : '' )
		. ( isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '' );

	return $rebuilt;
}

/**
 * Make the theme's own constants available to code loaded outside it.
 *
 * @return string The theme folder's path, or an empty string when it is gone.
 */
function tk_next_theme_dir() {
	$dir = WP_CONTENT_DIR . '/themes/' . TK_NEXT_THEME;

	if ( ! is_dir( $dir ) ) {
		return '';
	}

	if ( ! defined( 'TECHRATO_NEXT_DIR' ) ) {
		define( 'TECHRATO_NEXT_DIR', $dir );
		define( 'TECHRATO_NEXT_URI', content_url( '/themes/' . TK_NEXT_THEME ) );
	}

	if ( ! defined( 'TECHRATO_NEXT_VERSION' ) ) {
		$theme = wp_get_theme( TK_NEXT_THEME );
		define( 'TECHRATO_NEXT_VERSION', $theme->exists() ? $theme->get( 'Version' ) : '0' );
	}

	return $dir;
}

/**
 * Put the newsroom's own fields in the dashboard.
 *
 * The theme is installed but not active, so WordPress never loads its files in
 * the admin — which left the content type, the source map, the correction
 * ledger and the author profile with nowhere to be filled in. They are loaded
 * here instead, without switching the dashboard over to the new theme.
 *
 * To leave the dashboard exactly as it was, add this to wp-config.php:
 *
 *     define( 'TK_NEXT_EDITORIAL_FIELDS', false );
 */
function tk_next_load_editorial_fields() {
	$enabled = defined( 'TK_NEXT_EDITORIAL_FIELDS' ) ? (bool) TK_NEXT_EDITORIAL_FIELDS : true;

	/**
	 * Whether the theme's editorial fields appear in the dashboard.
	 *
	 * @param bool $enabled Current setting.
	 */
	if ( ! apply_filters( 'tk_next_editorial_fields', $enabled ) ) {
		return;
	}

	// When the theme is the active one it loads these itself.
	if ( get_template() === TK_NEXT_THEME ) {
		return;
	}

	$dir = tk_next_theme_dir();

	if ( ! $dir ) {
		return;
	}

	foreach ( array(
		'/inc/content-types.php',
		'/inc/author-identity.php',
		'/inc/sources.php',
		'/inc/corrections.php',
		'/inc/type-admin.php',
		'/inc/author-admin.php',
		'/inc/editorial-admin.php',
	) as $file ) {
		if ( is_readable( $dir . $file ) ) {
			require_once $dir . $file;
		}
	}
}

/*
 * Everything below only runs for a preview request. On every other request
 * this file costs one string comparison and then does nothing at all.
 */
if ( is_admin() ) {
	// The dashboard keeps the live theme; only the fields come across.
	add_action( 'init', 'tk_next_load_editorial_fields', 1 );
	return;
}

if ( ! isset( $_SERVER['REQUEST_URI'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	return;
}

if ( ! tk_next_is_preview( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	return;
}

// The theme has to actually be there; a missing folder would leave the site
// with no templates at all.
if ( ! tk_next_theme_dir() ) {
	return;
}

define( 'TK_NEXT_PREVIEWING', true );

// WordPress reads the request from here, so the segment comes off before it
// decides what was asked for.
$_SERVER['REQUEST_URI'] = tk_next_strip_prefix( wp_unslash( $_SERVER['REQUEST_URI'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

/**
 * Serve the preview theme instead of the live one.
 */
add_filter( 'pre_option_template', static function () {
	return TK_NEXT_THEME;
} );

add_filter( 'pre_option_stylesheet', static function () {
	return TK_NEXT_THEME;
} );

/**
 * WordPress thinks the request was for the address without the segment, so
 * its canonical redirect would bounce the reader straight back out of the
 * preview and into the live theme.
 */
add_filter( 'redirect_canonical', '__return_false' );

/**
 * Links the theme generates keep the reader inside the preview.
 *
 * @param string $url Generated address.
 * @return string
 */
add_filter( 'home_url', 'tk_next_add_prefix' );

/**
 * A second copy of the whole site must not compete with the real one in
 * search. This is not a nicety: without it the preview is duplicate content
 * of every page it mirrors.
 */
add_action( 'wp_head', static function () {
	echo '<meta name="robots" content="noindex,nofollow">' . "\n";
}, 0 );

add_filter( 'wp_robots', static function ( $robots ) {
	$robots['noindex']  = true;
	$robots['nofollow'] = true;
	unset( $robots['max-image-preview'] );

	return $robots;
} );

/**
 * Keep the preview out of the sitemap for the same reason.
 */
add_filter( 'wp_sitemaps_enabled', static function ( $enabled ) {
	return defined( 'TK_NEXT_PREVIEWING' ) ? false : $enabled;
} );
