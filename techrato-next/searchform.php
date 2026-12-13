<?php
/**
 * Search. A real form, so it works before any script runs.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tk_id = wp_unique_id( 'tk-search-' );
?>
<form class="tk-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="tk-visually-hidden" for="<?php echo esc_attr( $tk_id ); ?>"><?php esc_html_e( 'جست‌وجو در تکراتو', 'techrato-next' ); ?></label>
	<input id="<?php echo esc_attr( $tk_id ); ?>" class="tk-search__field" type="search" name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'جست‌وجو…', 'techrato-next' ); ?>">
	<button class="tk-search__submit" type="submit"><?php esc_html_e( 'جست‌وجو', 'techrato-next' ); ?></button>
</form>
