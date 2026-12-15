<?php
/**
 * The lead story. One per page, and the only picture loaded eagerly: it is
 * almost always the largest thing the reader sees first, so it is the one the
 * browser should fetch before anything else.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tk_term = techrato_next_primary_term();
?>
<article <?php post_class( 'tk-hero' ); ?>>
	<a class="tk-hero__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'tk-16x9', array(
				'fetchpriority' => 'high',
				'loading'       => 'eager',
				'decoding'      => 'async',
				'alt'           => '',
			) );
		} else {
			// A story without a picture still gets the same box, so the page
			// does not jump about depending on what the desk had to hand.
			echo techrato_next_thumb( 'tk-16x9' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</a>

	<div class="tk-hero__body">
		<div class="tk-card__tags">
			<?php if ( $tk_term ) : ?>
				<a class="tk-eyebrow" href="<?php echo esc_url( get_category_link( $tk_term ) ); ?>"><?php echo esc_html( $tk_term->name ); ?></a>
			<?php endif; ?>
			<?php techrato_next_type_badge(); ?>
		</div>

		<h2 class="tk-hero__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

		<p class="tk-hero__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>

		<div class="tk-meta">
			<?php techrato_next_the_byline(); ?>
			<span class="tk-meta__dot" aria-hidden="true"></span>
			<?php techrato_next_published(); ?>
		</div>
	</div>
</article>
