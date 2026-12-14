<?php
/**
 * One canonical address per public page.
 *
 * WordPress prints a canonical on single posts and nothing anywhere else, so
 * an archive or the home page says nothing about which address it is. This
 * replaces that with one rule applied everywhere, which is also the only way
 * the canonical and the structured data can be guaranteed to agree.
 *
 * Page two of an archive is canonical to page two. Pointing every page of a
 * series at page one tells search engines that the posts on later pages do not
 * belong anywhere, which is the opposite of what a newsroom wants.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Its own single-post output is replaced by the one below.
remove_action( 'wp_head', 'rel_canonical' );

/**
 * The address this page should be known by.
 *
 * @return string Empty when the page should not claim one.
 */
function techrato_next_canonical_url() {
	/*
	 * The preview at /next mirrors the live site. Every page of it is already
	 * noindex, and a canonical pointing into the preview would be a second
	 * claim on content that belongs to the real address.
	 */
	if ( defined( 'TK_NEXT_PREVIEWING' ) ) {
		return '';
	}

	// A search result or a 404 is not a thing with an address worth keeping.
	if ( is_404() || is_search() ) {
		return '';
	}

	$url   = '';
	$paged = max( 1, (int) get_query_var( 'paged' ) );

	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$url = get_permalink( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_singular() ) {
		$url = get_permalink( (int) get_queried_object_id() );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$url  = $term instanceof WP_Term ? get_term_link( $term ) : '';
	} elseif ( is_author() ) {
		$url = get_author_posts_url( (int) get_queried_object_id() );
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_query_var( 'post_type' ) );
	}

	if ( ! $url || is_wp_error( $url ) ) {
		return '';
	}

	// Later pages are canonical to themselves.
	if ( $paged > 1 && ! is_singular() ) {
		$url = trailingslashit( $url ) . 'page/' . $paged . '/';
	}

	/**
	 * Lets a site correct an address the theme could not work out.
	 *
	 * @param string $url The canonical address.
	 */
	return (string) apply_filters( 'techrato_next_canonical_url', $url );
}

/**
 * Print it.
 */
function techrato_next_canonical_output() {
	if ( techrato_next_seo_handled_by_plugin() ) {
		return;
	}

	$url = techrato_next_canonical_url();

	if ( ! $url ) {
		return;
	}

	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
}
add_action( 'wp_head', 'techrato_next_canonical_output', 5 );
