<?php
/**
 * Site header.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php drukar_e( 'skip' ); ?></a>

<header class="header" id="header">
	<div class="container header__row">
		<?php get_template_part( 'template-parts/logo' ); ?>

		<nav class="nav" aria-label="<?php echo esc_attr( drukar_t( 'nav' ) ); ?>">
			<?php drukar_render_desktop_menu( 'primary' ); ?>
		</nav>

		<div class="actions">
			<?php drukar_language_switcher(); ?>
			<a href="<?php echo esc_url( drukar_cta_url() ); ?>" class="btn btn--primary"><?php drukar_e( 'cta' ); ?> <?php echo drukar_arrow(); // phpcs:ignore ?></a>
			<a href="<?php echo esc_url( drukar_shop_url() ); ?>" class="btn btn--shop" target="_blank" rel="noopener" title="<?php echo esc_attr( drukar_t( 'shop' ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 4h2l2.4 11h11l2-8H6.2"/><circle cx="9" cy="19.5" r="1.5"/><circle cx="17" cy="19.5" r="1.5"/></svg><span><?php drukar_e( 'shop' ); ?></span></a>
			<button class="burger" type="button" aria-label="<?php echo esc_attr( drukar_t( 'menu' ) ); ?>" aria-expanded="false" aria-controls="mobile" id="burger"><span></span></button>
		</div>
	</div>
	<div class="header__line" aria-hidden="true"></div>
</header>

<div class="mobile" id="mobile">
	<?php drukar_render_mobile_menu( 'primary' ); ?>
	<div class="m-foot">
		<a href="<?php echo esc_url( drukar_cta_url() ); ?>" class="btn btn--primary"><?php drukar_e( 'cta' ); ?> <?php echo drukar_arrow(); // phpcs:ignore ?></a>
		<a href="<?php echo esc_url( drukar_shop_url() ); ?>" class="btn btn--ghost" target="_blank" rel="noopener"><?php drukar_e( 'shop' ); ?></a>
		<div class="row">
			<?php drukar_language_switcher(); ?>
			<div class="contact"><a href="mailto:<?php echo esc_attr( drukar_email() ); ?>"><b><?php echo esc_html( drukar_email() ); ?></b></a></div>
		</div>
	</div>
</div>

<main id="content">
