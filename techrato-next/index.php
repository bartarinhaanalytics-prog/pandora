<?php
/**
 * The fallback listing. Every archive falls back here until its own contract
 * from the blueprint's page catalog is built.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="tk-container tk-stack">

	<h1 class="tk-page-title">
		<?php
		if ( is_home() && ! is_front_page() ) {
			single_post_title();
		} elseif ( is_search() ) {
			/* translators: %s: search term */
			printf( esc_html__( 'نتایج جست‌وجو برای «%s»', 'techrato-next' ), esc_html( get_search_query() ) );
		} elseif ( is_archive() ) {
			the_archive_title();
		} else {
			bloginfo( 'name' );
		}
		?>
	</h1>

	<?php if ( have_posts() ) : ?>
		<div class="tk-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination( array(
			'mid_size'  => 1,
			'prev_text' => __( 'قبلی', 'techrato-next' ),
			'next_text' => __( 'بعدی', 'techrato-next' ),
		) );
		?>
	<?php else : ?>
		<?php techrato_next_empty_state( __( 'مطلبی پیدا نشد.', 'techrato-next' ) ); ?>
	<?php endif; ?>

</div>

<?php get_footer(); ?>
