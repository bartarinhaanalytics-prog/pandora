<?php
/**
 * Type-aware addresses, and a registry so an old address never dies.
 *
 * The blueprint gives each kind of content its own URL prefix. On a site that
 * already has hundreds of thousands of published addresses, switching those on
 * is a migration with a redirect plan behind it — not something a theme should
 * do the moment it is activated. So the behaviour ships complete but off, and
 * is opened with a filter when the newsroom is ready:
 *
 *     add_filter( 'techrato_next_type_urls', '__return_true' );
 *
 * Whatever the switch is set to, every address a post has ever answered at is
 * remembered and redirected, so turning it on — or back off — costs no links.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TECHRATO_NEXT_OLD_PATH_KEY = '_tk_old_path';

/**
 * Whether addresses carry their content type.
 *
 * @return bool
 */
function techrato_next_type_urls_enabled() {
	// The preview already owns the shape of the address; adding a second
	// prefix on top of /next would only confuse both.
	if ( defined( 'TK_NEXT_PREVIEWING' ) ) {
		return false;
	}

	return (bool) apply_filters( 'techrato_next_type_urls', false );
}

/**
 * The URL segment a type lives under.
 *
 * @param string $key Type key.
 * @return string
 */
function techrato_next_type_prefix( $key ) {
	$type = techrato_next_type( $key );

	return $type && ! empty( $type['prefix'] ) ? $type['prefix'] : 'news';
}

/**
 * Give every type's prefix a rule, so /insight/some-post/ resolves.
 */
function techrato_next_type_rewrites() {
	if ( ! techrato_next_type_urls_enabled() ) {
		return;
	}

	foreach ( techrato_next_content_types() as $type ) {
		$prefix = preg_quote( $type['prefix'], '#' );

		add_rewrite_rule(
			'^' . $prefix . '/([^/]+)/?$',
			'index.php?name=$matches[1]',
			'top'
		);

		// Comment paging and feeds on the same address.
		add_rewrite_rule(
			'^' . $prefix . '/([^/]+)/comment-page-([0-9]{1,})/?$',
			'index.php?name=$matches[1]&cpage=$matches[2]',
			'top'
		);
	}
}
add_action( 'init', 'techrato_next_type_rewrites', 10 );

/**
 * Build a post's address from its type.
 *
 * @param string  $permalink The address WordPress built.
 * @param WP_Post $post      The post.
 * @return string
 */
function techrato_next_type_permalink( $permalink, $post ) {
	if ( ! techrato_next_type_urls_enabled() ) {
		return $permalink;
	}

	if ( ! $post instanceof WP_Post || 'post' !== $post->post_type ) {
		return $permalink;
	}

	// A draft has no settled slug yet; leave WordPress's preview link alone.
	if ( in_array( $post->post_status, array( 'draft', 'pending', 'auto-draft' ), true ) ) {
		return $permalink;
	}

	$prefix = techrato_next_type_prefix( techrato_next_post_type_key( $post->ID ) );

	return home_url( user_trailingslashit( $prefix . '/' . $post->post_name ) );
}
add_filter( 'post_link', 'techrato_next_type_permalink', 10, 2 );

/**
 * The path part of an address, normalised for comparison.
 *
 * @param string $url Absolute or relative address.
 * @return string Leading and trailing slash, no host, no query.
 */
function techrato_next_path( $url ) {
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

	// A site in a subfolder: compare the part below it.
	if ( '/' !== $home && 0 === strpos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) - 1 );
	}

	return '/' . trim( $path, '/' ) . '/';
}

/**
 * Remember an address a post used to answer at.
 *
 * @param int    $post_id Post.
 * @param string $path    Normalised path.
 */
function techrato_next_remember_path( $post_id, $path ) {
	$path = techrato_next_path( $path );

	if ( '//' === $path || '/' === $path ) {
		return;
	}

	// Its current address is not an old one.
	if ( techrato_next_path( get_permalink( $post_id ) ) === $path ) {
		return;
	}

	$known = get_post_meta( $post_id, TECHRATO_NEXT_OLD_PATH_KEY, false );

	if ( in_array( $path, (array) $known, true ) ) {
		return;
	}

	add_post_meta( $post_id, TECHRATO_NEXT_OLD_PATH_KEY, $path );
}

