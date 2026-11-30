<?php
/**
 * Altitude theme bootstrap.
 *
 * Each concern lives in its own file under /inc so it can be read and changed in isolation.
 *
 * @package Altitude
 */

define( 'ALTITUDE_VERSION', wp_get_theme()->get( 'Version' ) );

require get_theme_file_path( 'inc/setup.php' );         // Theme supports, menus, text domain.
require get_theme_file_path( 'inc/enqueue.php' );       // Styles and scripts.
require get_theme_file_path( 'inc/expeditions.php' );   // "Expedition" post type, its fields and starter content.
require get_theme_file_path( 'inc/customizer.php' );    // Editable home page text (Appearance > Customize).
require get_theme_file_path( 'inc/template-tags.php' ); // Small helpers used by the templates.
