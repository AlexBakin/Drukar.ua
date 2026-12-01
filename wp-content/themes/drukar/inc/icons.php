<?php
/**
 * Line icons for mega-menu items (24×24, stroke = currentColor).
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon set: key => [label for admin, svg inner markup].
 */
function drukar_icons() {
	return apply_filters( 'drukar_icons', array(
		'spool'     => array( 'Котушка', '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>' ),
		'palette'   => array( 'Палітра', '<path d="M12 3a9 9 0 100 18c1 0 1.5-.8 1.5-1.6 0-1.3-1-1.4-1-2.4 0-.9.7-1.5 1.6-1.5H16a5 5 0 005-5c0-4.1-4-7.5-9-7.5z"/><circle cx="7.5" cy="11" r="1.2"/><circle cx="11" cy="7.5" r="1.2"/><circle cx="15.5" cy="8.5" r="1.2"/>' ),
		'flask'     => array( 'Колба', '<path d="M9 3h6M10 3v6L4.5 18.5A1.7 1.7 0 006 21h12a1.7 1.7 0 001.5-2.5L14 9V3"/>' ),
		'doc'       => array( 'Документ', '<path d="M14 3H6a1 1 0 00-1 1v16a1 1 0 001 1h12a1 1 0 001-1V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>' ),
		'shield'    => array( 'Щит', '<path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z"/>' ),
		'grid'      => array( 'Сітка', '<rect x="3" y="4" width="7" height="7" rx="1"/><rect x="14" y="4" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>' ),
		'wrench'    => array( 'Ключ', '<path d="M14.7 6.3a4 4 0 00-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 005.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/>' ),
		'cap'       => array( 'Освіта', '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>' ),
		'arrow'     => array( 'Стрілка', '<path d="M5 12h14M13 6l6 6-6 6"/>' ),
		'truck'     => array( 'Доставка', '<path d="M3 7h13v10H3zM16 10h3l2 3v4h-5"/><circle cx="7" cy="18" r="1.8"/><circle cx="18" cy="18" r="1.8"/>' ),
		'box'       => array( 'Коробка', '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>' ),
		'users'     => array( 'Партнери', '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5M16 4.5a3.5 3.5 0 010 7M18 14.8c1.9.7 3.1 2.5 3.5 5.2"/>' ),
		'cart'      => array( 'Кошик', '<path d="M3 4h2l2.4 11h11l2-8H6.2"/><circle cx="9" cy="19.5" r="1.5"/><circle cx="17" cy="19.5" r="1.5"/>' ),
		'case'      => array( 'Кейс', '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/>' ),
		'book'      => array( 'Книга', '<path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2z"/><path d="M4 19V5M8 7h7"/>' ),
		'faq'       => array( 'Питання', '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 114 2c-.9.6-1.5 1.1-1.5 2.2M12 17h.01"/>' ),
		'news'      => array( 'Новини', '<path d="M4 4h12v16H6a2 2 0 01-2-2zM16 8h4v10a2 2 0 01-2 2h-2"/><path d="M8 8h4M8 12h4M8 16h4"/>' ),
		'person'    => array( 'Людина', '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/>' ),
		'factory'   => array( 'Завод', '<path d="M3 21V10l6 4V10l6 4V5h6v16z"/>' ),
		'badge'     => array( 'Сертифікат', '<circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/>' ),
		'briefcase' => array( 'Вакансії', '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 13h18"/>' ),
	) );
}

/**
 * SVG markup for an icon key (falls back to "arrow").
 *
 * @param string $key Icon key.
 * @return string
 */
function drukar_icon_svg( $key ) {
	$icons = drukar_icons();
	if ( ! isset( $icons[ $key ] ) ) {
		$key = 'arrow';
	}
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">' . $icons[ $key ][1] . '</svg>';
}

/** Small chevron used next to top-level items. */
function drukar_chevron( $class = 'chev', $size = 10 ) {
	return sprintf(
		'<svg class="%1$s" viewBox="0 0 %2$d %2$d" aria-hidden="true"><path d="%3$s" stroke="currentColor" stroke-width="1.7" fill="none"/></svg>',
		esc_attr( $class ),
		(int) $size,
		10 === $size ? 'M1 3l4 4 4-4' : 'M2 5l5 5 5-5'
	);
}

/** Arrow used in buttons. */
function drukar_arrow() {
	return '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 8h11M9 4l4 4-4 4"/></svg>';
}
