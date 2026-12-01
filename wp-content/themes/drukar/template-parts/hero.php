<?php
/**
 * Hero (перший екран).
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hero">
	<div class="hero__inner">
		<div>
			<div class="eyebrow"><?php drukar_e( 'hero_eyebrow' ); ?></div>
			<h1><?php drukar_e_html( 'hero_title' ); ?></h1>
			<p class="lead"><?php drukar_e_html( 'hero_lead' ); ?></p>
			<div class="hero__btns">
				<a href="<?php echo esc_url( drukar_cta_url() ); ?>" class="btn btn--primary"><?php drukar_e( 'cta' ); ?> <?php echo drukar_arrow(); // phpcs:ignore ?></a>
				<a href="#tds" class="btn btn--ghost"><?php drukar_e( 'hero_tds' ); ?></a>
			</div>
			<div class="stats">
				<div><b><?php drukar_e_html( 'stat_1_big' ); ?></b><span><?php drukar_e( 'stat_1' ); ?></span></div>
				<div><b>±2%</b><span><?php drukar_e( 'stat_2' ); ?></span></div>
				<div><b><?php drukar_e_html( 'stat_3_big' ); ?></b><span><?php drukar_e( 'stat_3' ); ?></span></div>
			</div>
		</div>
		<svg class="hero__art" viewBox="0 0 400 400" fill="none" aria-hidden="true">
      <defs>
        <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3A5BE0"/><stop offset="1" stop-color="#1B2A5E"/></linearGradient>
      </defs>
      <circle cx="200" cy="200" r="170" fill="url(#g1)"/>
      <g stroke="rgba(255,255,255,.14)" stroke-width="2">
        <circle cx="200" cy="200" r="150"/><circle cx="200" cy="200" r="138"/><circle cx="200" cy="200" r="126"/><circle cx="200" cy="200" r="114"/><circle cx="200" cy="200" r="102"/><circle cx="200" cy="200" r="90"/>
      </g>
      <circle cx="200" cy="200" r="70" fill="#fff"/>
      <circle cx="200" cy="200" r="70" stroke="#DCE4FF" stroke-width="10"/>
      <circle cx="200" cy="200" r="22" fill="#0F1A3D"/>
      <path d="M370 200 C 400 200, 400 260, 400 400" stroke="#2341BD" stroke-width="4"/>
      <g font-family="ui-monospace,Menlo,monospace" font-size="11" font-weight="600" fill="#5A6688" letter-spacing="1.5">
        <text x="12" y="30">Ø1.75 ±2%</text><text x="300" y="388">3 KG</text>
      </g>
    </svg>
	</div>
</section>
