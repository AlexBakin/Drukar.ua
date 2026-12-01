<?php
/**
 * Front page: поки лише перший екран, щоб бачити шапку в контексті.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/hero' );
get_footer();
