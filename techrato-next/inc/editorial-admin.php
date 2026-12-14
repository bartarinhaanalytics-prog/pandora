<?php
/**
 * The desk's two ledgers, in the editor.
 *
 * Both boxes are repeaters. The rows are plain fields in a table rather than a
 * script-built widget, so they keep working if the editor's JavaScript fails;
 * the only thing script adds is the ability to add another row without saving
 * first.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add both boxes to the post screen.
 */
function techrato_next_editorial_boxes() {
	add_meta_box(
		'techrato-next-sources',
		__( 'نقشه منابع', 'techrato-next' ),
		'techrato_next_sources_box',
		'post',
		'normal',
		'default'
	);

	add_meta_box(
		'techrato-next-corrections',
		__( 'دفتر اصلاحیه', 'techrato-next' ),
		'techrato_next_corrections_box',
		'post',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'techrato_next_editorial_boxes' );

/**
 * One row of the source repeater.
 *
 * @param int   $index  Row number.
 * @param array $source Row values.
 */
function techrato_next_source_row( $index, $source = array() ) {
	$source = wp_parse_args( $source, array(
		'title' => '', 'url' => '', 'publisher' => '', 'archive_url' => '',
		'observed_at' => '', 'confidence' => 'confirmed', 'restricted' => false,
	) );

	$name = 'tk_sources[' . (int) $index . ']';
	?>
	<div class="tk-repeat-row">
		<p>
			<label><?php esc_html_e( 'عنوان منبع', 'techrato-next' ); ?><br>
				<input type="text" class="widefat" name="<?php echo esc_attr( $name ); ?>[title]"
					value="<?php echo esc_attr( $source['title'] ); ?>"></label>
		</p>
		<p>
			<label><?php esc_html_e( 'نشانی', 'techrato-next' ); ?><br>
				<input type="url" class="widefat ltr" dir="ltr" name="<?php echo esc_attr( $name ); ?>[url]"
					value="<?php echo esc_attr( $source['url'] ); ?>"></label>
		</p>
		<p>
			<label><?php esc_html_e( 'ناشر', 'techrato-next' ); ?><br>
				<input type="text" class="widefat" name="<?php echo esc_attr( $name ); ?>[publisher]"
					value="<?php echo esc_attr( $source['publisher'] ); ?>"></label>
		</p>
		<p>
			<label><?php esc_html_e( 'تاریخ مشاهده', 'techrato-next' ); ?><br>
				<input type="date" name="<?php echo esc_attr( $name ); ?>[observed_at]"
					value="<?php echo esc_attr( substr( $source['observed_at'], 0, 10 ) ); ?>"></label>
		</p>
		<p>
			<label><?php esc_html_e( 'نسخه آرشیوی', 'techrato-next' ); ?><br>
				<input type="url" class="widefat ltr" dir="ltr" name="<?php echo esc_attr( $name ); ?>[archive_url]"
					value="<?php echo esc_attr( $source['archive_url'] ); ?>"></label>
		</p>
		<p>
			<label><?php esc_html_e( 'درجه اطمینان', 'techrato-next' ); ?><br>
				<select name="<?php echo esc_attr( $name ); ?>[confidence]">
					<?php foreach ( techrato_next_confidence_levels() as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $source['confidence'], $key ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
		</p>
		<p>
			<label>
				<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[restricted]" value="1"
					<?php checked( $source['restricted'] ); ?>>
				<?php esc_html_e( 'منتشرنشده — فقط برای تحریریه', 'techrato-next' ); ?>
			</label>
		</p>
	</div>
	<?php
}

/**
 * The source box.
 *
 * @param WP_Post $post Post being edited.
 */
function techrato_next_sources_box( $post ) {
	$sources = techrato_next_sources( $post->ID, false );
	$needs   = techrato_next_type_needs_sources( techrato_next_post_type_key( $post->ID ) );

	wp_nonce_field( 'techrato_next_editorial', 'techrato_next_editorial_nonce' );
	?>
	<p class="description">
		<?php
		echo $needs
			? esc_html__( 'این نوع محتوا بدون منبع منتشر نمی‌شود.', 'techrato-next' )
			: esc_html__( 'هر ادعای قابل بررسی را به منبعش وصل کنید.', 'techrato-next' );
		?>
	</p>

	<div class="tk-repeat" data-tk-repeat="sources">
		<?php
		$index = 0;
		foreach ( $sources as $source ) {
			techrato_next_source_row( $index, $source );
			$index++;
		}

		// Always one blank row, so the box is usable without any script.
		techrato_next_source_row( $index );
		?>
	</div>

	<p><button type="button" class="button" data-tk-add="sources"><?php esc_html_e( 'منبع دیگر', 'techrato-next' ); ?></button></p>
	<?php
}

/**
 * One row of the correction repeater.
 *
 * @param int   $index Row number.
 * @param array $entry Row values.
 */
function techrato_next_correction_row( $index, $entry = array() ) {
	$entry = wp_parse_args( $entry, array( 'kind' => 'typo', 'at' => '', 'note' => '', 'internal' => '' ) );
	$name  = 'tk_corrections[' . (int) $index . ']';
	?>
	<div class="tk-repeat-row">
		<p>
			<label><?php esc_html_e( 'نوع اصلاح', 'techrato-next' ); ?><br>
				<select name="<?php echo esc_attr( $name ); ?>[kind]">
					<?php foreach ( techrato_next_correction_kinds() as $key => $kind ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $entry['kind'], $key ); ?>>
							<?php echo esc_html( $kind['label'] ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
		</p>
		<p>
			<label><?php esc_html_e( 'زمان', 'techrato-next' ); ?><br>
				<input type="date" name="<?php echo esc_attr( $name ); ?>[at]"
					value="<?php echo esc_attr( substr( $entry['at'], 0, 10 ) ); ?>"></label>
		</p>
		<p>
			<label><?php esc_html_e( 'یادداشت عمومی', 'techrato-next' ); ?><br>
				<textarea class="widefat" rows="2" name="<?php echo esc_attr( $name ); ?>[note]"><?php echo esc_textarea( $entry['note'] ); ?></textarea></label>
			<span class="description"><?php esc_html_e( 'برای اصلاح معنایی و پس‌گرفتن الزامی است. خواننده همین را می‌بیند.', 'techrato-next' ); ?></span>
		</p>
		<p>
			<label><?php esc_html_e( 'یادداشت داخلی', 'techrato-next' ); ?><br>
				<textarea class="widefat" rows="2" name="<?php echo esc_attr( $name ); ?>[internal]"><?php echo esc_textarea( $entry['internal'] ); ?></textarea></label>
			<span class="description"><?php esc_html_e( 'منتشر نمی‌شود.', 'techrato-next' ); ?></span>
		</p>
	</div>
	<?php
}

/**
 * The correction box.
 *
 * @param WP_Post $post Post being edited.
 */
function techrato_next_corrections_box( $post ) {
	$entries = techrato_next_corrections( $post->ID, false );
	?>
	<p class="description">
		<?php esc_html_e( 'اصلاح جزئی فقط ثبت می‌شود. اصلاح معنایی و پس‌گرفتن به خواننده نشان داده می‌شوند.', 'techrato-next' ); ?>
	</p>

	<div class="tk-repeat" data-tk-repeat="corrections">
		<?php
		$index = 0;
		foreach ( $entries as $entry ) {
			techrato_next_correction_row( $index, $entry );
			$index++;
		}

		techrato_next_correction_row( $index );
		?>
	</div>

	<p><button type="button" class="button" data-tk-add="corrections"><?php esc_html_e( 'اصلاحیه دیگر', 'techrato-next' ); ?></button></p>
	<?php
}

/**
 * Store both ledgers.
 *
 * @param int $post_id Post being saved.
 */
function techrato_next_save_editorial( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'post' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['techrato_next_editorial_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['techrato_next_editorial_nonce'] ) ), 'techrato_next_editorial' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Raw arrays: every field is cleaned inside the save functions.
	$sources = isset( $_POST['tk_sources'] ) ? wp_unslash( $_POST['tk_sources'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$fixes   = isset( $_POST['tk_corrections'] ) ? wp_unslash( $_POST['tk_corrections'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	techrato_next_save_sources( $post_id, $sources );
	techrato_next_save_corrections( $post_id, $fixes );
}
add_action( 'save_post', 'techrato_next_save_editorial', 10 );

/**
 * A little styling and the "add another" button.
 *
 * @param string $hook Current admin screen.
 */
function techrato_next_editorial_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$css = '.tk-repeat-row{padding:12px 14px;margin-bottom:10px;border:1px solid #dcdcde;border-radius:6px;background:#fff}'
		. '.tk-repeat-row p{margin:0 0 10px}.tk-repeat-row .description{display:block;margin-top:4px;color:#646970}'
		. 'input.ltr{direction:ltr;text-align:left}';

	wp_register_style( 'techrato-next-editorial', false, array(), TECHRATO_NEXT_VERSION );
	wp_enqueue_style( 'techrato-next-editorial' );
	wp_add_inline_style( 'techrato-next-editorial', $css );

	$js = <<<'JS'
( function () {
	document.addEventListener( 'click', function ( e ) {
		var button = e.target.closest && e.target.closest( '[data-tk-add]' );
		if ( ! button ) { return; }

		var box = document.querySelector( '[data-tk-repeat="' + button.dataset.tkAdd + '"]' );
		if ( ! box ) { return; }

		var rows = box.querySelectorAll( '.tk-repeat-row' );
		var last = rows[ rows.length - 1 ];
		if ( ! last ) { return; }

		var copy = last.cloneNode( true );
		var next = rows.length;

		copy.querySelectorAll( 'input, select, textarea' ).forEach( function ( field ) {
			if ( field.name ) {
				field.name = field.name.replace( /\[(\d+)\]/, '[' + next + ']' );
			}
			if ( 'checkbox' === field.type ) { field.checked = false; }
			else if ( 'SELECT' === field.tagName ) { field.selectedIndex = 0; }
			else { field.value = ''; }
		} );

		box.appendChild( copy );
	} );
} )();
JS;

	wp_register_script( 'techrato-next-editorial', '', array(), TECHRATO_NEXT_VERSION, true );
	wp_enqueue_script( 'techrato-next-editorial' );
	wp_add_inline_script( 'techrato-next-editorial', $js );
}
add_action( 'admin_enqueue_scripts', 'techrato_next_editorial_assets' );
