<?php
/**
 * The profile screen fields, generated from the author registry.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the extra fields on the user edit screen.
 *
 * @param WP_User $user User being edited.
 */
function techrato_next_author_fields_render( $user ) {
	?>
	<h2><?php esc_html_e( 'هویت نویسنده در تکراتو', 'techrato-next' ); ?></h2>

	<p class="description" style="max-width:40em;">
		<?php esc_html_e( 'این اطلاعات در صفحه‌ی نویسنده و در داده‌ی ساختاریافته استفاده می‌شوند. پروفایل ناقص تا پر شدن از نتایج جست‌وجو کنار می‌ماند.', 'techrato-next' ); ?>
	</p>

	<table class="form-table" role="presentation">
		<?php foreach ( techrato_next_author_fields() as $key => $field ) : ?>
			<?php $value = get_user_meta( $user->ID, $key, true ); ?>
			<tr>
				<th><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
				<td>
					<?php if ( 'textarea' === $field['type'] || 'list' === $field['type'] ) : ?>
						<textarea id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"
							rows="<?php echo 'list' === $field['type'] ? 3 : 4; ?>" class="regular-text"
							style="width:100%;max-width:38em;"><?php echo esc_textarea( $value ); ?></textarea>
					<?php elseif ( 'checkbox' === $field['type'] ) : ?>
						<label>
							<input type="checkbox" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"
								value="1" <?php checked( $value, '1' ); ?>>
							<?php echo esc_html( $field['label'] ); ?>
						</label>
					<?php else : ?>
						<input type="text" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"
							value="<?php echo esc_attr( $value ); ?>" class="regular-text">
					<?php endif; ?>

					<?php if ( ! empty( $field['help'] ) ) : ?>
						<p class="description"><?php echo esc_html( $field['help'] ); ?></p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}
add_action( 'show_user_profile', 'techrato_next_author_fields_render' );
add_action( 'edit_user_profile', 'techrato_next_author_fields_render' );

/**
 * Save them.
 *
 * @param int $user_id User being saved.
 * @return void
 */
function techrato_next_author_fields_save( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	foreach ( techrato_next_author_fields() as $key => $field ) {
		if ( 'checkbox' === $field['type'] ) {
			// An unticked box sends nothing, so absence is the value.
			$value = isset( $_POST[ $key ] ) ? '1' : ''; // phpcs:ignore WordPress.Security.NonceVerification -- WordPress checks the profile nonce before this hook.
			update_user_meta( $user_id, $key, $value );
			continue;
		}

		if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			continue;
		}

		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput

		$value = ( 'textarea' === $field['type'] || 'list' === $field['type'] )
			? sanitize_textarea_field( $raw )
			: sanitize_text_field( $raw );

		update_user_meta( $user_id, $key, $value );
	}
}
add_action( 'personal_options_update', 'techrato_next_author_fields_save' );
add_action( 'edit_user_profile_update', 'techrato_next_author_fields_save' );
