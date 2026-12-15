<?php
/**
 * Not found. WordPress has already sent a real 404 by the time this renders.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="tk-container tk-stack tk-notice">
	<h1 class="tk-page-title"><?php esc_html_e( 'این صفحه پیدا نشد', 'techrato-next' ); ?></h1>
	<p><?php esc_html_e( 'ممکن است نشانی اشتباه تایپ شده باشد یا مطلب جابه‌جا شده باشد.', 'techrato-next' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="tk-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به خانه', 'techrato-next' ); ?></a></p>
</div>

<?php get_footer(); ?>
