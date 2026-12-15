<?php
/**
 * A topic.
 *
 * The blueprint asks for a unique introduction, the key coverage and the flow
 * of what is new — not a bare list with the term's name on top.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$tk_term = get_queried_object();
$tk_desc = $tk_term instanceof WP_Term ? term_description( $tk_term ) : '';
$tk_lead = null;

// The lead story only leads on the first page; later pages are a plain list.
$tk_paged = max( 1, (int) get_query_var( 'paged' ) );
?>

<div class="tk-container tk-stack">

	<header class="tk-topic-head">
		<p class="tk-eyebrow"><?php esc_html_e( 'موضوع', 'techrato-next' ); ?></p>
		<h1 class="tk-page-title"><?php single_term_title(); ?></h1>

		<?php if ( $tk_desc ) : ?>
			<div class="tk-topic-intro"><?php echo wp_kses_post( $tk_desc ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php
		if ( 1 === $tk_paged ) {
			the_post();
			get_template_part( 'template-parts/card', 'hero' );
		}
		?>

		<div class="tk-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			}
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
		<?php techrato_next_empty_state( __( 'هنوز مطلبی در این موضوع منتشر نشده است.', 'techrato-next' ) ); ?>
	<?php endif; ?>

</div>

<?php get_footer(); ?>
