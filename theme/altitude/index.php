<?php
/**
 * Fallback template: blog index, posts, pages and search results.
 *
 * @package Altitude
 */

get_header();
?>
<main id="content" class="plain">
	<span id="top"></span>
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><?php if ( is_singular() ) : ?><?php the_title(); ?><?php else : ?><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><?php endif; ?></h1>
				<div class="plain__body"><?php is_singular() ? the_content() : the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Nothing here yet', 'altitude' ); ?></h1>
	<?php endif; ?>
</main>
<?php
get_footer();
