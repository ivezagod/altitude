<?php
/**
 * Front-end assets.
 *
 * @package Altitude
 */

/**
 * Loads the stylesheet and the single script that drives all motion.
 *
 * The script is deferred and printed in the footer so it never blocks rendering.
 */
function altitude_enqueue_assets() {
	wp_enqueue_style( 'altitude', get_stylesheet_uri(), array(), ALTITUDE_VERSION );

	wp_enqueue_script(
		'altitude',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		ALTITUDE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'altitude_enqueue_assets' );

/**
 * Preloads the display font so the headline does not flash in a fallback face.
 */
function altitude_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/Manrope-VariableFont_wght.woff2' ) )
	);
}
add_action( 'wp_head', 'altitude_preload_font', 1 );

/**
 * Marks the document as script-enabled before first paint.
 *
 * Reveal animations only hide content under the `.js` class, so the page
 * stays fully readable when JavaScript is unavailable.
 */
function altitude_js_flag() {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'altitude_js_flag', 0 );
