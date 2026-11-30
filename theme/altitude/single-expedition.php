<?php
/**
 * A single expedition.
 *
 * WordPress picks this file automatically for the "expedition" post type
 * (template hierarchy: single-{post_type}.php).
 *
 * @package Altitude
 */

get_header();

while ( have_posts() ) :
	the_post();

	$altitude_facts = array(
		__( 'Region', 'altitude' )        => get_post_meta( get_the_ID(), '_altitude_region', true ),
		__( 'Highest point', 'altitude' ) => get_post_meta( get_the_ID(), '_altitude_height', true ),
		__( 'Duration', 'altitude' )      => get_post_meta( get_the_ID(), '_altitude_duration', true ),
		__( 'Difficulty', 'altitude' )    => get_post_meta( get_the_ID(), '_altitude_grade', true ),
	);
	$altitude_prev  = get_previous_post();
	$altitude_next  = get_next_post();
	?>
	<main id="content">
	<span id="top"></span>
	<article <?php post_class( 'xp' ); ?>>
		<header class="xp__hero">
			<?php altitude_art( get_the_ID() % 9 + 1, altitude_expedition_image( get_the_ID(), 'altitude-hero' ) ); ?>
			<div class="xp__heading">
				<p class="eyebrow"><a href="<?php echo esc_url( home_url( '/#expeditions' ) ); ?>"><?php esc_html_e( '← All expeditions', 'altitude' ); ?></a></p>
				<h1 class="xp__title"><span class="line"><span data-split><?php the_title(); ?></span></span></h1>
			</div>
		</header>

		<div class="xp__layout">
			<dl class="xp__facts" data-reveal>
				<?php foreach ( array_filter( $altitude_facts ) as $altitude_label => $altitude_value ) : ?>
					<div><dt><?php echo esc_html( $altitude_label ); ?></dt><dd><?php echo esc_html( $altitude_value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>

			<div class="xp__body" data-reveal>
				<?php if ( has_excerpt() ) : ?>
					<p class="xp__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<?php the_content(); ?>
				<p><a class="btn btn--ember" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" data-magnetic><span><?php esc_html_e( 'Ask about this route', 'altitude' ); ?></span><i>→</i></a></p>
			</div>
		</div>

		<nav class="xp__nav" aria-label="<?php esc_attr_e( 'More expeditions', 'altitude' ); ?>">
			<?php if ( $altitude_prev ) : ?>
				<a href="<?php echo esc_url( get_permalink( $altitude_prev ) ); ?>"><small><?php esc_html_e( 'Previous', 'altitude' ); ?></small><?php echo esc_html( get_the_title( $altitude_prev ) ); ?></a>
			<?php else : ?>
				<span></span>
			<?php endif; ?>
			<?php if ( $altitude_next ) : ?>
				<a class="xp__next" href="<?php echo esc_url( get_permalink( $altitude_next ) ); ?>"><small><?php esc_html_e( 'Next', 'altitude' ); ?></small><?php echo esc_html( get_the_title( $altitude_next ) ); ?></a>
			<?php endif; ?>
		</nav>
	</article>
	</main>
	<?php
endwhile;

get_footer();
