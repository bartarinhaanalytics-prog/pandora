<?php
/**
 * One article.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$tk_id   = get_the_ID();
	$tk_term = techrato_next_primary_term( $tk_id );
	?>

	<article <?php post_class( 'tk-container tk-article' ); ?>>

		<?php if ( techrato_next_is_retracted( $tk_id ) ) : ?>
			<?php /* The piece stays where it was. The reader is told why, at the top, before reading it. */ ?>
			<aside class="tk-retracted" role="note">
				<strong><?php esc_html_e( 'این مطلب پس گرفته شده است', 'techrato-next' ); ?></strong>
				<?php $tk_note = techrato_next_retraction_note( $tk_id ); ?>
				<?php if ( $tk_note ) : ?>
					<p><?php echo esc_html( $tk_note ); ?></p>
				<?php endif; ?>
			</aside>
		<?php endif; ?>

		<header class="tk-article__head">
			<div class="tk-card__tags">
				<?php if ( $tk_term ) : ?>
					<a class="tk-eyebrow" href="<?php echo esc_url( get_category_link( $tk_term ) ); ?>"><?php echo esc_html( $tk_term->name ); ?></a>
				<?php endif; ?>
				<?php techrato_next_type_badge( $tk_id ); ?>
			</div>

			<h1 class="tk-article__title"><?php the_title(); ?></h1>

			<p class="tk-meta">
				<?php techrato_next_the_byline( $tk_id ); ?>
				<span class="tk-meta__dot" aria-hidden="true"></span>
				<?php techrato_next_published( $tk_id ); ?>
			</p>
		</header>

		<?php if ( has_post_thumbnail( $tk_id ) ) : ?>
			<figure class="tk-article__media">
				<?php the_post_thumbnail( 'tk-16x9', array( 'fetchpriority' => 'high', 'decoding' => 'async' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="tk-article__body">
			<?php
			the_content();

			wp_link_pages( array(
				'before' => '<nav class="tk-article__pages">' . esc_html__( 'صفحات:', 'techrato-next' ),
				'after'  => '</nav>',
			) );
			?>
		</div>

		<?php get_template_part( 'template-parts/sources' ); ?>
		<?php get_template_part( 'template-parts/corrections' ); ?>

	</article>

	<?php
endwhile;

get_footer();
