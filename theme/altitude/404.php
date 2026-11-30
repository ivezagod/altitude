<?php
/**
 * Page not found.
 *
 * @package Altitude
 */

get_header();
?>
<main id="content" class="plain plain--center">
	<span id="top"></span>
	<p class="eyebrow"><?php esc_html_e( 'Error 404', 'altitude' ); ?></p>
	<h1><?php esc_html_e( 'Off the map.', 'altitude' ); ?></h1>
	<p class="plain__body"><?php esc_html_e( 'This page does not exist, or the trail has moved.', 'altitude' ); ?></p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-magnetic><span><?php esc_html_e( 'Back to base camp', 'altitude' ); ?></span><i>→</i></a></p>
</main>
<?php
get_footer();
