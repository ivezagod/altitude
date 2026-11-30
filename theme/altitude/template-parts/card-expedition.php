<?php
/**
 * One expedition card in the sideways-scrolling track on the home page.
 *
 * Expects to run inside The Loop. `$args['index']` is the card's position.
 *
 * @package Altitude
 */

$altitude_index = isset( $args['index'] ) ? (int) $args['index'] : 0;
?>
<article class="card" data-tilt>
	<?php altitude_art( $altitude_index + 1, altitude_expedition_image( get_the_ID() ) ); ?>
	<span class="card__num"><?php echo esc_html( sprintf( '%02d', $altitude_index + 1 ) ); ?></span>
	<div class="card__body">
		<p class="card__region"><?php echo esc_html( get_post_meta( get_the_ID(), '_altitude_region', true ) ); ?></p>
		<h3><a class="card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<ul>
			<?php foreach ( altitude_expedition_facts( get_the_ID() ) as $altitude_fact ) : ?>
				<li><?php echo esc_html( $altitude_fact ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</article>
