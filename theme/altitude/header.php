<?php
/**
 * Site header: document head, scroll progress bar, custom cursor and navigation.
 *
 * @package Altitude
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'altitude' ); ?></a>
<div class="progress" aria-hidden="true"></div>
<div class="cursor" aria-hidden="true"><span></span></div>
<header class="nav">
	<a class="nav__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">ALTITUDE<sup>®</sup></a>
	<button class="nav__toggle" aria-label="<?php esc_attr_e( 'Menu', 'altitude' ); ?>" aria-expanded="false" aria-controls="site-menu"><i></i><i></i></button>
	<nav class="nav__links" id="site-menu" aria-label="<?php esc_attr_e( 'Primary', 'altitude' ); ?>">
		<?php foreach ( altitude_nav_links() as $altitude_link ) : ?>
			<a href="<?php echo esc_url( $altitude_link['url'] ); ?>"><?php echo esc_html( $altitude_link['label'] ); ?></a>
		<?php endforeach; ?>
		<a class="nav__cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" data-magnetic><?php esc_html_e( 'Plan a climb', 'altitude' ); ?></a>
	</nav>
</header>
