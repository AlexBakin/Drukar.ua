<?php
/**
 * Hero (перший екран): слоган + котушка, з якої нитка йде в лінію міні-принтерів.
 *
 * Ілюстрація — inline SVG (без зовнішніх файлів), анімація в CSS (.hero-art …),
 * вимикається при prefers-reduced-motion.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/*
 * Деталі, які «друкують» міні-принтери. Координати — всередині комірки 58×86,
 * стіл принтера на y = 76. Кожна деталь — інша: так видно, що це різні серійні вироби.
 */
$drukar_parts = array(
	// Кронштейн (L).
	'<path d="M17 76V56h8v12h16v8z"/>',
	// Корпус з отвором.
	'<path fill-rule="evenodd" d="M15 76V58a4 4 0 014-4h20a4 4 0 014 4v18zm10-14a4 4 0 108 0 4 4 0 00-8 0z"/>',
	// Шестерня.
	'<path d="M26 54h6v4l3 1 3-3 4 4-3 3 1 3h4v6h-4l-1 3 3 3-4 4-3-3-3 1v4h-6v-4l-3-1-3 3-4-4 3-3-1-3h-4v-6h4l1-3-3-3 4-4 3 3 3-1z" transform="translate(0 -4) scale(1 0.93) translate(0 6)"/>',
	// Промінь дрона з посадкою мотора.
	'<path d="M10 76v-5h26v-9a6 6 0 1112 0v14z"/>',
	// Кліпса / тримач.
	'<path d="M16 76V56h7v13h12V56h7v20z"/>',
	// Кришка.
	'<path d="M13 76v-8l6-8h20l6 8v8z"/>',
);
$drukar_x0   = 530; // перший принтер
$drukar_step = 66;  // крок між принтерами
?>
<section class="hero">
	<div class="hero__inner">
		<div class="hero__text">
			<div class="eyebrow"><?php drukar_e( 'hero_eyebrow' ); ?></div>
			<h1><?php drukar_e_html( 'hero_slogan' ); ?></h1>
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

		<svg class="hero-art" viewBox="0 0 920 640" fill="none" role="img" aria-label="<?php echo esc_attr( drukar_t( 'hero_art' ) ); ?>">
			<defs>
				<linearGradient id="spoolFill" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3A5BE0"/><stop offset="1" stop-color="#1B2A5E"/></linearGradient>
			</defs>

			<!-- Котушка -->
			<g class="hero-art__spool">
				<circle cx="270" cy="250" r="230" fill="url(#spoolFill)"/>
				<g stroke="rgba(255,255,255,.14)" stroke-width="2">
					<circle cx="270" cy="250" r="205"/><circle cx="270" cy="250" r="190"/><circle cx="270" cy="250" r="175"/><circle cx="270" cy="250" r="160"/><circle cx="270" cy="250" r="145"/><circle cx="270" cy="250" r="130"/><circle cx="270" cy="250" r="115"/>
				</g>
				<circle cx="270" cy="250" r="88" fill="#fff"/>
				<circle cx="270" cy="250" r="88" stroke="#DCE4FF" stroke-width="12"/>
				<g class="hero-art__hub">
					<circle cx="270" cy="250" r="60" stroke="#C9D3F5" stroke-width="2" stroke-dasharray="6 8"/>
					<rect x="266" y="168" width="8" height="18" rx="2" fill="#2341BD"/>
				</g>
				<circle cx="270" cy="250" r="26" fill="#0F1A3D"/>
			</g>

			<!-- Нитка: з котушки вниз і вправо, в лінію принтерів -->
			<path id="filamentPath" class="hero-art__thread" d="M500 250 C 520 250, 520 280, 520 320 L 520 468 C 520 488, 532 496, 552 496 L 920 496" stroke="#2341BD" stroke-width="3.5"/>
			<path class="hero-art__flow" d="M500 250 C 520 250, 520 280, 520 320 L 520 468 C 520 488, 532 496, 552 496 L 920 496" stroke="#8FA3FF" stroke-width="3.5" stroke-linecap="round"/>

			<!-- Лінія міні-принтерів ≈ 1/5 висоти -->
			<g class="hero-art__line">
				<?php
				foreach ( $drukar_parts as $i => $part ) :
					$x = $drukar_x0 + $i * $drukar_step;
					?>
					<g transform="translate(<?php echo (int) $x; ?> 508)" style="--d:<?php echo esc_attr( number_format( $i * 0.45, 2 ) ); ?>s">
						<line x1="29" y1="-12" x2="29" y2="0" stroke="#2341BD" stroke-width="2.5"/>
						<rect x="1" y="0" width="56" height="86" rx="5" fill="#fff" stroke="#0F1A3D" stroke-width="2.5"/>
						<line x1="7" y1="16" x2="51" y2="16" stroke="#0F1A3D" stroke-width="2.5"/>
						<g class="hero-art__head"><rect x="9" y="11" width="12" height="10" rx="2" fill="#2341BD"/><path d="M13 21h4l-2 4z" fill="#0F1A3D"/></g>
						<g class="hero-art__part" fill="#2341BD"><?php echo $part; // phpcs:ignore -- static SVG markup above ?></g>
						<rect x="7" y="76" width="44" height="4" rx="1" fill="#0F1A3D"/>
					</g>
				<?php endforeach; ?>
				<line x1="<?php echo (int) ( $drukar_x0 - 4 ); ?>" y1="606" x2="920" y2="606" stroke="#C9D3F5" stroke-width="2" stroke-dasharray="2 6"/>
			</g>

			<g font-family="ui-monospace,Menlo,monospace" font-size="13" font-weight="600" fill="#5A6688" letter-spacing="1.5">
				<text x="20" y="28">Ø1.75 ±2%</text>
				<text x="384" y="520">3 KG</text>
				<text x="530" y="634"><?php echo esc_html( drukar_t( 'hero_art_label' ) ); ?></text>
			</g>
		</svg>
	</div>
</section>
