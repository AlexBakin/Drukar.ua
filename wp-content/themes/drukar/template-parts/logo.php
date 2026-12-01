<?php
/**
 * Logo: custom logo from Customizer, otherwise the DRUKAR logo from assets/img.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
?>
<a href="<?php echo esc_url( $home ); ?>" class="logo" aria-label="<?php echo esc_attr( drukar_t( 'home' ) ); ?>">
	<?php
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) :
		echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'logo__img', 'alt' => 'DRUKAR' ) );
	else :
		?>
		<img class="logo__img" src="<?php echo esc_url( DRUKAR_URI . '/assets/img/drukar-logo.webp' ); ?>" width="320" height="160" alt="DRUKAR">
	<?php endif; ?>
</a>
