<?php
/**
 * The source map: what a claim rests on.
 *
 * The blueprint asks that every checkable claim carry its source, when it was
 * seen, an archived copy where that is allowed, and how confident the desk is.
 * A source that has not been published stays out of the public list and is
 * visible only to the people who can edit the piece.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TECHRATO_NEXT_SOURCES_KEY = '_tk_sources';

/**
 * How sure the desk is about a source.
 *
 * @return array<string, string>
 */
function techrato_next_confidence_levels() {
	return array(
		'confirmed' => __( 'تأیید شده', 'techrato-next' ),
		'likely'    => __( 'محتمل', 'techrato-next' ),
		'claim'     => __( 'ادعای نقل‌شده', 'techrato-next' ),
	);
}

/**
 * Clean one source record into the shape the rest of the theme expects.
 *
 * @param array $raw A record as stored or submitted.
 * @return array<string, mixed>|null Null when there is nothing usable in it.
 */
function techrato_next_clean_source( $raw ) {
	$raw = is_array( $raw ) ? $raw : array();

	$source = array(
		'title'       => sanitize_text_field( (string) ( $raw['title'] ?? '' ) ),
		'url'         => esc_url_raw( (string) ( $raw['url'] ?? '' ) ),
		'publisher'   => sanitize_text_field( (string) ( $raw['publisher'] ?? '' ) ),
		'archive_url' => esc_url_raw( (string) ( $raw['archive_url'] ?? '' ) ),
		'observed_at' => sanitize_text_field( (string) ( $raw['observed_at'] ?? '' ) ),
		'confidence'  => sanitize_key( (string) ( $raw['confidence'] ?? 'confirmed' ) ),
		'restricted'  => ! empty( $raw['restricted'] ),
	);

	if ( ! isset( techrato_next_confidence_levels()[ $source['confidence'] ] ) ) {
		$source['confidence'] = 'confirmed';
	}

	// A record with neither a name nor an address says nothing.
	if ( '' === $source['title'] && '' === $source['url'] ) {
		return null;
	}

	// An unnamed source still needs a label a reader can read.
	if ( '' === $source['title'] ) {
		$host = wp_parse_url( $source['url'], PHP_URL_HOST );
		$source['title'] = $host ? $host : $source['url'];
	}

	return $source;
}

/**
 * The sources attached to a piece.
 *
 * @param int|null $post_id Post.
 * @param bool     $public_only Leave out the records the desk marked restricted.
 * @return array<int, array<string, mixed>>
 */
function techrato_next_sources( $post_id = null, $public_only = true ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$stored  = get_post_meta( $post_id, TECHRATO_NEXT_SOURCES_KEY, true );
	$out     = array();

	foreach ( (array) $stored as $raw ) {
		$source = techrato_next_clean_source( $raw );

		if ( ! $source ) {
			continue;
		}

		if ( $public_only && $source['restricted'] ) {
			continue;
		}

		$out[] = $source;
	}

	return $out;
}

/**
 * Store a set of sources, dropping anything empty.
 *
 * @param int   $post_id Post.
 * @param array $records Submitted records.
 */
function techrato_next_save_sources( $post_id, $records ) {
	$clean = array();

	foreach ( (array) $records as $raw ) {
		$source = techrato_next_clean_source( $raw );

		if ( $source ) {
			$clean[] = $source;
		}
	}

	if ( empty( $clean ) ) {
		delete_post_meta( $post_id, TECHRATO_NEXT_SOURCES_KEY );
		return;
	}

	update_post_meta( $post_id, TECHRATO_NEXT_SOURCES_KEY, $clean );
}

/**
 * A source's date, written the way a reader reads dates here.
 *
 * @param string $iso Stored date.
 * @return string Empty when there is no usable date.
 */
function techrato_next_source_date( $iso ) {
	$iso = trim( (string) $iso );

	if ( '' === $iso ) {
		return '';
	}

	$time = strtotime( $iso );

	return $time ? date_i18n( get_option( 'date_format' ), $time ) : '';
}

/**
 * Which types of content must show their sources.
 *
 * Every type that makes a checkable claim does; a visual essay or a question
 * does not, and demanding one there would only produce decorative links.
 *
 * @param string $type_key Content type.
 * @return bool
 */
function techrato_next_type_needs_sources( $type_key ) {
	$type = function_exists( 'techrato_next_type' ) ? techrato_next_type( $type_key ) : null;

	if ( ! $type ) {
		return false;
	}

	$blocks = isset( $type['blocks'] ) ? (array) $type['blocks'] : array();

	return in_array( 'source', $blocks, true )
		|| in_array( 'citations', $blocks, true )
		|| in_array( 'evidence', $blocks, true );
}
