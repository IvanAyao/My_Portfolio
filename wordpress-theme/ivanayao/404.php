<?php
/**
 * Not found.
 *
 * @package ivanayao
 */

get_header();
?>
<section class="nf wrap">
	<h1 class="display rise"><?php esc_html_e( 'This page wandered off.', 'ivanayao' ); ?></h1>
	<p class="lead"><?php esc_html_e( 'It doesn’t exist, has moved, or never made it past the sketchbook.', 'ivanayao' ); ?></p>
	<div><a class="pill" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'ivanayao' ); ?> <?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></div>
</section>
<?php
get_footer();
