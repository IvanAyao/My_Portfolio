<?php
/**
 * Journal card.
 *
 * @package ivanayao
 */

$ivanayao_wide = ! empty( $args['wide'] );
?>
<a class="card hover-zoom" href="<?php the_permalink(); ?>" data-cursor="<?php esc_attr_e( 'Read', 'ivanayao' ); ?>">
	<div class="media r-32"<?php echo $ivanayao_wide ? ' data-parallax="6"' : ''; ?>>
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( $ivanayao_wide ? 'large' : 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ); } ?>
	</div>
	<div class="cap"><span class="t"><?php the_title(); ?></span><span class="m"><?php echo esc_html( get_the_date() ); ?></span></div>
	<p class="ex"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
</a>
