<?php
/**
 * Single journal post.
 *
 * @package ivanayao
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<section class="page-hero wrap">
			<p class="label rise"><?php echo esc_html( get_the_date() ); ?><?php $ivanayao_cat = get_the_category(); echo $ivanayao_cat ? ' · ' . esc_html( $ivanayao_cat[0]->name ) : ''; ?></p>
			<h1 class="display rise" style="--d:.05s;margin-top:16px"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="lead rise" style="--d:.1s"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</section>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="wrap"><div class="media r-169" data-parallax="8"><?php the_post_thumbnail( 'full', array( 'alt' => '' ) ); ?></div></div>
		<?php endif; ?>
		<section class="band">
			<div class="article">
				<div class="share">
					<span class="label"><?php esc_html_e( 'Share', 'ivanayao' ); ?></span>
					<a class="u" style="width:fit-content" href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener">LinkedIn</a>
					<a class="u" style="width:fit-content" href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener">X</a>
				</div>
				<div class="body entry">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</div>
		</section>
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<section class="band"><div class="article"><div class="body"><?php comments_template(); ?></div></div></section>
		<?php endif; ?>
	</article>
	<?php
	$ivanayao_more = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true ) );
	if ( $ivanayao_more->have_posts() ) :
		?>
		<section class="band">
			<?php ivanayao_sec_head( __( 'Keep reading', 'ivanayao' ), __( 'More from the journal.', 'ivanayao' ) ); ?>
			<div class="j-grid j-plain">
				<?php
				while ( $ivanayao_more->have_posts() ) {
					$ivanayao_more->the_post();
					get_template_part( 'template-parts/post-card' );
				}
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
