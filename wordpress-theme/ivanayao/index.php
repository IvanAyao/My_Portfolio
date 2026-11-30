<?php
/**
 * Fallback template (archives, search results).
 *
 * @package ivanayao
 */

get_header();
?>

<section class="page-hero wrap">
	<h1 class="display rise">
		<?php
		if ( is_search() ) {
			/* translators: %s search term */
			printf( esc_html__( 'Results for “%s”', 'ivanayao' ), esc_html( get_search_query() ) );
		} elseif ( is_archive() ) {
			echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
		} else {
			esc_html_e( 'Journal', 'ivanayao' );
		}
		?>
	</h1>
</section>

<section class="band" style="padding-top:0">
	<?php if ( have_posts() ) : ?>
		<div class="j-grid j-plain">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/post-card' );
			}
			?>
		</div>
		<div class="more-row"><?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'Nothing found.', 'ivanayao' ); ?></p>
	<?php endif; ?>
</section>

<?php
get_footer();
