<?php
/**
 * Theme UI strings in three languages.
 *
 * Тексти меню редагуються в адмінці (окреме меню на кожну мову через Polylang).
 * Тут лише "кнопкові" тексти теми: CTA, підписи, aria-мітки, тексти першого екрану.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current language slug: uk | en | pl.
 */
function drukar_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$slug = pll_current_language( 'slug' );
		if ( $slug ) {
			return $slug;
		}
	}
	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	$short  = strtolower( substr( $locale, 0, 2 ) );
	return in_array( $short, array( 'uk', 'en', 'pl' ), true ) ? $short : 'uk';
}

/**
 * Translated theme string.
 *
 * @param string $key String key.
 * @return string
 */
function drukar_t( $key ) {
	static $strings = null;
	if ( null === $strings ) {
		$strings = apply_filters( 'drukar_strings', array(
			'cta'           => array( 'uk' => 'Отримати КП', 'en' => 'Request a quote', 'pl' => 'Zapytaj o ofertę' ),
			'cta_short'     => array( 'uk' => 'КП', 'en' => 'Quote', 'pl' => 'Oferta' ),
			'shop'          => array( 'uk' => 'B2B Shop', 'en' => 'B2B Shop', 'pl' => 'Sklep B2B' ),
			'home'          => array( 'uk' => 'DRUKAR — на головну', 'en' => 'DRUKAR — home', 'pl' => 'DRUKAR — strona główna' ),
			'nav'           => array( 'uk' => 'Головне меню', 'en' => 'Main menu', 'pl' => 'Menu główne' ),
			'menu'          => array( 'uk' => 'Меню', 'en' => 'Menu', 'pl' => 'Menu' ),
			'lang'          => array( 'uk' => 'Мова', 'en' => 'Language', 'pl' => 'Język' ),
			'skip'          => array( 'uk' => 'Перейти до змісту', 'en' => 'Skip to content', 'pl' => 'Przejdź do treści' ),
			'hero_eyebrow'  => array( 'uk' => 'PLA та PETG для серійного 3D-друку · Україна', 'en' => 'PLA & PETG for serial 3D printing · Ukraine', 'pl' => 'PLA i PETG do seryjnego druku 3D · Ukraina' ),
			'hero_title'    => array( 'uk' => 'Філамент для <em>серійного</em> виробництва', 'en' => 'Filament for <em>serial</em> production', 'pl' => 'Filament do produkcji <em>seryjnej</em>' ),
			'hero_lead'     => array(
				'uk' => 'PLA та PETG для компаній, яким потрібні тонни, а не котушки. 320&nbsp;т на місяць і однакова якість від партії до партії.',
				'en' => 'PLA and PETG for companies that need tonnes, not spools. 320&nbsp;t per month and the same quality batch after batch.',
				'pl' => 'PLA i PETG dla firm, którym potrzebne są tony, a nie szpule. 320&nbsp;t miesięcznie i ta sama jakość partia po partii.',
			),
			'hero_slogan'   => array(
				'uk' => 'Одна котушка — <em>тисячі</em> однакових деталей',
				'en' => 'One spool — <em>thousands</em> of identical parts',
				'pl' => 'Jedna szpula — <em>tysiące</em> identycznych części',
			),
			'hero_art'      => array( 'uk' => 'Котушка філаменту DRUKAR, з якої нитка йде в лінію 3D-принтерів, що друкують серійні деталі', 'en' => 'A DRUKAR filament spool feeding a line of 3D printers producing serial parts', 'pl' => 'Szpula filamentu DRUKAR zasilająca linię drukarek 3D, które drukują części seryjne' ),
			'hero_art_label'=> array( 'uk' => 'СЕРІЯ · 24/7 · ×1000', 'en' => 'SERIES · 24/7 · ×1000', 'pl' => 'SERIA · 24/7 · ×1000' ),
			'hero_tagline'  => array( 'uk' => 'Серійний філамент|для серійного|друку', 'en' => 'Serial filament|for serial|printing', 'pl' => 'Seryjny filament|do seryjnego|druku' ),
			'hero_tds'      => array( 'uk' => 'Технічні дані', 'en' => 'Technical data', 'pl' => 'Dane techniczne' ),
			'stat_1_big'    => array( 'uk' => '320&nbsp;т', 'en' => '320&nbsp;t', 'pl' => '320&nbsp;t' ),
			'stat_1'        => array( 'uk' => 'на місяць', 'en' => 'per month', 'pl' => 'miesięcznie' ),
			'stat_2'        => array( 'uk' => 'допуск Ø1.75 мм', 'en' => 'Ø1.75 mm tolerance', 'pl' => 'tolerancja Ø1,75 mm' ),
			'stat_3_big'    => array( 'uk' => '275&nbsp;кг', 'en' => '275&nbsp;kg', 'pl' => '275&nbsp;kg' ),
			'stat_3'        => array( 'uk' => 'міцність на розрив', 'en' => 'tensile strength', 'pl' => 'wytrzymałość na zerwanie' ),
		) );
	}
	if ( ! isset( $strings[ $key ] ) ) {
		return $key;
	}
	$lang = drukar_lang();
	return isset( $strings[ $key ][ $lang ] ) ? $strings[ $key ][ $lang ] : $strings[ $key ]['uk'];
}

/**
 * Echo an escaped theme string.
 *
 * @param string $key String key.
 */
function drukar_e( $key ) {
	echo esc_html( drukar_t( $key ) );
}

/**
 * Echo a theme string that may contain <em> and &nbsp;.
 *
 * @param string $key String key.
 */
function drukar_e_html( $key ) {
	echo wp_kses( drukar_t( $key ), array( 'em' => array(), 'br' => array() ) );
}
