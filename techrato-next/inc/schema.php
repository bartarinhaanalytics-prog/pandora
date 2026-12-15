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
		techrato_next_schema_website(),
		techrato_next_schema_publisher(),
	);
}

/**
 * The site itself. The author page already referred to this node, so it has to
 * exist: a graph that points at an @id nothing defines is a dangling claim.
 *
 * @return array<string, mixed>
 */
function techrato_next_schema_website() {
	return array(
		'@type'     => 'WebSite',
		'@id'       => home_url( '/#website' ),
		'url'       => home_url( '/' ),
		'name'      => get_bloginfo( 'name' ),
		'publisher' => array( '@id' => home_url( '/#organization' ) ),
	);
}

/**
 * A picture in the three shapes the blueprint asks for.
 *
 * Discover wants at least 1200px on the long edge; the landscape crop is cut
 * to 1600×900 and the other two follow. Only crops that actually exist are
 * listed — claiming an image size that was never generated is worse than
 * listing one.
 *
 * @param int $post_id Post.
 * @return array<int, string>
 */
function techrato_next_schema_images( $post_id ) {
	$id = get_post_thumbnail_id( $post_id );

	if ( ! $id ) {
		return array();
	}

	$urls = array();

	foreach ( array( 'tk-16x9', 'tk-4x3', 'tk-1x1' ) as $size ) {
		$src = wp_get_attachment_image_src( $id, $size );

		if ( ! empty( $src[0] ) ) {
			$urls[] = $src[0];
		}
	}

	return array_values( array_unique( $urls ) );
}

/**
 * The schema.org type a piece is described as, taken from its content type so
 * the two can never drift apart.
 *
 * @param int $post_id Post.
 * @return string
 */
function techrato_next_schema_type( $post_id ) {
	$type = techrato_next_type( techrato_next_post_type_key( $post_id ) );

	return $type && ! empty( $type['schema'] ) ? $type['schema'] : 'Article';
}

/**
 * The graph for one article.
 *
 * @return array<int, array<string, mixed>>|null
 */
function techrato_next_schema_article() {
	$post_id = (int) get_queried_object_id();

	if ( ! $post_id ) {
		return null;
	}

	$permalink = get_permalink( $post_id );
	$byline    = techrato_next_byline( $post_id );

	$article = array(
		'@type'            => techrato_next_schema_type( $post_id ),
		'@id'              => $permalink . '#article',
		'mainEntityOfPage' => array( '@id' => $permalink ),
		'url'              => $permalink,
		'headline'         => get_the_title( $post_id ),
		'datePublished'    => get_post_time( DATE_W3C, true, $post_id ),
		'dateModified'     => get_post_modified_time( DATE_W3C, true, $post_id ),
		'publisher'        => array( '@id' => home_url( '/#organization' ) ),
		'isPartOf'         => array( '@id' => home_url( '/#website' ) ),
	);

	$excerpt = get_the_excerpt( $post_id );

	if ( $excerpt ) {
		$article['description'] = wp_strip_all_tags( $excerpt );
	}

	$images = techrato_next_schema_images( $post_id );

	if ( $images ) {
		$article['image'] = $images;
	}

	/*
	 * The byline is the one the page shows. A piece published under the
	 * newsroom's name says so here too, rather than naming a person the reader
	 * was never shown.
	 */
	$person = null;

	if ( $byline['is_org'] ) {
		$article['author'] = array( '@id' => home_url( '/#organization' ) );
	} else {
		$person = techrato_next_schema_person( (int) get_post_field( 'post_author', $post_id ) );

		$article['author'] = $person
			? array( '@id' => $person['@id'] )
			: array( '@type' => 'Person', 'name' => $byline['name'] );
	}

	// Sources the desk published; the restricted ones stay out, as everywhere.
	$citations = array();

	foreach ( techrato_next_sources( $post_id ) as $source ) {
		$citation = array( '@type' => 'CreativeWork', 'name' => $source['title'] );

		if ( $source['url'] ) {
			$citation['url'] = $source['url'];
		}

		if ( $source['publisher'] ) {
			$citation['publisher'] = array( '@type' => 'Organization', 'name' => $source['publisher'] );
		}

		$citations[] = $citation;
	}

	if ( $citations ) {
		$article['citation'] = $citations;
	}

	// A correction the reader was told about is part of the record.
	$corrections = array();

	foreach ( techrato_next_corrections( $post_id ) as $entry ) {
		$corrections[] = array(
			'@type' => 'CorrectionComment',
			'text'  => $entry['note'],
			'datePublished' => gmdate( DATE_W3C, strtotime( $entry['at'] ) ),
		);
	}

	if ( $corrections ) {
		$article['correction'] = $corrections;
	}

	$graph = array( $article, techrato_next_schema_website(), techrato_next_schema_publisher() );

	if ( $person ) {
		$graph[] = $person;
	}

	return $graph;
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

	if ( is_singular( 'post' ) ) {
		return techrato_next_schema_article();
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
