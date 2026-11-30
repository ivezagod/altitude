<?php
/**
 * Helpers used by the templates.
 *
 * @package Altitude
 */

/**
 * URL of a bundled photo in assets/img, or '' when the file is absent.
 *
 * Lets the theme ship without photos: every slot falls back to generated
 * artwork until a file with the right name is added.
 *
 * @param string $name File name without extension, e.g. "hero" or "trip-1".
 * @return string
 */
function altitude_img( $name ) {
	foreach ( array( 'jpg', 'jpeg', 'webp', 'png' ) as $ext ) {
		$rel = "assets/img/$name.$ext";
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			return get_theme_file_uri( $rel );
		}
	}
	return '';
}

/**
 * Prints a photo layer for a slot. Prints nothing when there is no photo.
 *
 * @param string $url Image URL.
 */
function altitude_photo( $url ) {
	if ( $url ) {
		printf( '<div class="photo" style="background-image:url(\'%s\')"></div>', esc_url( $url ) );
	}
}

/**
 * Builds a jagged mountain ridge as an SVG path (viewBox 0 0 1200 400).
 *
 * Seeded, so the same seed always draws the same ridge.
 *
 * @param int $seed   Any integer.
 * @param int $base   Baseline height of the ridge.
 * @param int $amp    How tall the peaks may get.
 * @param int $points Number of vertices.
 * @return string Path data.
 */
function altitude_ridge( $seed, $base = 220, $amp = 140, $points = 26 ) {
	mt_srand( $seed );
	$d = 'M0,400 ';
	for ( $i = 0; $i <= $points; $i++ ) {
		$x    = round( 1200 * $i / $points );
		$peak = sin( $i / $points * M_PI * ( 2 + $seed % 3 ) + $seed ) * 0.5 + 0.5;
		$y    = round( $base - $peak * $amp * 0.6 - mt_rand( 0, (int) ( $amp * 0.4 ) ) + ( $i % 2 ) * mt_rand( 10, 45 ) );
		$d   .= "L$x,$y ";
	}
	mt_srand(); // Hand the generator back in a random state.
	return $d . 'L1200,400 Z';
}

/**
 * Prints a picture slot: generated artwork with an optional photo on top.
 *
 * @param int    $seed Varies the artwork between slots.
 * @param string $url  Photo URL, or '' for artwork only.
 */
function altitude_art( $seed, $url = '' ) {
	?>
	<div class="art" style="--h:<?php echo (int) ( ( $seed * 47 ) % 360 ); ?>">
		<span class="art__sun"></span>
		<svg class="art__ridge art__ridge--far" viewBox="0 0 1200 400" preserveAspectRatio="none" aria-hidden="true"><path d="<?php echo esc_attr( altitude_ridge( $seed + 11, 200, 170 ) ); ?>"/></svg>
		<svg class="art__ridge art__ridge--near" viewBox="0 0 1200 400" preserveAspectRatio="none" aria-hidden="true"><path d="<?php echo esc_attr( altitude_ridge( $seed + 3, 290, 150 ) ); ?>"/></svg>
		<?php altitude_photo( $url ); ?>
	</div>
	<?php
}

/**
 * Photo for an expedition: its featured image, else its bundled starter photo.
 *
 * @param int    $post_id Expedition ID.
 * @param string $size    Registered image size.
 * @return string URL or ''.
 */
function altitude_expedition_image( $post_id, $size = 'altitude-card' ) {
	$url = get_the_post_thumbnail_url( $post_id, $size );
	if ( $url ) {
		return $url;
	}

	$slot = get_post_meta( $post_id, '_altitude_slot', true );
	return $slot ? altitude_img( $slot ) : '';
}

/**
 * The fact pills for an expedition, skipping any left empty.
 *
 * @param int $post_id Expedition ID.
 * @return string[]
 */
function altitude_expedition_facts( $post_id ) {
	return array_filter(
		array(
			get_post_meta( $post_id, '_altitude_height', true ),
			get_post_meta( $post_id, '_altitude_duration', true ),
			get_post_meta( $post_id, '_altitude_grade', true ),
		)
	);
}

/**
 * Links for the header: the assigned "Primary menu", else the page sections.
 *
 * @return array<int,array{url:string,label:string}>
 */
function altitude_nav_links() {
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['primary'] ) ) {
		$items = wp_get_nav_menu_items( $locations['primary'] );
		if ( $items ) {
			return array_map(
				function ( $item ) {
					return array(
						'url'   => $item->url,
						'label' => $item->title,
					);
				},
				$items
			);
		}
	}

	return array(
		array( 'url' => home_url( '/#manifesto' ), 'label' => __( 'Manifesto', 'altitude' ) ),
		array( 'url' => home_url( '/#expeditions' ), 'label' => __( 'Expeditions', 'altitude' ) ),
		array( 'url' => home_url( '/#approach' ), 'label' => __( 'Approach', 'altitude' ) ),
		array( 'url' => home_url( '/#gallery' ), 'label' => __( 'Gallery', 'altitude' ) ),
	);
}
