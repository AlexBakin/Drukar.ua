<?php
/**
 * Primary menu: data tree + desktop mega menu + mobile accordion.
 *
 * Меню береться з локації "primary". З Polylang кожна мова має своє меню,
 * і get_nav_menu_locations() автоматично повертає меню поточної мови.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/** Meta keys stored on nav_menu_item posts (see inc/menu-fields.php). */
function drukar_menu_meta_keys() {
	return array( 'icon', 'mega_title', 'more_text', 'card_tag', 'card_big', 'card_text', 'card_link_text', 'card_link_url', 'card_mono', 'card_size' );
}

/**
 * Two-level tree of the menu assigned to a location.
 *
 * @param string $location Theme location.
 * @return array[] Top-level items, each with 'item', 'meta', 'children'.
 */
function drukar_menu_tree( $location = 'primary' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ], array( 'update_post_term_cache' => false ) );
	if ( empty( $items ) ) {
		return array();
	}
	_wp_menu_item_classes_by_context( $items ); // current-menu-item etc.

	$by_id = array();
	foreach ( $items as $item ) {
		$meta = array();
		foreach ( drukar_menu_meta_keys() as $key ) {
			$meta[ $key ] = (string) get_post_meta( $item->ID, '_drukar_' . $key, true );
		}
		$by_id[ $item->ID ] = array( 'item' => $item, 'meta' => $meta, 'children' => array() );
	}
	$tree = array();
	foreach ( $items as $item ) {
		$parent = (int) $item->menu_item_parent;
		if ( $parent && isset( $by_id[ $parent ] ) ) {
			$by_id[ $parent ]['children'][] = &$by_id[ $item->ID ];
		} elseif ( ! $parent ) {
			$tree[] = &$by_id[ $item->ID ];
		}
	}
	return $tree;
}

/** href + target/rel attributes for a menu item. */
function drukar_link_attrs( $item ) {
	$out = ' href="' . esc_url( $item->url ) . '"';
	if ( ! empty( $item->target ) ) {
		$out .= ' target="' . esc_attr( $item->target ) . '" rel="noopener"';
	}
	return $out;
}

/** True when the item (or one of its descendants) is the current page. */
function drukar_is_current( $item ) {
	$c = (array) $item->classes;
	return in_array( 'current-menu-item', $c, true ) || in_array( 'current-menu-ancestor', $c, true ) || in_array( 'current-menu-parent', $c, true );
}

/** Desktop navigation with mega panels. */
function drukar_render_desktop_menu( $location = 'primary' ) {
	$tree = drukar_menu_tree( $location );
	if ( ! $tree ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			echo '<p class="nav__empty"><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Призначте меню для «Головне меню (шапка)»', 'drukar' ) . '</a></p>';
		}
		return;
	}
	echo '<ul class="nav__list">';
	foreach ( $tree as $node ) {
		$item  = $node['item'];
		$m     = $node['meta'];
		$has   = ! empty( $node['children'] );
		$class = 'nav__item' . ( $has ? ' has-mega' : '' ) . ( drukar_is_current( $item ) ? ' current-menu-item' : '' );

		echo '<li class="' . esc_attr( $class ) . '">';
		echo '<a class="nav__link"' . drukar_link_attrs( $item ) . ( $has ? ' aria-haspopup="true" aria-expanded="false"' : '' ) . '>';
		echo esc_html( $item->title );
		if ( $has ) {
			echo drukar_chevron(); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</a>';

		if ( $has ) {
			echo '<div class="mega"><div class="mega__inner">';

			// Intro column: kicker = item title, heading = mega_title, text = item description.
			echo '<div class="mega__intro"><div class="kicker">' . esc_html( $item->title ) . '</div>';
			if ( $m['mega_title'] ) {
				echo '<h3>' . esc_html( $m['mega_title'] ) . '</h3>';
			}
			if ( $item->description ) {
				echo '<p>' . esc_html( $item->description ) . '</p>';
			}
			if ( $m['more_text'] ) {
				echo '<a class="more"' . drukar_link_attrs( $item ) . '>' . esc_html( $m['more_text'] ) . ' →</a>';
			}
			echo '</div>';

			// Links.
			echo '<div class="mega__links">';
			foreach ( $node['children'] as $child ) {
				$ci = $child['item'];
				echo '<a' . drukar_link_attrs( $ci ) . ( drukar_is_current( $ci ) ? ' class="is-current" aria-current="page"' : '' ) . '>';
				echo '<div class="ico">' . drukar_icon_svg( $child['meta']['icon'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
				echo '<div><b>' . esc_html( $ci->title ) . '</b>';
				if ( $ci->description ) {
					echo '<span>' . esc_html( $ci->description ) . '</span>';
				}
				echo '</div></a>';
			}
			echo '</div>';

			// Feature card (optional).
			if ( $m['card_big'] || $m['card_text'] ) {
				$size = in_array( $m['card_size'], array( 'm', 's' ), true ) ? ' mega__card--' . $m['card_size'] : '';
				echo '<div class="mega__card' . esc_attr( $size ) . '">';
				if ( $m['card_tag'] ) {
					echo '<div class="tag">' . esc_html( $m['card_tag'] ) . '</div>';
				}
				if ( $m['card_big'] ) {
					echo '<div class="big">' . esc_html( $m['card_big'] ) . '</div>';
				}
				if ( $m['card_text'] ) {
					echo '<p>' . esc_html( $m['card_text'] ) . '</p>';
				}
				if ( $m['card_link_text'] ) {
					$url = $m['card_link_url'] ? $m['card_link_url'] : drukar_cta_url();
					echo '<a class="cta" href="' . esc_url( $url ) . '">' . esc_html( $m['card_link_text'] ) . ' →</a>';
				}
				if ( $m['card_mono'] ) {
					echo '<div class="mono">' . esc_html( $m['card_mono'] ) . '</div>';
				}
				echo '</div>';
			}
			echo '</div></div>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/** Mobile accordion menu. */
function drukar_render_mobile_menu( $location = 'primary' ) {
	foreach ( drukar_menu_tree( $location ) as $i => $node ) {
		$item = $node['item'];
		echo '<div class="m-acc">';
		if ( empty( $node['children'] ) ) {
			echo '<a' . drukar_link_attrs( $item ) . '>' . esc_html( $item->title ) . '</a>';
		} else {
			$pid = 'm-acc-' . (int) $i;
			echo '<button type="button" aria-expanded="false" aria-controls="' . esc_attr( $pid ) . '">' . esc_html( $item->title ) . drukar_chevron( '', 14 ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<div class="m-acc__panel" id="' . esc_attr( $pid ) . '"><div>';
			echo '<a' . drukar_link_attrs( $item ) . '>' . esc_html( $node['meta']['more_text'] ? $node['meta']['more_text'] : $item->title ) . '</a>';
			foreach ( $node['children'] as $child ) {
				echo '<a' . drukar_link_attrs( $child['item'] ) . '>' . esc_html( $child['item']->title ) . '</a>';
			}
			echo '</div></div>';
		}
		echo '</div>';
	}
}
