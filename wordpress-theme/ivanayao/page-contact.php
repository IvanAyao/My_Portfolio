<?php
/**
 * Template Name: Contact
 *
 * Used automatically for the page with the slug "contact". The form needs no
 * plugin: it opens the visitor's email app with the message filled in. To use a
 * form plugin instead, put its shortcode or block in the page editor — it then
 * replaces the built-in form.
 *
 * @package ivanayao
 */

get_header();
the_post();

$ivanayao_email   = ivanayao_opt( 'email' );
$ivanayao_content = trim( get_the_content() );
?>

<section class="page-hero wrap">
	<h1 class="display rise"><?php esc_html_e( 'Let’s make something worth noticing.', 'ivanayao' ); ?></h1>
</section>

<section class="band" style="padding-top:0">
	<div class="contact">
		<div class="c-info">
			<div class="block"><span class="label"><?php esc_html_e( 'Email', 'ivanayao' ); ?></span><button class="copy" type="button" data-copy="<?php echo esc_attr( $ivanayao_email ); ?>" style="font-size:clamp(20px,2vw,28px)"><span><?php echo esc_html( $ivanayao_email ); ?></span><span class="tip" style="color:var(--muted)"><?php esc_html_e( 'Click to copy', 'ivanayao' ); ?></span></button></div>
			<div class="block"><span class="label"><?php esc_html_e( 'Phone', 'ivanayao' ); ?></span><span><?php echo esc_html( ivanayao_opt( 'phone' ) ); ?></span></div>
			<div class="block"><span class="label"><?php esc_html_e( 'Based in', 'ivanayao' ); ?></span><span><?php echo esc_html( sprintf( /* translators: %s location */ __( '%s, working with teams anywhere', 'ivanayao' ), ivanayao_opt( 'location' ) ) ); ?></span></div>
			<?php if ( ivanayao_socials() ) : ?>
				<div class="block"><span class="label"><?php esc_html_e( 'Elsewhere', 'ivanayao' ); ?></span><span>
					<?php foreach ( ivanayao_socials() as $label => $url ) : ?>
						<a class="u" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a>&nbsp;&nbsp;
					<?php endforeach; ?>
				</span></div>
			<?php endif; ?>
		</div>

		<?php if ( $ivanayao_content ) : ?>
			<div class="form entry"><?php the_content(); ?></div>
		<?php else : ?>
			<form class="form" id="contact-form" data-email="<?php echo esc_attr( $ivanayao_email ); ?>" novalidate>
				<div class="two">
					<div class="field"><label for="f-name"><?php esc_html_e( 'Name*', 'ivanayao' ); ?></label><input id="f-name" name="name" autocomplete="name" required><span class="msg"><?php esc_html_e( 'Please add your name.', 'ivanayao' ); ?></span></div>
					<div class="field"><label for="f-email"><?php esc_html_e( 'Email*', 'ivanayao' ); ?></label><input id="f-email" name="email" type="email" autocomplete="email" required><span class="msg"><?php esc_html_e( 'Please add a valid email.', 'ivanayao' ); ?></span></div>
				</div>
				<div class="field"><label for="f-company"><?php esc_html_e( 'Company or organisation', 'ivanayao' ); ?></label><input id="f-company" name="company" autocomplete="organization"></div>
				<fieldset class="field">
					<legend><?php esc_html_e( 'What do you need?', 'ivanayao' ); ?></legend>
					<div class="chips pick" style="margin-top:8px">
						<?php foreach ( ivanayao_services() as $s ) : ?>
							<label><input type="checkbox" name="service" value="<?php echo esc_attr( $s->name ); ?>" id="f-s-<?php echo esc_attr( $s->slug ); ?>"><span><?php echo esc_html( $s->name ); ?></span></label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<div class="field"><label for="f-msg"><?php esc_html_e( 'Tell me about the project', 'ivanayao' ); ?></label><textarea id="f-msg" name="message" rows="4"></textarea></div>
				<div><button class="pill" type="submit"><?php esc_html_e( 'Prepare email', 'ivanayao' ); ?> <?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></button></div>
				<div class="form-done" role="status">
					<h3><?php esc_html_e( 'Your message is ready.', 'ivanayao' ); ?></h3>
					<p><?php esc_html_e( 'It should open in your email app. If nothing opened, copy the address and paste your message — I usually reply within a day.', 'ivanayao' ); ?></p>
				</div>
			</form>
		<?php endif; ?>
	</div>
</section>

<?php if ( ivanayao_faqs() ) : ?>
<section class="band" data-dark>
	<?php ivanayao_sec_head( __( 'Questions', 'ivanayao' ), __( 'Questions, answered.', 'ivanayao' ) ); ?>
	<?php ivanayao_faq_list(); ?>
</section>
<?php endif; ?>

<?php
get_footer();
