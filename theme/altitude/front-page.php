<?php
/**
 * Home page.
 *
 * Text comes from the Customizer (inc/customizer.php), the cards from the
 * "Expedition" post type (inc/expeditions.php). The approach steps, stats and
 * gallery captions are defined here because they are part of the design.
 *
 * @package Altitude
 */

get_header();

$altitude_trips = new WP_Query(
	array(
		'post_type'      => 'expedition',
		'posts_per_page' => 12,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'no_found_rows'  => true, // No pagination here, so skip the count query.
	)
);

$altitude_stats = array(
	array( 14, __( 'years guiding', 'altitude' ) ),
	array( 212, __( 'summits reached', 'altitude' ) ),
	array( 38, __( 'countries explored', 'altitude' ) ),
	array( 6, __( 'climbers per team, at most', 'altitude' ) ),
);

$altitude_steps = array(
	array( __( 'Talk', 'altitude' ), __( 'One call to learn how you move, what you have climbed and what scares you. No sales script.', 'altitude' ) ),
	array( __( 'Train', 'altitude' ), __( 'A twelve-week plan built around your week, with a guide checking in on every block.', 'altitude' ) ),
	array( __( 'Travel', 'altitude' ), __( 'Permits, porters, gear and transfers are handled. You carry a day pack and your nerve.', 'altitude' ) ),
	array( __( 'Climb', 'altitude' ), __( 'Small rope teams, slow acclimatisation, and a turn-around time nobody argues with.', 'altitude' ) ),
);

$altitude_tiles = array(
	__( 'First light on the tower', 'altitude' ),
	__( 'Ridgelines in late sun', 'altitude' ),
	__( 'The path to the spires', 'altitude' ),
	__( 'Dawn at the glacier lake', 'altitude' ),
	__( 'Above the valley haze', 'altitude' ),
	__( 'Summit, 06:12', 'altitude' ),
);

$altitude_email = altitude_text( 'contact_email' );
?>
<div class="loader" aria-hidden="true"><span class="loader__num">0</span><span class="loader__label"><?php esc_html_e( 'metres', 'altitude' ); ?></span></div>

<main id="content">
<span id="top"></span>

<section class="hero">
	<div class="hero__sky" data-depth="0.05"></div>
	<canvas class="hero__snow" aria-hidden="true"></canvas>
	<div class="hero__sun" data-depth="0.12"></div>
	<?php altitude_photo( altitude_img( 'hero' ) ); ?>
	<svg class="hero__ridge hero__ridge--far" data-depth="0.18" viewBox="0 0 1200 400" preserveAspectRatio="none" aria-hidden="true"><path d="<?php echo esc_attr( altitude_ridge( 7, 190, 190 ) ); ?>"/></svg>
	<svg class="hero__ridge hero__ridge--mid" data-depth="0.3" viewBox="0 0 1200 400" preserveAspectRatio="none" aria-hidden="true"><path d="<?php echo esc_attr( altitude_ridge( 21, 250, 170 ) ); ?>"/></svg>
	<svg class="hero__ridge hero__ridge--near" data-depth="0.5" viewBox="0 0 1200 400" preserveAspectRatio="none" aria-hidden="true"><path d="<?php echo esc_attr( altitude_ridge( 4, 320, 120 ) ); ?>"/></svg>

	<div class="hero__content">
		<p class="eyebrow hero__eyebrow"><?php echo esc_html( altitude_text( 'hero_eyebrow' ) ); ?></p>
		<h1 class="hero__title">
			<span class="line"><span data-split><?php echo esc_html( altitude_text( 'hero_line_1' ) ); ?></span></span>
			<span class="line"><span data-split><?php echo esc_html( altitude_text( 'hero_line_2' ) ); ?></span></span>
			<span class="line"><em data-split><?php echo esc_html( altitude_text( 'hero_line_3' ) ); ?></em></span>
		</h1>
		<div class="hero__foot">
			<p><?php echo esc_html( altitude_text( 'hero_text' ) ); ?></p>
			<a class="btn" href="#expeditions" data-magnetic><span><?php esc_html_e( 'See the expeditions', 'altitude' ); ?></span><i>→</i></a>
		</div>
	</div>
	<div class="hero__meta" aria-hidden="true">
		<span>27.9881° N · 86.9250° E</span>
		<span class="hero__alt"><b data-altimeter>0</b> m</span>
		<span class="hero__scroll"><?php esc_html_e( 'Scroll', 'altitude' ); ?></span>
	</div>
</section>

<div class="marquee" aria-hidden="true">
	<div class="marquee__track">
		<?php for ( $altitude_i = 0; $altitude_i < 2; $altitude_i++ ) : ?>
			<span>Himalaya</span><i>✦</i><span>Patagonia</span><i>✦</i><span>Alps</span><i>✦</i><span>Karakoram</span><i>✦</i><span>Andes</span><i>✦</i><span>Dolomites</span><i>✦</i><span>Lofoten</span><i>✦</i>
		<?php endfor; ?>
	</div>
