<?php
/**
 * Footer.
 *
 * @package ivanayao
 */

$ivanayao_email = ivanayao_opt( 'email' );
?>
</main>

<footer class="site-foot">
	<div class="f-cta">
		<h2 class="display"><?php esc_html_e( 'Work with me.', 'ivanayao' ); ?></h2>
		<div class="f-mail">
			<span class="label"><?php esc_html_e( 'Have a project in mind? Say hello.', 'ivanayao' ); ?></span>
			<button class="copy" type="button" data-copy="<?php echo esc_attr( $ivanayao_email ); ?>"><span><?php echo esc_html( $ivanayao_email ); ?></span><span class="tip" aria-live="polite"><?php esc_html_e( 'Click to copy', 'ivanayao' ); ?></span></button>
			<span><?php echo esc_html( ivanayao_opt( 'phone' ) ); ?></span>
		</div>
	</div>
	<div class="f-cols">
		<div>
			<h4><?php esc_html_e( 'Work', 'ivanayao' ); ?></h4>
			<ul>
				<?php foreach ( ivanayao_services() as $s ) : ?>
					<li><a class="u" href="<?php echo esc_url( ivanayao_work_url( $s->slug ) ); ?>"><?php echo esc_html( $s->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div>
			<h4><?php esc_html_e( 'Site', 'ivanayao' ); ?></h4>
			<ul>
				<li><a class="u" href="<?php echo esc_url( ivanayao_work_url() ); ?>"><?php esc_html_e( 'All work', 'ivanayao' ); ?></a></li>
				<li><a class="u" href="<?php echo esc_url( ivanayao_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'ivanayao' ); ?></a></li>
				<li><a class="u" href="<?php echo esc_url( ivanayao_journal_url() ); ?>"><?php esc_html_e( 'Journal', 'ivanayao' ); ?></a></li>
				<li><a class="u" href="<?php echo esc_url( ivanayao_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'ivanayao' ); ?></a></li>
			</ul>
		</div>
		<div>
			<h4><?php esc_html_e( 'Follow', 'ivanayao' ); ?></h4>
			<ul>
				<?php foreach ( ivanayao_socials() as $label => $url ) : ?>
					<li><a class="u" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div>
			<h4><?php esc_html_e( 'Based in', 'ivanayao' ); ?></h4>
			<ul>
				<li><?php echo esc_html( ivanayao_opt( 'location' ) ); ?></li>
				<li class="muted"><?php esc_html_e( 'Working with teams anywhere', 'ivanayao' ); ?></li>
			</ul>
		</div>
	</div>
	<div class="f-word" aria-hidden="true"><?php echo esc_html( ivanayao_opt( 'name' ) ); ?></div>
	<div class="f-bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . ivanayao_opt( 'name' ) ); ?></span>
		<span>
			<?php
			$ivanayao_privacy = get_privacy_policy_url();
			if ( $ivanayao_privacy ) {
				printf( '<a href="%s">%s</a>', esc_url( $ivanayao_privacy ), esc_html__( 'Privacy', 'ivanayao' ) );
			}
			?>
		</span>
		<a href="#top" data-top><?php esc_html_e( 'Back to top ↑', 'ivanayao' ); ?></a>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
