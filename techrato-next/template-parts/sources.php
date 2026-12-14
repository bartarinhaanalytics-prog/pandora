<?php
/**
 * The source list under an article.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tk_sources = techrato_next_sources();

if ( empty( $tk_sources ) ) {
	return;
}

$tk_levels = techrato_next_confidence_levels();
?>
<section class="tk-sources" aria-labelledby="tk-sources-title">
	<h2 class="tk-sources__title" id="tk-sources-title"><?php esc_html_e( 'منابع', 'techrato-next' ); ?></h2>

	<ol class="tk-sources__list">
		<?php foreach ( $tk_sources as $tk_source ) : ?>
			<li class="tk-source">
				<?php if ( $tk_source['url'] ) : ?>
					<a class="tk-source__title" href="<?php echo esc_url( $tk_source['url'] ); ?>"
						rel="nofollow noopener" target="_blank"><?php echo esc_html( $tk_source['title'] ); ?></a>
				<?php else : ?>
					<span class="tk-source__title"><?php echo esc_html( $tk_source['title'] ); ?></span>
				<?php endif; ?>

				<span class="tk-source__meta">
					<?php if ( $tk_source['publisher'] ) : ?>
						<span><?php echo esc_html( $tk_source['publisher'] ); ?></span>
					<?php endif; ?>

					<?php $tk_seen = techrato_next_source_date( $tk_source['observed_at'] ); ?>
					<?php if ( $tk_seen ) : ?>
						<span>
							<?php
							/* translators: %s: a date */
							printf( esc_html__( 'مشاهده در %s', 'techrato-next' ), esc_html( $tk_seen ) );
							?>
						</span>
					<?php endif; ?>

					<span class="tk-source__confidence tk-source__confidence--<?php echo esc_attr( $tk_source['confidence'] ); ?>">
						<?php echo esc_html( $tk_levels[ $tk_source['confidence'] ] ); ?>
					</span>

					<?php if ( $tk_source['archive_url'] ) : ?>
						<a href="<?php echo esc_url( $tk_source['archive_url'] ); ?>"
							rel="nofollow noopener" target="_blank"><?php esc_html_e( 'نسخه آرشیوی', 'techrato-next' ); ?></a>
					<?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
