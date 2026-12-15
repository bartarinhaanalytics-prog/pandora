<?php
/**
 * Document head and the top of every page.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="tk-skip" href="#tk-main"><?php esc_html_e( 'پرش به محتوای اصلی', 'techrato-next' ); ?></a>

<header class="tk-header" role="banner">
	<div class="tk-container tk-header__inner">
		<?php techrato_next_branding(); ?>

		<nav class="tk-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'techrato-next' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'tk-nav__list',
					'depth'          => 2,
				) );
			}
			?>
		</nav>

		<?php get_search_form(); ?>
	</div>
</header>

<main id="tk-main" class="tk-main" role="main">
