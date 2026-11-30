<?php
/**
 * The "Expedition" content type.
 *
 * Expeditions are managed in the WordPress admin like posts. Each one has a
 * title, a description, a featured image and four short facts (region,
 * altitude, duration, difficulty) that appear on the home page cards and on
 * the expedition's own page.
 *
 * @package Altitude
 */

/**
 * The four fact fields: meta key => admin label.
 *
 * @return array<string,string>
 */
function altitude_expedition_fields() {
	return array(
		'_altitude_region'   => __( 'Region', 'altitude' ),
		'_altitude_height'   => __( 'Highest point', 'altitude' ),
		'_altitude_duration' => __( 'Duration', 'altitude' ),
		'_altitude_grade'    => __( 'Difficulty', 'altitude' ),
	);
}

/**
 * Registers the post type and its meta fields.
 */
function altitude_register_expeditions() {
	register_post_type(
		'expedition',
		array(
			'labels'       => array(
				'name'          => __( 'Expeditions', 'altitude' ),
				'singular_name' => __( 'Expedition', 'altitude' ),
				'add_new_item'  => __( 'Add new expedition', 'altitude' ),
				'edit_item'     => __( 'Edit expedition', 'altitude' ),
				'all_items'     => __( 'All expeditions', 'altitude' ),
			),
			'public'       => true,
			'show_in_rest' => true, // Enables the block editor and the REST API.
			'menu_icon'    => 'dashicons-location-alt',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'expeditions' ),
			'has_archive'  => false, // The home page is the listing.
		)
	);

	foreach ( array_keys( altitude_expedition_fields() ) as $key ) {
		register_post_meta(
			'expedition',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => 'sanitize_text_field',
				'show_in_rest'      => true,
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'altitude_register_expeditions' );

/**
 * Adds the "Expedition facts" box to the edit screen.
 */
function altitude_add_expedition_meta_box() {
	add_meta_box( 'altitude-facts', __( 'Expedition facts', 'altitude' ), 'altitude_render_expedition_meta_box', 'expedition', 'side' );
}
add_action( 'add_meta_boxes', 'altitude_add_expedition_meta_box' );

/**
 * Prints the fact inputs.
 *
 * @param WP_Post $post Expedition being edited.
 */
function altitude_render_expedition_meta_box( $post ) {
	wp_nonce_field( 'altitude_save_facts', 'altitude_facts_nonce' );

	foreach ( altitude_expedition_fields() as $key => $label ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="text" class="widefat" id="%1$s" name="%1$s" value="%3$s"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_post_meta( $post->ID, $key, true ) )
		);
	}
}

/**
 * Saves the fact inputs.
 *
 * Bails on autosaves, on a missing or invalid nonce, and when the current
 * user may not edit the expedition.
 *
 * @param int $post_id Expedition ID.
 */