</div>

<section class="manifesto" id="manifesto">
	<p class="eyebrow" data-reveal><?php esc_html_e( '01 · Manifesto', 'altitude' ); ?></p>
	<p class="manifesto__text" data-words><?php echo esc_html( altitude_text( 'manifesto' ) ); ?></p>
	<div class="manifesto__grid">
		<div class="manifesto__media" data-clip><?php altitude_art( 5, altitude_img( 'about' ) ); ?></div>
		<ul class="stats">
			<?php foreach ( $altitude_stats as $altitude_stat ) : ?>
				<li data-reveal><b data-count="<?php echo esc_attr( $altitude_stat[0] ); ?>"><?php echo esc_html( $altitude_stat[0] ); ?></b><span><?php echo esc_html( $altitude_stat[1] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php if ( $altitude_trips->have_posts() ) : ?>
<section class="trips" id="expeditions">
	<div class="trips__sticky">
		<header class="trips__head">
			<p class="eyebrow"><?php esc_html_e( '02 · Expeditions', 'altitude' ); ?></p>
			<h2><?php esc_html_e( 'Routes', 'altitude' ); ?><br><em><?php esc_html_e( 'for this season', 'altitude' ); ?></em></h2>
			<p class="trips__hint"><?php esc_html_e( 'Keep scrolling →', 'altitude' ); ?></p>
		</header>
		<div class="trips__track">
			<?php
			while ( $altitude_trips->have_posts() ) {
				$altitude_trips->the_post();
				get_template_part( 'template-parts/card', 'expedition', array( 'index' => $altitude_trips->current_post ) );
			}
			wp_reset_postdata();
			?>
			<a class="card card--more" href="#contact"><span><?php esc_html_e( 'Something custom?', 'altitude' ); ?></span><i>→</i></a>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="approach" id="approach">
	<div class="approach__intro">
		<p class="eyebrow" data-reveal><?php esc_html_e( '03 · Approach', 'altitude' ); ?></p>
		<h2 data-reveal><?php esc_html_e( 'Four steps', 'altitude' ); ?><br><em><?php esc_html_e( 'to the top', 'altitude' ); ?></em></h2>
	</div>
	<div class="steps">
		<span class="steps__line" aria-hidden="true"><i></i></span>
		<ol class="steps__list">
		<?php foreach ( $altitude_steps as $altitude_i => $altitude_step ) : ?>
			<li class="step" data-reveal>
				<span class="step__num"><?php echo esc_html( sprintf( '%02d', $altitude_i + 1 ) ); ?></span>
				<h3><?php echo esc_html( $altitude_step[0] ); ?></h3>
				<p><?php echo esc_html( $altitude_step[1] ); ?></p>
			</li>
		<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="gallery" id="gallery">
	<div class="gallery__head">
		<p class="eyebrow" data-reveal><?php esc_html_e( '04 · Field notes', 'altitude' ); ?></p>
		<h2 data-reveal><?php esc_html_e( 'Seen from', 'altitude' ); ?> <em><?php esc_html_e( 'up there', 'altitude' ); ?></em></h2>
	</div>
	<div class="gallery__grid">
		<?php foreach ( $altitude_tiles as $altitude_i => $altitude_caption ) : ?>
			<figure class="tile tile--<?php echo (int) ( $altitude_i + 1 ); ?>" data-clip>
				<?php altitude_art( $altitude_i + 9, altitude_img( 'gallery-' . ( $altitude_i + 1 ) ) ); ?>
				<figcaption><span><?php echo esc_html( sprintf( '%02d', $altitude_i + 1 ) ); ?></span><?php echo esc_html( $altitude_caption ); ?></figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</section>

<section class="cta" id="contact">
	<?php altitude_photo( altitude_img( 'cta' ) ); ?>
	<p class="eyebrow" data-reveal><?php esc_html_e( '05 · Contact', 'altitude' ); ?></p>
	<h2 class="cta__title"><span class="line"><span data-split-scroll><?php esc_html_e( 'Your summit', 'altitude' ); ?></span></span><span class="line"><em data-split-scroll><?php esc_html_e( 'is waiting.', 'altitude' ); ?></em></span></h2>
	<a class="cta__btn" href="<?php echo esc_url( 'mailto:' . antispambot( $altitude_email ) ); ?>" data-magnetic><span><?php esc_html_e( 'Plan a climb', 'altitude' ); ?></span></a>
	<p class="cta__note" data-reveal><?php echo esc_html( antispambot( $altitude_email ) . ' · ' . altitude_text( 'contact_note' ) ); ?></p>
</section>

</main>
<?php
get_footer();
