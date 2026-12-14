<?php
/**
 * The correction ledger.
 *
 * The blueprint sets three weights, and they are not the same act:
 *
 *   typo        a wording or spelling fix; a timestamp is enough.
 *   substantive the meaning changed; the reader is told, in public.
 *   retraction  the piece no longer stands. The page stays, with a clear
 *               explanation, and is never quietly redirected somewhere else.
 *
 * The public note and the internal one are separate fields on purpose: the
 * desk needs to record what actually happened without publishing a postmortem.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TECHRATO_NEXT_CORRECTIONS_KEY = '_tk_corrections';

/**
 * The three weights of correction.
 *
 * `public_note` marks the ones a reader must be told about.
 *
 * @return array<string, array<string, mixed>>
 */
function techrato_next_correction_kinds() {
	return array(
		'typo' => array(
			'label'       => __( 'اصلاح جزئی', 'techrato-next' ),
			'help'        => __( 'نگارش یا تایپ. معنای مطلب عوض نشده.', 'techrato-next' ),
			'public_note' => false,
		),
		'substantive' => array(
			'label'       => __( 'اصلاح معنایی', 'techrato-next' ),
			'help'        => __( 'چیزی که خوانده می‌شد عوض شده. یادداشت عمومی الزامی است.', 'techrato-next' ),
			'public_note' => true,
		),
		'retraction' => array(
			'label'       => __( 'پس‌گرفتن مطلب', 'techrato-next' ),
			'help'        => __( 'مطلب دیگر معتبر نیست. صفحه می‌ماند و دلیل روشن نوشته می‌شود.', 'techrato-next' ),
			'public_note' => true,
		),
	);
}

/**
 * Clean one ledger entry.
 *
 * @param array $raw Entry as stored or submitted.
 * @return array<string, mixed>|null Null when the entry carries nothing.
 */
function techrato_next_clean_correction( $raw ) {
	$raw   = is_array( $raw ) ? $raw : array();
	$kinds = techrato_next_correction_kinds();

	$kind = sanitize_key( (string) ( $raw['kind'] ?? 'typo' ) );

	if ( ! isset( $kinds[ $kind ] ) ) {
		$kind = 'typo';
	}

	$entry = array(
		'kind'     => $kind,
		'at'       => sanitize_text_field( (string) ( $raw['at'] ?? '' ) ),
		'note'     => sanitize_textarea_field( (string) ( $raw['note'] ?? '' ) ),
		'internal' => sanitize_textarea_field( (string) ( $raw['internal'] ?? '' ) ),
	);

	// An entry with no time and nothing written is not a record of anything.
	if ( '' === $entry['at'] && '' === $entry['note'] && '' === $entry['internal'] ) {
		return null;
	}

	if ( '' === $entry['at'] ) {
		$entry['at'] = current_time( 'mysql', true );
	}

	return $entry;
}

/**
 * The ledger for a piece, oldest first.
 *
 * @param int|null $post_id Post.
 * @param bool     $public_only Leave out entries a reader is not shown.
 * @return array<int, array<string, mixed>>
 */
function techrato_next_corrections( $post_id = null, $public_only = true ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$stored  = get_post_meta( $post_id, TECHRATO_NEXT_CORRECTIONS_KEY, true );
	$kinds   = techrato_next_correction_kinds();
	$out     = array();

	foreach ( (array) $stored as $raw ) {
		$entry = techrato_next_clean_correction( $raw );

		if ( ! $entry ) {
			continue;
		}

		if ( $public_only ) {
			// A quiet fix is logged but not announced; anything that changed
			// the meaning is, and it needs words to show.
			if ( ! $kinds[ $entry['kind'] ]['public_note'] ) {
				continue;
			}

			if ( '' === $entry['note'] ) {
				continue;
			}

			unset( $entry['internal'] );
		}

		$out[] = $entry;
	}

	usort( $out, static function ( $a, $b ) {
		return strcmp( $a['at'], $b['at'] );
	} );

	return $out;
}

/**
 * Store a ledger.
 *
 * @param int   $post_id Post.
 * @param array $records Submitted entries.
 */
function techrato_next_save_corrections( $post_id, $records ) {
	$clean = array();

	foreach ( (array) $records as $raw ) {
		$entry = techrato_next_clean_correction( $raw );

		if ( $entry ) {
			$clean[] = $entry;
		}
	}

	if ( empty( $clean ) ) {
		delete_post_meta( $post_id, TECHRATO_NEXT_CORRECTIONS_KEY );
		return;
	}

	update_post_meta( $post_id, TECHRATO_NEXT_CORRECTIONS_KEY, $clean );
}

/**
 * Whether a piece has been withdrawn.
 *
 * @param int|null $post_id Post.
 * @return bool
 */
function techrato_next_is_retracted( $post_id = null ) {
	foreach ( techrato_next_corrections( $post_id, false ) as $entry ) {
		if ( 'retraction' === $entry['kind'] ) {
			return true;
		}
	}

	return false;
}

/**
 * The note shown at the top of a withdrawn piece.
 *
 * @param int|null $post_id Post.
 * @return string
 */
function techrato_next_retraction_note( $post_id = null ) {
	foreach ( array_reverse( techrato_next_corrections( $post_id, false ) ) as $entry ) {
		if ( 'retraction' === $entry['kind'] && '' !== $entry['note'] ) {
			return $entry['note'];
		}
	}

	return '';
}
