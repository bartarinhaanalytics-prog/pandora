<?php
/**
 * The public part of the correction ledger.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tk_entries = techrato_next_corrections();

if ( empty( $tk_entries ) ) {
	return;
}

$tk_kinds = techrato_next_correction_kinds();
?>
<section class="tk-corrections" aria-labelledby="tk-corrections-title">
	<h2 class="tk-corrections__title" id="tk-corrections-title"><?php esc_html_e( 'اصلاحیه‌ها', 'techrato-next' ); ?></h2>

	<ol class="tk-corrections__list">
		<?php foreach ( $tk_entries as $tk_entry ) : ?>
			<li class="tk-correction tk-correction--<?php echo esc_attr( $tk_entry['kind'] ); ?>">
				<p class="tk-correction__head">
					<span class="tk-correction__kind"><?php echo esc_html( $tk_kinds[ $tk_entry['kind'] ]['label'] ); ?></span>
					<?php $tk_when = strtotime( $tk_entry['at'] ); ?>
					<?php if ( $tk_when ) : ?>
						<time datetime="<?php echo esc_attr( gmdate( DATE_W3C, $tk_when ) ); ?>">
							<?php echo esc_html( date_i18n( get_option( 'date_format' ), $tk_when ) ); ?>
						</time>
					<?php endif; ?>
				</p>
				<p class="tk-correction__note"><?php echo esc_html( $tk_entry['note'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
