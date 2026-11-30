<?php
/**
 * Comments.
 *
 * @package ivanayao
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="h3" style="margin-bottom:16px">
			<?php
			/* translators: %d comment count */
			printf( esc_html( _n( '%d comment', '%d comments', get_comments_number(), 'ivanayao' ) ), (int) get_comments_number() );
			?>
		</h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 32, 'short_ping' => true ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'title_reply_before' => '<h2 id="reply-title" class="h3">', 'title_reply_after' => '</h2>' ) ); ?>
</div>
