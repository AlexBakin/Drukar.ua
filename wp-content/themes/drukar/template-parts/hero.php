<?php
/**
 * Hero (перший екран): слоган + котушка, з якої нитка йде в лінію міні-принтерів.
 *
 * Ілюстрація — статичний inline SVG (без зовнішніх файлів).
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

/*
 * Деталі, які «друкують» міні-принтери. Координати — всередині комірки 58×86,
 * стіл принтера на y = 76. Кожна деталь — інша: так видно, що це різні серійні вироби.
 */
$drukar_parts = array(
	'<path d="M17 76V56h8v12h16v8z"/>', // кронштейн
	'<path fill-rule="evenodd" d="M15 76V58a4 4 0 014-4h20a4 4 0 014 4v18zm10-14a4 4 0 108 0 4 4 0 00-8 0z"/>', // корпус
	'<path d="M26 52h6v4l3 1 3-3 4 4-3 3 1 3h4v6h-4l-1 3 3 3-1 1H16l-1-1 3-3-1-3h-4v-6h4l1-3-3-3 4-4 3 3 3-1z"/>', // шестерня
	'<path d="M10 76v-5h26v-9a6 6 0 1112 0v14z"/>', // промінь дрона
	'<path d="M16 76V56h7v13h12V56h7v20z"/>', // кліпса
	'<path d="M13 76v-8l6-8h20l6 8v8z"/>', // кришка
	'<path d="M20 76V54h18v22zM24 58v14h10V58z" fill-rule="evenodd"/>', // рамка
);
$drukar_cols   = 7;   // принтерів у ряду (останній обрізається краєм — ряд «триває»)
$drukar_rows   = 4;   // рядів угору: колонка c має c+1 принтер (трикутник), обрізано по верху котушки
$drukar_x0     = 478; // перший принтер
$drukar_step_x = 68;
$drukar_bottom = 620; // низ нижнього ряду = низ котушки
$drukar_step_y = 100;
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

		<p class="hero__tagline-m"><?php echo esc_html( str_replace( '|', ' ', drukar_t( 'hero_tagline' ) ) ); ?></p>
		<svg class="hero-art" viewBox="0 228 920 412" fill="none" role="img" aria-label="<?php echo esc_attr( drukar_t( 'hero_art' ) ); ?>">
			<defs>
				<linearGradient id="spoolFill" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3A5BE0"/><stop offset="1" stop-color="#1B2A5E"/></linearGradient>
				<!-- Принтери розчиняються до правого верхнього кута -->
				<linearGradient id="farmFade" gradientUnits="userSpaceOnUse" x1="470" y1="640" x2="920" y2="228">
					<stop offset="0" stop-color="#fff"/>
					<stop offset=".22" stop-color="#fff"/>
					<stop offset=".5" stop-color="#fff" stop-opacity=".3"/>
					<stop offset=".72" stop-color="#fff" stop-opacity="0"/>
				</linearGradient>
				<mask id="farmMask" maskUnits="userSpaceOnUse" x="0" y="228" width="920" height="412">
					<rect x="0" y="228" width="920" height="412" fill="url(#farmFade)"/>
				</mask>
			</defs>

			<!-- Ферма принтерів трикутником: біля котушки 1 принтер, далі вправо колонки вищають -->
			<g mask="url(#farmMask)">
				<?php
				$drukar_feed = function ( $r ) use ( $drukar_bottom, $drukar_step_y ) {
					return $drukar_bottom - 98 - $r * $drukar_step_y;
				};
				// Сходинки живлення по гіпотенузі трикутника + горизонтальна подача на кожен ряд.
				$stairs = 'M452 ' . $drukar_feed( 0 );
				for ( $r = 1; $r < $drukar_rows; $r++ ) {
					$sx      = $drukar_x0 - 5 + $r * $drukar_step_x;
					$stairs .= ' L' . $sx . ' ' . $drukar_feed( $r - 1 ) . ' L' . $sx . ' ' . $drukar_feed( $r );
				}
				?>
				<path d="<?php echo esc_attr( $stairs ); ?>" stroke="#2341BD" stroke-width="2.5" stroke-linejoin="round"/>
				<?php
				for ( $r = 0; $r < $drukar_rows; $r++ ) :
					$top  = $drukar_bottom - 86 - $r * $drukar_step_y;
					$sx   = 0 === $r ? 452 : $drukar_x0 - 5 + $r * $drukar_step_x;
					?>
					<line x1="<?php echo (int) $sx; ?>" y1="<?php echo (int) $drukar_feed( $r ); ?>" x2="920" y2="<?php echo (int) $drukar_feed( $r ); ?>" stroke="#2341BD" stroke-width="2.5"/>
					<?php
					for ( $c = $r; $c < $drukar_cols; $c++ ) :
						$x    = $drukar_x0 + $c * $drukar_step_x;
						$part = $drukar_parts[ ( $c + $r * 3 ) % count( $drukar_parts ) ];
						?>
						<g transform="translate(<?php echo (int) $x; ?> <?php echo (int) $top; ?>)">
							<line x1="29" y1="-12" x2="29" y2="0" stroke="#2341BD" stroke-width="2"/>
							<rect x="1" y="0" width="56" height="86" rx="5" fill="#fff" stroke="#0F1A3D" stroke-width="2.5"/>
							<line x1="7" y1="16" x2="51" y2="16" stroke="#0F1A3D" stroke-width="2.5"/>
							<rect x="<?php echo (int) ( 9 + ( ( $c * 7 + $r * 11 ) % 30 ) ); ?>" y="11" width="12" height="10" rx="2" fill="#2341BD"/>
							<g fill="#2341BD"><?php echo $part; // phpcs:ignore -- static SVG markup above ?></g>
							<rect x="7" y="76" width="44" height="4" rx="1" fill="#0F1A3D"/>
						</g>
					<?php endfor; ?>
				<?php endfor; ?>
			</g>

			<!-- Котушка (на 17% менша), низ = низ нижнього ряду принтерів -->
			<g>
				<circle cx="228" cy="430" r="190" fill="url(#spoolFill)"/>
				<g stroke="rgba(255,255,255,.14)" stroke-width="2">
					<circle cx="228" cy="430" r="170"/><circle cx="228" cy="430" r="157"/><circle cx="228" cy="430" r="144"/><circle cx="228" cy="430" r="131"/><circle cx="228" cy="430" r="118"/><circle cx="228" cy="430" r="105"/><circle cx="228" cy="430" r="92"/>
				</g>
				<circle cx="228" cy="430" r="72" fill="#fff"/>
				<circle cx="228" cy="430" r="72" stroke="#DCE4FF" stroke-width="10"/>
				<circle cx="228" cy="430" r="49" stroke="#C9D3F5" stroke-width="2" stroke-dasharray="5 7"/>
				<circle cx="228" cy="430" r="21" fill="#0F1A3D"/>
			</g>

			<!-- Нитка з котушки в стояк, що живить усі ряди -->
			<path d="M418 430 C 440 430, 452 440, 452 460 L 452 522" stroke="#2341BD" stroke-width="3"/>

			<!-- Слоган у вільному куті трикутника (рядки сходинками під форму ферми) -->
			<text class="hero-art__tagline" x="452" font-family="Unbounded, sans-serif" font-size="19" font-weight="700" fill="#0F1A3D">
				<?php foreach ( explode( '|', drukar_t( 'hero_tagline' ) ) as $i => $line ) : ?>
					<tspan x="452" y="<?php echo (int) ( 266 + $i * 29 ); ?>"<?php echo 0 === $i ? ' fill="#2341BD"' : ''; ?>><?php echo esc_html( $line ); ?></tspan>
				<?php endforeach; ?>
			</text>

			<g font-family="ui-monospace,Menlo,monospace" font-size="13" font-weight="600" fill="#5A6688" letter-spacing="1.5">
				<text x="20" y="252">Ø1.75 ±2%</text>
				<text x="40" y="638">3 KG</text>
				<text x="478" y="638"><?php echo esc_html( drukar_t( 'hero_art_label' ) ); ?></text>
			</g>
		</svg>
	</div>
</section>
