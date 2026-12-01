<?php
/**
 * Fallback template.
 *
 * @package drukar
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container" style="padding:64px 32px">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			the_title( '<h1>', '</h1>' );
			the_content();
		endwhile;
	endif;
	?>
</div>
<?php
get_footer();