function altitude_save_expedition_facts( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['altitude_facts_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['altitude_facts_nonce'] ), 'altitude_save_facts' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array_keys( altitude_expedition_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_expedition', 'altitude_save_expedition_facts' );

/**
 * Starter expeditions, used to seed a fresh install.
 *
 * `slot` names the bundled photo (assets/img/trip-N.jpg) shown until a
 * featured image is uploaded.
 *
 * @return array<int,array<string,string>>
 */
function altitude_starter_expeditions() {
	return array(
		array(
			'title'    => 'Khumbu Traverse',
			'region'   => 'Himalaya, Nepal',
			'height'   => '5,545 m',
			'duration' => '16 days',
			'grade'    => 'Demanding',
			'slot'     => 'trip-1',
			'excerpt'  => 'Sixteen days through the Khumbu valley, over three high passes and up to the classic viewpoint above base camp.',
			'content'  => 'We fly into Lukla and spend the first week gaining height slowly, sleeping in family-run lodges and walking no more than five hours a day. Rest days are built in at Namche and Dingboche.' . "\n\n" . 'The second week crosses the Kongma La and Cho La passes before the final climb to Kala Patthar at dawn. Expect cold mornings, thin air and the best mountain view on the planet.',
		),
		array(
			'title'    => 'Fitz Roy Circuit',
			'region'   => 'Patagonia, Argentina',
			'height'   => '3,405 m',
			'duration' => '11 days',
			'grade'    => 'Moderate',
			'slot'     => 'trip-2',
			'excerpt'  => 'A loop around the granite towers of Fitz Roy and Cerro Torre, camping beside glacier-fed lakes.',
			'content'  => 'Patagonian weather writes the schedule, so this route keeps two spare days in hand. We camp at Laguna de los Tres and Laguna Torre and walk onto the edge of the Southern Ice Field.' . "\n\n" . 'No technical climbing is needed, but the wind is a character in its own right. Good boots and a sense of humour are required.',
		),
		array(
			'title'    => 'Haute Route',
			'region'   => 'Alps, France to Switzerland',
			'height'   => '3,790 m',
			'duration' => '8 days',
			'grade'    => 'Moderate',
			'slot'     => 'trip-3',
			'excerpt'  => 'The classic high-level walk from Chamonix to Zermatt, hut to hut, from Mont Blanc to the Matterhorn.',
			'content'  => 'Eight days, eleven passes and two of the most famous mountains in Europe at either end. Nights are spent in staffed mountain huts, so packs stay light.' . "\n\n" . 'A good first expedition for strong hill walkers: long days and big climbs, with a hot meal and a bunk waiting at the end of each one.',
		),
		array(
			'title'    => 'Cordillera Blanca',
			'region'   => 'Andes, Peru',
			'height'   => '5,947 m',
			'duration' => '14 days',
			'grade'    => 'Expert',
			'slot'     => 'trip-4',
			'excerpt'  => 'A fortnight in the highest tropical range on Earth, finishing with a roped ascent of a 5,900 m summit.',
			'content'  => 'We acclimatise on the Santa Cruz trek before moving to a high camp on the glacier. Summit day starts at midnight and involves crampons, an ice axe and fixed ropes on the final headwall.' . "\n\n" . 'Previous experience on snow is required. We run a two-day skills refresher at the start for everyone, guides included.',
		),
		array(
			'title'    => 'Lofoten Ridgelines',
			'region'   => 'Arctic Norway',
			'height'   => '1,146 m',
			'duration' => '6 days',
			'grade'    => 'Easy going',
			'slot'     => 'trip-5',
			'excerpt'  => 'Short, steep ridge walks above fishing villages, under the midnight sun or the northern lights.',
			'content'  => 'The peaks are small but they rise straight out of the sea, so every summit feels far higher than its number. We stay in converted fishermen\'s cabins and travel between trailheads by boat.' . "\n\n" . 'This is our gentlest trip and the one we recommend to anyone who is not sure whether mountains are for them. They usually are.',
		),
	);
}

/**
 * Creates the starter expeditions when the theme is first activated.
 *
 * Does nothing if any expedition already exists, so it never duplicates or
 * overwrites real content.
 */
function altitude_seed_expeditions() {
	altitude_register_expeditions();

	$existing = get_posts(
		array(
			'post_type'   => 'expedition',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);

	if ( ! $existing ) {
		foreach ( altitude_starter_expeditions() as $order => $trip ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'expedition',
					'post_status'  => 'publish',
					'post_title'   => $trip['title'],
					'post_excerpt' => $trip['excerpt'],
					'post_content' => '<!-- wp:paragraph --><p>' . str_replace( "\n\n", '</p><!-- /wp:paragraph -->' . "\n\n" . '<!-- wp:paragraph --><p>', esc_html( $trip['content'] ) ) . '</p><!-- /wp:paragraph -->',
					'menu_order'   => $order,
				)
			);

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_altitude_region', $trip['region'] );
				update_post_meta( $post_id, '_altitude_height', $trip['height'] );
				update_post_meta( $post_id, '_altitude_duration', $trip['duration'] );
				update_post_meta( $post_id, '_altitude_grade', $trip['grade'] );
				update_post_meta( $post_id, '_altitude_slot', $trip['slot'] );
			}
		}
	}

	// The post type adds new URLs, so the rewrite rules must be rebuilt once.
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'altitude_seed_expeditions' );
