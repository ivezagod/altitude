<?php
/**
 * Site footer.
 *
 * @package Altitude
 */

?>
<footer class="footer">
	<div class="footer__row">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Altitude Expedition Studio</span>
		<span><?php esc_html_e( 'A concept site. Custom WordPress theme, no page builder or libraries.', 'altitude' ); ?></span>
		<a href="#top"><?php esc_html_e( 'Back to top ↑', 'altitude' ); ?></a>
	</div>
	<div class="footer__word" aria-hidden="true">ALTITUDE</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
