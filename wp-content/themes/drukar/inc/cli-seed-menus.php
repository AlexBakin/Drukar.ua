<?php
/**
 * WP-CLI: створює головне меню трьома мовами з assets/data/menu-seed.json.
 *
 *   wp drukar seed-menus            # створити меню UA / EN / PL
 *   wp drukar seed-menus --force    # видалити існуючі й створити заново
 *
 * З Polylang меню прив'язуються до локації «primary» для кожної мови.
 * Без Polylang до локації прив'язується лише українське меню.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

WP_CLI::add_command( 'drukar seed-menus', function ( $args, $assoc ) {
	$data = json_decode( file_get_contents( DRUKAR_DIR . '/assets/data/menu-seed.json' ), true ); // phpcs:ignore
	if ( ! $data ) {
		WP_CLI::error( 'Cannot read menu-seed.json' );
	}
	$force    = ! empty( $assoc['force'] );
	$polylang = function_exists( 'pll_languages_list' );
	$pll      = $polylang ? pll_languages_list( array( 'fields' => 'slug' ) ) : array();
	$locs     = get_theme_mod( 'nav_menu_locations', array() );

	foreach ( $data['languages'] as $lang ) {
		$name     = $data['menu_names'][ $lang ];
		$existing = wp_get_nav_menu_object( $name );
		if ( $existing ) {
			if ( ! $force ) {
				WP_CLI::warning( "Menu “{$name}” exists, skipping (use --force)." );
				continue;
			}
			wp_delete_nav_menu( $existing->term_id );
		}
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			WP_CLI::error( $menu_id->get_error_message() );
		}

		$pos = 0;
		foreach ( $data['items'] as $top ) {
			$top_id = wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'       => $top['title'][ $lang ],
				'menu-item-url'         => '#' . $top['slug'],
				'menu-item-description' => isset( $top['description'] ) ? $top['description'][ $lang ] : '',
				'menu-item-status'      => 'publish',
				'menu-item-position'    => ++$pos,
			) );
			$meta = array(
				'mega_title' => isset( $top['mega_title'] ) ? $top['mega_title'][ $lang ] : '',
				'more_text'  => isset( $top['more'] ) ? $top['more'][ $lang ] : '',
			);
			if ( ! empty( $top['card'] ) ) {
				$c                      = $top['card'];
				$meta['card_tag']       = $c['tag'][ $lang ];
				$meta['card_big']       = $c['big'][ $lang ];
				$meta['card_text']      = $c['text'][ $lang ];
				$meta['card_link_text'] = $c['link'][ $lang ];
				$meta['card_mono']      = $c['mono'];
				$meta['card_size']      = isset( $c['size'] ) ? $c['size'] : '';
			}
			foreach ( $meta as $k => $v ) {
				if ( '' !== $v ) {
					update_post_meta( $top_id, '_drukar_' . $k, $v );
				}
			}
			foreach ( $top['children'] as $child ) {
				$cid = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'       => $child['title'][ $lang ],
					'menu-item-url'         => isset( $child['url'] ) ? $child['url'] : '#' . $top['slug'],
					'menu-item-description' => $child['description'][ $lang ],
					'menu-item-parent-id'   => $top_id,
					'menu-item-status'      => 'publish',
					'menu-item-position'    => ++$pos,
				) );
				update_post_meta( $cid, '_drukar_icon', $child['icon'] );
			}
		}

		if ( $polylang && in_array( $lang, $pll, true ) ) {
			$options = get_option( 'polylang' );
			$options['nav_menus'][ get_stylesheet() ]['primary'][ $lang ] = $menu_id;
			update_option( 'polylang', $options );
			if ( function_exists( 'pll_default_language' ) && pll_default_language() === $lang ) {
				$locs['primary'] = $menu_id;
			}
		} elseif ( 'uk' === $lang ) {
			$locs['primary'] = $menu_id;
		}
		WP_CLI::log( "Created “{$name}” (#{$menu_id})." );
	}
	set_theme_mod( 'nav_menu_locations', $locs );
	WP_CLI::success( 'Done. Edit menus in Appearance → Menus.' );
} );
