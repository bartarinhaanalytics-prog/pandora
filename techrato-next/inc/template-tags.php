<?php
/**
 * Small helpers shared by the templates.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The site's name, as a logo when one is set and as text when it is not.
 */
function techrato_next_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	printf(
		'<a class="tk-brand" href="%1$s" rel="home"><span class="tk-brand__mark" aria-hidden="true">T</span><span class="tk-brand__name">%2$s</span></a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * How long ago something was published, in words.
 *
 * @param int|null $post_id Post to describe.
 * @return string
 */
function techrato_next_time_ago( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$from    = (int) get_post_time( 'U', true, $post_id );
	$to      = (int) current_time( 'timestamp', true );
	$diff    = max( 0, $to - $from );

	if ( $diff < MINUTE_IN_SECONDS ) {
		return __( 'همین حالا', 'techrato-next' );
	}

	if ( $diff > WEEK_IN_SECONDS ) {
		return get_the_date( '', $post_id );
	}

	/* translators: %s: a length of time, e.g. "۲ ساعت" */
	return sprintf( __( '%s پیش', 'techrato-next' ), human_time_diff( $from, $to ) );
}

/**
 * A machine-readable timestamp next to a human one.
 *
 * @param int|null $post_id Post to describe.
 */
function techrato_next_published( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	printf(
		'<time class="tk-time" datetime="%1$s">%2$s</time>',
		esc_attr( get_post_time( DATE_W3C, true, $post_id ) ),
		esc_html( techrato_next_time_ago( $post_id ) )
	);
}

/**
 * A picture in the shape the surface asks for, with its box reserved.
 *
 * Width and height always go on the tag: a picture that arrives late and
 * pushes the text down is the single commonest cause of a bad layout score.
 *
 * @param string   $size    Registered image size.
 * @param int|null $post_id Post to take the picture from.
 * @return string
 */
function techrato_next_thumb( $size = 'tk-16x9', $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array(
			'loading'  => 'lazy',
			'decoding' => 'async',
			'alt'      => '',
		) );
	}

	return sprintf(
		'<img class="tk-thumb tk-thumb--empty" src="%s" alt="" width="1600" height="900" loading="lazy" decoding="async">',
		esc_url( TECHRATO_NEXT_URI . '/assets/images/placeholder.svg' )
	);
}

/**
 * The one category a post is filed under first, for the eyebrow on a card.
 *
 * @param int|null $post_id Post to look at.
 * @return WP_Term|null
 */
function techrato_next_primary_term( $post_id = null ) {
	$terms = get_the_category( $post_id ? $post_id : get_the_ID() );

	return ! empty( $terms[0] ) ? $terms[0] : null;
}

/**
 * Shared empty state, so every list says the same thing the same way.
 *
 * @param string $text What is missing.
 */
function techrato_next_empty_state( $text = '' ) {
	$text = $text ? $text : __( 'فعلاً چیزی برای نمایش نیست.', 'techrato-next' );

	printf(
		'<p class="tk-empty" role="status">%s</p>',
		esc_html( $text )
	);
}

/**
 * The content type, as a badge.
 *
 * News is the newsroom's default and saying so on every card adds noise, so
 * the badge appears only when a piece is something other than a plain report.
 *
 * @param int|null $post_id Post to label.
 */
function techrato_next_type_badge( $post_id = null ) {
	if ( ! function_exists( 'techrato_next_post_type_key' ) ) {
		return;
	}

	$key = techrato_next_post_type_key( $post_id );

	if ( 'news' === $key ) {
		return;
	}

	$type = techrato_next_type( $key );

	if ( ! $type ) {
		return;
	}

	printf(
		'<span class="tk-type tk-type--%1$s">%2$s</span>',
		esc_attr( $key ),
		esc_html( $type['label'] )
	);
}

/**
 * Where "more posts" goes.
 *
 * The posts page when the site has one, the home page otherwise — never a
 * category picked at random, which tells the reader the box was about that
 * category when it was not.
 *
 * @return string
 */
function techrato_next_posts_url() {
	$page = (int) get_option( 'page_for_posts' );

	if ( $page && 'publish' === get_post_status( $page ) ) {
		return (string) get_permalink( $page );
	}

	return home_url( '/' );
}
