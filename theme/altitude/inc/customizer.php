<?php
/**
 * Home page text, editable under Appearance > Customize > Altitude home page.
 *
 * @package Altitude
 */

/**
 * Every editable string: setting id => [ label, default, control type ].
 *
 * Keeping the defaults here means the templates and the Customizer can
 * never disagree about them.
 *
 * @return array<string,array{0:string,1:string,2:string}>
 */
function altitude_text_settings() {
	return array(
		'hero_eyebrow'  => array( __( 'Hero: small line above the headline', 'altitude' ), __( 'Guided mountain expeditions · Est. 2011', 'altitude' ), 'text' ),
		'hero_line_1'   => array( __( 'Hero: headline line 1', 'altitude' ), __( 'Go where', 'altitude' ), 'text' ),
		'hero_line_2'   => array( __( 'Hero: headline line 2', 'altitude' ), __( 'the map', 'altitude' ), 'text' ),
		'hero_line_3'   => array( __( 'Hero: headline line 3 (accent)', 'altitude' ), __( 'runs out.', 'altitude' ), 'text' ),
		'hero_text'     => array( __( 'Hero: introduction', 'altitude' ), __( 'Small teams, patient guides and routes that most people only see in photographs.', 'altitude' ), 'textarea' ),
		'manifesto'     => array( __( 'Manifesto paragraph', 'altitude' ), __( 'We believe the best days of your life are spent slightly out of breath. So we take small teams to high places, move slowly, and let the mountain set the schedule.', 'altitude' ), 'textarea' ),
		'contact_email' => array( __( 'Contact email address', 'altitude' ), 'hello@example.com', 'email' ),
		'contact_note'  => array( __( 'Contact: note under the button', 'altitude' ), __( 'Replies within two days', 'altitude' ), 'text' ),
	);
}

/**
 * Registers the section, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function altitude_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'altitude_home',
		array(
			'title'    => __( 'Altitude home page', 'altitude' ),
			'priority' => 30,
		)
	);

	foreach ( altitude_text_settings() as $id => $setting ) {
		list( $label, $default, $type ) = $setting;

		$wp_customize->add_setting(
			"altitude_$id",
			array(
				'default'           => $default,
				'sanitize_callback' => 'email' === $type ? 'sanitize_email' : 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			"altitude_$id",
			array(
				'label'   => $label,
				'section' => 'altitude_home',
				'type'    => $type,
			)
		);
	}
}
add_action( 'customize_register', 'altitude_customize_register' );

/**
 * Returns one home page string, falling back to its default.
 *
 * @param string $id Setting id without the `altitude_` prefix.
 * @return string
 */
function altitude_text( $id ) {
	$settings = altitude_text_settings();
	$default  = isset( $settings[ $id ] ) ? $settings[ $id ][1] : '';

	return (string) get_theme_mod( "altitude_$id", $default );
}
