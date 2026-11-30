<?php
/**
 * Journal (the posts page).
 *
 * @package ivanayao
 */

get_header();
$ivanayao_page = (int) get_option( 'page_for_posts' );
?>

<section class="page-hero wrap">
	<h1 class="display rise"><?php echo esc_html( $ivanayao_page ? get_the_title( $ivanayao_page ) : __( 'Journal', 'ivanayao' ) ); ?></h1>
	<p class="lead rise" style="--d:.1s"><?php esc_html_e( 'Notes and small experiments on design, image-making and building brands.', 'ivanayao' ); ?></p>
</section>

<section class="band" style="padding-top:0">
	<?php if ( have_posts() ) : ?>
		<div class="j-grid">
			<?php
			$ivanayao_i = 0;
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/post-card', null, array( 'wide' => 0 === $ivanayao_i++ && ! is_paged() ) );
			}
			?>
		</div>
		<div class="more-row"><?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'No posts yet.', 'ivanayao' ); ?></p>
	<?php endif; ?>
</section>

<?php
get_footer();
