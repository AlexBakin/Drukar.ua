<?php
/**
 * Logo: custom logo from Customizer, otherwise SVG placeholder + wordmark.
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
		<svg class="logo__mark" viewBox="0 0 40 40" fill="none" aria-hidden="true">
			<circle cx="20" cy="20" r="18" stroke="#2341BD" stroke-width="3.2"/>
			<circle cx="20" cy="20" r="11.5" stroke="#2341BD" stroke-width="1.6" stroke-dasharray="2.5 2.5"/>
			<circle cx="20" cy="20" r="4.5" fill="#2341BD"/>
		</svg>
		<span class="logo__word">DRUKAR</span>
	<?php endif; ?>
</a>
