<?php
/**
 * Design tokens — the single source of truth for every visual decision.
 *
 * They live in PHP rather than in the stylesheet so that one definition can
 * feed the CSS custom properties, the block editor, and later any renderer
 * that is not PHP at all. Nothing in this theme should hard-code a colour, a
 * radius or a font size: if a value is worth reusing, it belongs here.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Every token, grouped the way designers talk about them.
 *
 * @return array<string, array<string, string>>
 */
function techrato_next_tokens() {
	return array(

		/*
		 * Colour. The brand green is fixed by the blueprint (#4EC90C) and the
		 * logo does not change, so everything else is built to sit next to it.
		 */
		'color' => array(
			'brand'          => '#4EC90C',
			'brand-strong'   => '#3FA80A',
			'brand-soft'     => 'rgba(78, 201, 12, .12)',
			'on-brand'       => '#0C1407',

			'surface'        => '#FFFFFF',
			'surface-sunken' => '#F5F6F4',
			'surface-raised' => '#FFFFFF',
			'surface-invert' => '#161817',

			'border'         => '#E4E6E3',
			'border-strong'  => '#C9CCC7',

			'text'           => '#151814',
			'text-muted'     => '#5C6259',
			'text-faint'     => '#858C81',
			'on-invert'      => '#F4F6F2',

			'danger'         => '#C92C0C',
			'warning'        => '#B07A00',
			'success'        => '#2E8B12',
			'info'           => '#1C6DB5',

			'focus'          => '#1C6DB5',
			'skeleton'       => '#E6E8E4',
			'skeleton-sheen' => '#F2F4F0',
		),

		/*
		 * Type. The smallest step is 12px on purpose — nothing in this theme is
		 * allowed to render text smaller than that, at any breakpoint.
		 */
		'font' => array(
			'family'      => '"Vazirmatn", Tahoma, system-ui, -apple-system, "Segoe UI", sans-serif',
			'family-mono' => 'ui-monospace, SFMono-Regular, Menlo, monospace',

			'size-xs'     => '12px',
			'size-sm'     => '13px',
			'size-base'   => '15px',
			'size-md'     => '17px',
			'size-lg'     => '20px',
			'size-xl'     => '24px',
			'size-2xl'    => 'clamp(26px, 2.4vw, 32px)',
			'size-3xl'    => 'clamp(30px, 3.2vw, 44px)',
			'size-4xl'    => 'clamp(34px, 4.4vw, 58px)',

			'leading-tight' => '1.35',
			'leading-snug'  => '1.6',
			'leading-body'  => '1.95',

			'weight-normal' => '400',
			'weight-medium' => '500',
			'weight-bold'   => '700',
			'weight-black'  => '800',
		),

		/* Spacing: a 4px rhythm, named so layout code reads as intent. */
		'space' => array(
			'3xs' => '4px',
			'2xs' => '8px',
			'xs'  => '12px',
			'sm'  => '16px',
			'md'  => '24px',
			'lg'  => '32px',
			'xl'  => '48px',
			'2xl' => '64px',
			'3xl' => '88px',
		),

		'radius' => array(
			'xs'   => '8px',
			'sm'   => '12px',
			'md'   => '16px',
			'lg'   => '22px',
			'xl'   => '30px',
			'pill' => '999px',
		),

		'shadow' => array(
			'sm' => '0 2px 8px rgba(16, 20, 14, .06)',
			'md' => '0 10px 28px rgba(16, 20, 14, .09)',
			'lg' => '0 20px 52px rgba(16, 20, 14, .14)',
		),

		/* Layout. The gutter never drops below 16px, so 320px still breathes. */
		'layout' => array(
			'container'   => '1240px',
			'container-sm' => '820px',
			'gutter'      => '16px',
			'gutter-wide' => '24px',
		),

		/* Motion. Every duration here is ignored under prefers-reduced-motion. */
		'motion' => array(
			'fast'   => '.16s',
			'normal' => '.26s',
			'slow'   => '.42s',
			'ease'   => 'cubic-bezier(.2, .75, .25, 1)',
		),

		/*
		 * Stacking. Named layers stop the "z-index: 99999" arms race; a new
		 * floating thing picks the layer it belongs to, not a bigger number.
		 */
		'z' => array(
			'base'    => '1',
			'raised'  => '10',
			'sticky'  => '100',
			'dock'    => '500',
			'header'  => '700',
			'overlay' => '900',
			'modal'   => '1000',
			'toast'   => '1100',
		),
	);
}

/**
 * Tokens that change in dark mode. Everything absent here is shared, so the
 * two themes cannot drift apart on spacing, type or radii.
 *
 * @return array<string, string>
 */
function techrato_next_dark_tokens() {
	return array(
		'color-surface'        => '#121412',
		'color-surface-sunken' => '#0C0E0C',
		'color-surface-raised' => '#1A1D19',
		'color-surface-invert' => '#F4F6F2',

		'color-border'         => '#2A2E28',
		'color-border-strong'  => '#3C413A',

		'color-text'           => '#F1F3EF',
		'color-text-muted'     => '#A8AFA3',
		'color-text-faint'     => '#7D8478',
		'color-on-invert'      => '#151814',

		'color-brand-soft'     => 'rgba(78, 201, 12, .18)',
		'color-focus'          => '#7FC4FF',
		'color-skeleton'       => '#22251F',
		'color-skeleton-sheen' => '#2C3028',
	);
}

/**
 * Flattens the token tree into `--tk-group-name` custom properties.
 *
 * @param array $groups Token groups.
 * @return string Declarations, one per line.
 */
function techrato_next_tokens_to_css( array $groups ) {
	$lines = array();

	foreach ( $groups as $group => $tokens ) {
		foreach ( $tokens as $name => $value ) {
			$lines[] = sprintf( "\t--tk-%s-%s: %s;", $group, $name, $value );
		}
	}

	return implode( "\n", $lines );
}

/**
 * The stylesheet that every other rule in the theme is written against.
 *
 * @return string
 */
function techrato_next_token_css() {
	$light = techrato_next_tokens_to_css( techrato_next_tokens() );

	$dark = array();
	foreach ( techrato_next_dark_tokens() as $name => $value ) {
		$dark[] = sprintf( "\t--tk-%s: %s;", $name, $value );
	}
	$dark = implode( "\n", $dark );

	// The attribute selectors let a reader's explicit choice win over the
	// system setting, in both directions.
	return ":root {\n{$light}\n}\n\n"
		. "@media (prefers-color-scheme: dark) {\n"
		. "\t:root:not([data-theme=\"light\"]) {\n{$dark}\n\t}\n}\n\n"
		. ":root[data-theme=\"dark\"] {\n{$dark}\n}\n";
}
