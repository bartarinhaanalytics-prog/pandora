<?php
/**
 * The home page: a live front window.
 *
 * The blueprint asks for a news hero followed by the flow of content types,
 * topics and authors — and for a module with nothing in it to disappear
 * rather than sit there empty.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/*
 * One query for the whole page: the newest story leads, the rest fill the
 * grid. Asking twice would risk showing the lead story again below itself.
 */
$tk_front = new WP_Query( array(
	'posts_per_page'      => 7,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => false,
	'no_found_rows'       => true,
) );

$tk_posts = $tk_front->posts;
$tk_lead  = array_shift( $tk_posts );
?>

<div class="tk-container tk-stack">

	<h1 class="tk-page-title">
		<?php
		$tk_tagline = get_bloginfo( 'description' );
		echo esc_html( $tk_tagline ? $tk_tagline : get_bloginfo( 'name' ) );
		?>
	</h1>

	<?php if ( $tk_lead ) : ?>
		<?php
		$GLOBALS['post'] = $tk_lead; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $tk_lead );
		get_template_part( 'template-parts/card', 'hero' );
		wp_reset_postdata();
		?>
	<?php endif; ?>

	<?php if ( $tk_posts ) : ?>
		<section class="tk-section" aria-labelledby="tk-latest-title">
			<h2 class="tk-section-title" id="tk-latest-title"><?php esc_html_e( 'تازه‌ترین مطالب', 'techrato-next' ); ?></h2>

			<div class="tk-grid">
				<?php
				foreach ( $tk_posts as $tk_item ) {
					$GLOBALS['post'] = $tk_item; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
					setup_postdata( $tk_item );
					get_template_part( 'template-parts/card', 'post' );
				}
				wp_reset_postdata();
				?>
			</div>

			<p class="tk-section-more">
				<a class="tk-button" href="<?php echo esc_url( techrato_next_posts_url() ); ?>">
					<?php esc_html_e( 'مطالب بیشتر', 'techrato-next' ); ?>
				</a>
			</p>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/topics' ); ?>

	<?php if ( ! $tk_lead ) : ?>
		<?php techrato_next_empty_state( __( 'هنوز مطلبی منتشر نشده است.', 'techrato-next' ) ); ?>
	<?php endif; ?>

</div>

<?php get_footer(); ?>
