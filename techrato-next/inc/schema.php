<?php
/**
 * Structured data, as a registry with one owner per template.
 *
 * The blueprint asks for a schema registry that can be tested rather than a
 * scattering of head hooks, so every template's graph is a named builder here
 * and the output is one JSON-LD block per page.
 *
 * Nothing in this file claims a rich result. Accurate, visible, page-matching
 * data is what can be controlled; whether Google shows anything for it is not.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin is already describing this page.
 *
 * Two descriptions of the same page disagree sooner or later, and the plugin
 * is the one the newsroom configured, so the theme stands down.
 *
 * @return bool
 */
function techrato_next_seo_handled_by_plugin() {
	$handled = defined( 'WPSEO_VERSION' )                 // Yoast.
		|| class_exists( 'RankMath' )                      // Rank Math.
		|| defined( 'AIOSEO_VERSION' )                     // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )                   // SEOPress.
		|| class_exists( 'The_SEO_Framework\\Load' )       // The SEO Framework.
		|| defined( 'SLIM_SEO_VERSION' );                  // Slim SEO.

	/**
	 * Lets a site force the theme's own output on or off.
	 *
	 * @param bool $handled Whether a plugin owns structured data.
	 */
	return (bool) apply_filters( 'techrato_next_seo_handled_by_plugin', $handled );
}

/**
 * The organisation every graph hangs off.
 *
 * @return array<string, mixed>
 */
function techrato_next_schema_publisher() {
	return array(
		'@type' => 'NewsMediaOrganization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
}

/**
 * A Person node for an author.
 *
 * @param int $user_id Author.
 * @return array<string, mixed>|null
 */
function techrato_next_schema_person( $user_id ) {
	$author = techrato_next_author( $user_id );

	if ( ! $author ) {
		return null;
	}

	$person = array(
		'@type' => 'Person',
		'@id'   => $author['url'] . '#person',
		'name'  => $author['name'],
		'url'   => $author['url'],
	);

	if ( $author['bio'] ) {
		$person['description'] = $author['bio'];
	}

	if ( $author['avatar'] ) {
		$person['image'] = $author['avatar'];
	}

	if ( $author['tk_role_title'] ) {
		$person['jobTitle'] = $author['tk_role_title'];
	}

	if ( ! empty( $author['tk_expertise'] ) ) {
		$person['knowsAbout'] = $author['tk_expertise'];
	}

	// Only addresses that actually resolve belong in sameAs.
	$same = array();
	foreach ( array_merge( (array) $author['tk_identity_links'], array( $author['website'] ) ) as $link ) {
		$link = esc_url_raw( (string) $link );
		if ( $link ) {
			$same[] = $link;
		}
	}

	if ( $same ) {
		$person['sameAs'] = array_values( array_unique( $same ) );
	}

	return $person;
}

/**
 * The graph for an author archive.
 *
 * @return array<int, array<string, mixed>>|null
 */
function techrato_next_schema_author_page() {
	$user_id = (int) get_queried_object_id();
	$person  = techrato_next_schema_person( $user_id );

	if ( ! $person ) {
		return null;
	}

	return array(
		array(
			'@type'         => 'ProfilePage',
			'@id'           => get_author_posts_url( $user_id ) . '#profile',
			'url'           => get_author_posts_url( $user_id ),
			'mainEntity'    => array( '@id' => $person['@id'] ),
			'isPartOf'      => array( '@id' => home_url( '/#website' ) ),
		),
		$person,
		techrato_next_schema_publisher(),
	);
}

/**
 * Pick the builder this request needs.
 *
 * @return array<int, array<string, mixed>>|null
 */
function techrato_next_schema_graph() {
	if ( is_author() ) {
		return techrato_next_schema_author_page();
	}

	return null;
}

/**
 * Print the page's structured data.
 */
function techrato_next_schema_output() {
	if ( techrato_next_seo_handled_by_plugin() ) {
		return;
	}

	$graph = techrato_next_schema_graph();

	if ( empty( $graph ) ) {
		return;
	}

	$document = array(
		'@context' => 'https://schema.org',
		'@graph'   => array_values( array_filter( $graph ) ),
	);

	echo "\n" . '<script type="application/ld+json">'
		. wp_json_encode( $document, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
}
add_action( 'wp_head', 'techrato_next_schema_output', 20 );

/**
 * A profile with nothing on it stays out of search until it says something.
 */
function techrato_next_thin_profile_noindex() {
	if ( ! is_author() || techrato_next_seo_handled_by_plugin() ) {
		return;
	}

	if ( techrato_next_author_is_complete( (int) get_queried_object_id() ) ) {
		return;
	}

	echo '<meta name="robots" content="noindex,follow">' . "\n";
}
add_action( 'wp_head', 'techrato_next_thin_profile_noindex', 1 );
