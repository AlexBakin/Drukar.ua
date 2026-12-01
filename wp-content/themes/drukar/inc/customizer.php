<?php
/**
 * Customizer: B2B Shop URL, quote (КП) URL, e-mail.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'drukar_header', array( 'title' => __( 'DRUKAR: шапка', 'drukar' ), 'priority' => 30 ) );
	$fields = array(
		'drukar_shop_url' => array( __( 'Посилання B2B Shop', 'drukar' ), 'https://shop.drukar.ua', 'esc_url_raw', 'url' ),
		'drukar_cta_url'  => array( __( 'Посилання кнопки «Отримати КП» (порожньо = #quote на головній)', 'drukar' ), '', 'esc_url_raw', 'url' ),
		'drukar_email'    => array( __( 'E-mail у мобільному меню', 'drukar' ), 'office@drukar.ua', 'sanitize_email', 'email' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $f[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'drukar_header', 'type' => $f[3] ) );
	}
} );

/** URL of the quote form, in the current language. */
function drukar_cta_url() {
	$url = get_theme_mod( 'drukar_cta_url', '' );
	if ( $url ) {
		return $url;
	}
	$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	return trailingslashit( $home ) . '#quote';
}

function drukar_shop_url() {
	return get_theme_mod( 'drukar_shop_url', 'https://shop.drukar.ua' );
}

function drukar_email() {
	return get_theme_mod( 'drukar_email', 'office@drukar.ua' );
}
