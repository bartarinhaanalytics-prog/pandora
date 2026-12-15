<?php
/**
 * Choosing a content type in the editor.
 *
 * A piece is one kind of thing. WordPress's default box for a hierarchical
 * taxonomy offers checkboxes, which invites a post that is both a review and a
 * guide and belongs to neither workflow — so the box is replaced with a single
 * choice, and the choice is enforced on save rather than only in the markup.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Swap the default term box for a single-choice one.
 */
function techrato_next_type_meta_box() {
	remove_meta_box( 'tagsdiv-' . TECHRATO_NEXT_TYPE_TAX, 'post', 'side' );
	remove_meta_box( TECHRATO_NEXT_TYPE_TAX . 'div', 'post', 'side' );

	add_meta_box(
		'techrato-next-type',
		__( 'نوع محتوا', 'techrato-next' ),
		'techrato_next_type_meta_box_render',
		'post',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'techrato_next_type_meta_box', 20 );

/**
 * The picker itself.
 *
 * @param WP_Post $post Post being edited.
 */
function techrato_next_type_meta_box_render( $post ) {
	$current = techrato_next_post_type_key( $post->ID );

	wp_nonce_field( 'techrato_next_type', 'techrato_next_type_nonce' );
	?>
	<div class="techrato-next-types">
		<?php foreach ( techrato_next_content_types() as $key => $type ) : ?>
			<label style="display:block;margin-bottom:8px;line-height:1.5;">
				<input type="radio" name="techrato_next_type" value="<?php echo esc_attr( $key ); ?>"
					<?php checked( $current, $key ); ?>>
				<strong><?php echo esc_html( $type['label'] ); ?></strong>
				<span style="display:block;margin-inline-start:24px;color:#666;font-size:11px;">
					<?php echo esc_html( $type['intent'] ); ?>
				</span>
			</label>
		<?php endforeach; ?>
	</div>

	<p style="margin:12px 0 0;color:#666;font-size:11px;">
		<?php esc_html_e( 'نوع، شکل مطلب و بررسی‌های لازم قبل از انتشار را تعیین می‌کند.', 'techrato-next' ); ?>
	</p>
	<?php
}

/**
 * Store the choice.
 *
 * @param int $post_id Post being saved.
 */
function techrato_next_save_type( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'post' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// The box is absent from quick edit and from the block editor's REST save;
	// leaving the stored value alone is the right move in both.
	if ( ! isset( $_POST['techrato_next_type'], $_POST['techrato_next_type_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['techrato_next_type_nonce'] ) ), 'techrato_next_type' ) ) {
		return;
	}

	$key = sanitize_key( wp_unslash( $_POST['techrato_next_type'] ) );

	if ( ! techrato_next_type( $key ) ) {
		return;
	}

	wp_set_object_terms( $post_id, $key, TECHRATO_NEXT_TYPE_TAX, false );
}
add_action( 'save_post', 'techrato_next_save_type', 10 );

/**
 * Whatever route set the type — the editor, the REST API, an import — a post
 * keeps exactly one.
 *
 * @param array  $terms    Terms being set.
 * @param array  $tt_ids   Unused.
 * @param int    $post_id  Unused.
 * @param string $taxonomy Taxonomy.
 * @return array
 */
function techrato_next_single_type( $terms, $tt_ids, $post_id, $taxonomy ) {
	if ( TECHRATO_NEXT_TYPE_TAX !== $taxonomy || count( (array) $terms ) < 2 ) {
		return $terms;
	}

	return array( reset( $terms ) );
}
add_filter( 'pre_set_object_terms', 'techrato_next_single_type', 10, 4 );

/**
 * Show the type in the posts list, so an editor can scan a desk at a glance.
 *
 * @param string[] $columns Existing columns.
 * @return string[]
 */
function techrato_next_type_column( $columns ) {
	$out = array();

	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;

		if ( 'title' === $key ) {
			$out['tk_type'] = __( 'نوع', 'techrato-next' );
		}
	}

	return $out;
}
add_filter( 'manage_post_posts_columns', 'techrato_next_type_column' );

/**
 * Fill that column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post.
 */
function techrato_next_type_column_value( $column, $post_id ) {
	if ( 'tk_type' !== $column ) {
		return;
	}

	$type = techrato_next_type( techrato_next_post_type_key( $post_id ) );

	echo esc_html( $type ? $type['label'] : '—' );
}
add_action( 'manage_post_posts_custom_column', 'techrato_next_type_column_value', 10, 2 );
