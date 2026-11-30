<?php
/**
 * Theme setup.
 *
 * @package Altitude
 */

/**
 * Registers what the theme supports and the menu location it offers.
 */
function altitude_setup() {
	load_theme_textdomain( 'altitude', get_theme_file_path( 'languages' ) );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	// Card and hero crops, so uploaded photos are served at a sensible size.
	add_image_size( 'altitude-card', 900, 1200, true );
	add_image_size( 'altitude-hero', 2400, 1400, false );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'altitude' ),
		)
	);
}
add_action( 'after_setup_theme', 'altitude_setup' );
