<?php
/**
 * Extra fields on menu items (Appearance → Menus):
 * icon for sub-items; heading, "more" link and feature card for top-level items.
 *
 * Опис пункту береться зі стандартного поля «Опис» (увімкніть його в «Параметрах екрана»).
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/** Field definitions: key => [label, type, depth (0 top / 1 sub / null both)]. */
function drukar_menu_fields() {
	return array(
		'icon'           => array( __( 'Іконка (для підпункту)', 'drukar' ), 'icon', 1 ),
		'mega_title'     => array( __( 'Заголовок мега-меню', 'drukar' ), 'text', 0 ),
		'more_text'      => array( __( 'Текст посилання «Весь розділ»', 'drukar' ), 'text', 0 ),
		'card_tag'       => array( __( 'Картка: надзаголовок', 'drukar' ), 'text', 0 ),
		'card_big'       => array( __( 'Картка: велика цифра / фраза', 'drukar' ), 'text', 0 ),
		'card_text'      => array( __( 'Картка: текст', 'drukar' ), 'textarea', 0 ),
		'card_link_text' => array( __( 'Картка: текст посилання', 'drukar' ), 'text', 0 ),
		'card_link_url'  => array( __( 'Картка: URL (порожньо = форма КП)', 'drukar' ), 'url', 0 ),
		'card_mono'      => array( __( 'Картка: технічний підпис', 'drukar' ), 'text', 0 ),
		'card_size'      => array( __( 'Картка: розмір великого тексту', 'drukar' ), 'size', 0 ),
	);
}

add_action( 'wp_nav_menu_item_custom_fields', function ( $item_id, $item, $depth ) {
	wp_nonce_field( 'drukar_menu_fields', 'drukar_menu_fields_nonce', false );
	echo '<div class="drukar-fields" style="clear:both;margin:8px 0;padding:10px 12px;background:#f3f5fb;border-left:3px solid #2341BD">';
	echo '<strong style="display:block;margin-bottom:6px">DRUKAR</strong>';
	foreach ( drukar_menu_fields() as $key => $def ) {
		list( $label, $type, $for_depth ) = $def;
		if ( null !== $for_depth && (int) $for_depth !== min( (int) $depth, 1 ) ) {
			continue;
		}
		$name  = 'drukar_' . $key . '[' . (int) $item_id . ']';
		$id    = 'drukar-' . $key . '-' . (int) $item_id;
		$value = get_post_meta( $item_id, '_drukar_' . $key, true );
		echo '<p class="description description-wide"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '<br>';
		if ( 'icon' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat">';
			foreach ( drukar_icons() as $k => $icon ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $value, $k, false ) . '>' . esc_html( $icon[0] . ' (' . $k . ')' ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'size' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat">';
			foreach ( array( '' => 'L — цифра', 'm' => 'M — коротка фраза', 's' => 'S — заголовок статті' ) as $k => $l ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $value, $k, false ) . '>' . esc_html( $l ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'textarea' === $type ) {
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat" rows="2">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input type="' . ( 'url' === $type ? 'url' : 'text' ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat" value="' . esc_attr( $value ) . '">';
		}
		echo '</label></p>';
	}
	echo '</div>';
}, 10, 3 );

add_action( 'wp_update_nav_menu_item', function ( $menu_id, $item_id ) {
	if ( ! isset( $_POST['drukar_menu_fields_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['drukar_menu_fields_nonce'] ), 'drukar_menu_fields' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	foreach ( drukar_menu_fields() as $key => $def ) {
		if ( ! isset( $_POST[ 'drukar_' . $key ][ $item_id ] ) ) {
			continue;
		}
		$raw   = wp_unslash( $_POST[ 'drukar_' . $key ][ $item_id ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$value = 'url' === $def[1] ? esc_url_raw( $raw ) : ( 'textarea' === $def[1] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw ) );
		if ( '' === $value ) {
			delete_post_meta( $item_id, '_drukar_' . $key );
		} else {
			update_post_meta( $item_id, '_drukar_' . $key, $value );
		}
	}
}, 10, 2 );