/**
 * Catch the address a post is leaving behind.
 *
 * Fires before the change is written, which is the only moment the previous
 * slug and type are both still available.
 *
 * @param int     $post_id Post being updated.
 * @param WP_Post $after   Incoming post.
 * @param WP_Post $before  Stored post.
 */
function techrato_next_capture_old_path( $post_id, $after, $before ) {
	if ( 'post' !== $before->post_type || 'publish' !== $before->post_status ) {
		return;
	}

	if ( $before->post_name === $after->post_name ) {
		return;
	}

	techrato_next_remember_path( $post_id, get_permalink( $before ) );
}
add_action( 'post_updated', 'techrato_next_capture_old_path', 10, 3 );

/**
 * Catch the address a post leaves behind when its *type* changes.
 *
 * @param int    $post_id  Post.
 * @param array  $terms    Unused.
 * @param array  $tt_ids   Unused.
 * @param string $taxonomy Taxonomy being set.
 * @param bool   $append   Whether terms were added rather than replaced.
 * @param array  $old_ids  Term taxonomy ids before the change.
 */
function techrato_next_capture_type_change( $post_id, $terms, $tt_ids, $taxonomy, $append, $old_ids ) {
	if ( TECHRATO_NEXT_TYPE_TAX !== $taxonomy || ! techrato_next_type_urls_enabled() ) {
		return;
	}

	if ( 'publish' !== get_post_status( $post_id ) ) {
		return;
	}

	$old_ids = array_map( 'intval', (array) $old_ids );
	$new_ids = array_map( 'intval', (array) $tt_ids );

	if ( $old_ids === $new_ids || empty( $old_ids ) ) {
		return;
	}

	$old_term = get_term_by( 'term_taxonomy_id', $old_ids[0], TECHRATO_NEXT_TYPE_TAX );

	if ( ! $old_term instanceof WP_Term ) {
		return;
	}

	$post = get_post( $post_id );

	if ( ! $post ) {
		return;
	}

	$old_path = '/' . techrato_next_type_prefix( $old_term->slug ) . '/' . $post->post_name . '/';

	techrato_next_remember_path( $post_id, $old_path );
}
add_action( 'set_object_terms', 'techrato_next_capture_type_change', 10, 6 );

/**
 * Send a reader who arrived at a retired address to the live one.
 *
 * Only runs on a request that already failed, so the lookup costs nothing on
 * a page that exists.
 */
function techrato_next_redirect_old_path() {
	if ( ! is_404() || is_admin() ) {
		return;
	}

	$path = techrato_next_path( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( '/' === $path ) {
		return;
	}

	$found = get_posts( array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 1,
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => TECHRATO_NEXT_OLD_PATH_KEY,
				'value'   => $path,
				'compare' => '=',
			),
		),
	) );

	if ( empty( $found ) ) {
		return;
	}

	$target = get_permalink( $found[0] );

	if ( ! $target || techrato_next_path( $target ) === $path ) {
		return;
	}

	wp_safe_redirect( $target, 301 );
	exit;
}
add_action( 'template_redirect', 'techrato_next_redirect_old_path', 5 );

/**
 * Rewrite rules only exist once they are written; flushing on every load is a
 * well-known way to make a site slow, so it happens when the rules change.
 */
function techrato_next_maybe_flush_rules() {
	/*
	 * Never while previewing at /next. Flushing rewrites every rule on the
	 * site from whatever is registered in this request — and in a preview the
	 * live theme is not loaded, so its own rules would simply vanish and take
	 * the real site's addresses with them.
	 */
	if ( defined( 'TK_NEXT_PREVIEWING' ) ) {
		return;
	}

	$state = techrato_next_type_urls_enabled() ? '1' : '0';
	$state .= ':' . md5( implode( '|', wp_list_pluck( techrato_next_content_types(), 'prefix' ) ) );

	if ( get_option( 'techrato_next_rewrite_state' ) === $state ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'techrato_next_rewrite_state', $state, false );
}
add_action( 'wp_loaded', 'techrato_next_maybe_flush_rules' );
