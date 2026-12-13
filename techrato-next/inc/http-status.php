<?php
/**
 * Honest HTTP status codes.
 *
 * The blueprint forbids soft 404s: a page that is gone must say so with a real
 * status, because a 200 on an empty page teaches search engines that the site
 * answers for addresses it has nothing for.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A listing that matched nothing is still a 200 — it is a real page that
 * happens to be empty — but a single post that is gone for good answers 410.
 *
 * Content is marked gone by giving it the `tk_gone` meta, which the editorial
 * side sets when something is retracted rather than deleted. The page stays
 * readable with its explanation; only the status changes.
 */
function techrato_next_gone_status() {
	if ( ! is_singular() ) {
		return;
	}

	$id = get_queried_object_id();

	if ( ! $id || ! get_post_meta( $id, 'tk_gone', true ) ) {
		return;
	}

	status_header( 410 );
	nocache_headers();
}
add_action( 'template_redirect', 'techrato_next_gone_status' );

/**
 * Pagination past the end is a 404, not an empty page with a 200.
 */
function techrato_next_overrun_is_404() {
	if ( is_singular() || is_404() ) {
		return;
	}

	$paged = max( 1, (int) get_query_var( 'paged' ) );

	if ( $paged < 2 || have_posts() ) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'techrato_next_overrun_is_404' );

/**
 * Private surfaces must never be stored by a shared cache.
 *
 * A personal feed or a saved list that leaks into a CDN's public copy is the
 * worst failure in the blueprint's threat model, so the header is set here
 * rather than left to a plugin's configuration.
 */
function techrato_next_private_no_store() {
	if ( ! is_user_logged_in() ) {
		return;
	}

	if ( ! headers_sent() ) {
		header( 'Cache-Control: private, no-store, max-age=0' );
	}
}
add_action( 'template_redirect', 'techrato_next_private_no_store', 20 );
