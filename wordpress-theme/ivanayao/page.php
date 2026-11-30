<?php
/**
 * Default page (privacy, terms and any other page).
 *
 * @package ivanayao
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero wrap"><h1 class="display rise"><?php the_title(); ?></h1></section>
	<section class="band" style="padding-top:0">
		<div class="legal">
			<p class="label"><?php echo esc_html( sprintf( /* translators: %s date */ __( 'Last updated %s', 'ivanayao' ), get_the_modified_date() ) ); ?></p>
			<div class="content entry"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
