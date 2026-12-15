<?php
/**
 * Techrato Next — theme bootstrap.
 *
 * Built to the TECHRATO 2.0 blueprint. Every module under inc/ owns one
 * concern and is safe to read on its own.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TECHRATO_NEXT_VERSION', '1.7.0' );
define( 'TECHRATO_NEXT_DIR', get_template_directory() );
define( 'TECHRATO_NEXT_URI', get_template_directory_uri() );

require_once TECHRATO_NEXT_DIR . '/inc/tokens.php';
require_once TECHRATO_NEXT_DIR . '/inc/setup.php';
require_once TECHRATO_NEXT_DIR . '/inc/assets.php';
require_once TECHRATO_NEXT_DIR . '/inc/template-tags.php';
require_once TECHRATO_NEXT_DIR . '/inc/http-status.php';
require_once TECHRATO_NEXT_DIR . '/inc/content-types.php';
require_once TECHRATO_NEXT_DIR . '/inc/permalinks.php';
require_once TECHRATO_NEXT_DIR . '/inc/author-identity.php';
require_once TECHRATO_NEXT_DIR . '/inc/sources.php';
require_once TECHRATO_NEXT_DIR . '/inc/corrections.php';
require_once TECHRATO_NEXT_DIR . '/inc/schema.php';
require_once TECHRATO_NEXT_DIR . '/inc/canonical.php';

if ( is_admin() ) {
	require_once TECHRATO_NEXT_DIR . '/inc/type-admin.php';
	require_once TECHRATO_NEXT_DIR . '/inc/author-admin.php';
	require_once TECHRATO_NEXT_DIR . '/inc/editorial-admin.php';
}
