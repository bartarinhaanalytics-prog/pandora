<?php
/**
 * One post in a list.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tk_term = techrato_next_primary_term();
?>
<article <?php post_class( 'tk-card' ); ?>>
	<a class="tk-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php echo techrato_next_thumb( 'tk-thumb' ); // phpcs:ignore WordPress.Security.EscapeOutput -- built by WordPress. ?>
	</a>

	<div class="tk-card__body">
		<div class="tk-card__tags">
			<?php if ( $tk_term ) : ?>
				<a class="tk-eyebrow" href="<?php echo esc_url( get_category_link( $tk_term ) ); ?>"><?php echo esc_html( $tk_term->name ); ?></a>
			<?php endif; ?>
			<?php techrato_next_type_badge(); ?>
		</div>

		<h2 class="tk-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

		<p class="tk-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>

		<div class="tk-meta">
			<span class="tk-meta__author"><?php the_author(); ?></span>
			<span class="tk-meta__dot" aria-hidden="true"></span>
			<?php techrato_next_published(); ?>
		</div>
	</div>
</article>
