<?php
/**
 * UA / EN / PL switcher.
 * Працює з Polylang (рекомендовано) або WPML; без плагіна нічого не виводить.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Languages list: [ [code, label, url, current, locale], ... ].
 */
function drukar_languages() {
	$out = array();
	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0 ) );
		foreach ( (array) $langs as $l ) {
			$out[] = array( $l['slug'], $l['name'], $l['url'], ! empty( $l['current_lang'] ), $l['locale'] );
		}
	} elseif ( has_filter( 'wpml_active_languages' ) ) {
		$langs = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		foreach ( (array) $langs as $l ) {
			$out[] = array( $l['code'], $l['native_name'], $l['url'], ! empty( $l['active'] ), $l['default_locale'] );
		}
	}
	return apply_filters( 'drukar_languages', $out );
}

/** Short label: uk → UA. */
function drukar_lang_label( $code ) {
	$map = array( 'uk' => 'UA', 'ua' => 'UA' );
	return isset( $map[ $code ] ) ? $map[ $code ] : strtoupper( $code );
}

/** Render pill switcher. */
function drukar_language_switcher() {
	$langs = drukar_languages();
	if ( count( $langs ) < 2 ) {
		return;
	}
	echo '<div class="lang" role="group" aria-label="' . esc_attr( drukar_t( 'lang' ) ) . '">';
	foreach ( $langs as $l ) {
		list( $code, $name, $url, $current, $locale ) = $l;
		printf(
			'<a href="%1$s" hreflang="%2$s" lang="%2$s" title="%3$s"%4$s>%5$s</a>',
			esc_url( $url ),
			esc_attr( str_replace( '_', '-', $locale ) ),
			esc_attr( $name ),
			$current ? ' class="active" aria-current="true"' : '',
			esc_html( drukar_lang_label( $code ) )
		);
	}
	echo '</div>';
}
