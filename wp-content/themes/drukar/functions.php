<?php
/**
 * DRUKAR theme bootstrap.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

define( 'DRUKAR_VERSION', '0.1.0' );
define( 'DRUKAR_DIR', get_template_directory() );
define( 'DRUKAR_URI', get_template_directory_uri() );

require DRUKAR_DIR . '/inc/i18n.php';
require DRUKAR_DIR . '/inc/icons.php';
require DRUKAR_DIR . '/inc/menu.php';
require DRUKAR_DIR . '/inc/menu-fields.php';
require DRUKAR_DIR . '/inc/language-switcher.php';
require DRUKAR_DIR . '/inc/customizer.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require DRUKAR_DIR . '/inc/cli-seed-menus.php';
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array( 'height' => 40, 'width' => 200, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	register_nav_menus( array(
		'primary' => __( 'Головне меню (шапка)', 'drukar' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'drukar-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Unbounded:wght@600;700&display=swap', array(), null );
	wp_enqueue_style( 'drukar-main', DRUKAR_URI . '/assets/css/main.css', array( 'drukar-fonts' ), DRUKAR_VERSION );
	wp_enqueue_script( 'drukar-header', DRUKAR_URI . '/assets/js/header.js', array(), DRUKAR_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );
