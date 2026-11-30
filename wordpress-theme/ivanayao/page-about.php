<?php
/**
 * Template Name: About
 *
 * Used automatically for the page with the slug "about". Anything written in the
 * page editor appears under the headline in place of the default intro.
 *
 * @package ivanayao
 */

get_header();
the_post();

$ivanayao_minis = array_slice( array_map( 'ivanayao_project', ivanayao_projects( array( 'posts_per_page' => 3 ) ) ), 0, 3 );
$ivanayao_caps  = array(
	__( 'Client coordination', 'ivanayao' ),
	__( 'Wireframing', 'ivanayao' ),
	__( 'UI & UX design', 'ivanayao' ),
	__( 'Graphic & icon design', 'ivanayao' ),
	__( 'Illustration', 'ivanayao' ),
	__( 'Character design', 'ivanayao' ),
	__( 'Logo & avatar design', 'ivanayao' ),
	__( 'Print layout', 'ivanayao' ),
	__( 'Developer handoff', 'ivanayao' ),
	__( 'Website maintenance', 'ivanayao' ),
);
$ivanayao_first = strtok( ivanayao_opt( 'name' ), ' ' );
?>

<section class="page-hero wrap">
	<div class="about-hero">
		<div>
			<h1 class="display rise"><?php echo esc_html( sprintf( /* translators: %s first name */ __( 'Hi, I’m %s.', 'ivanayao' ), $ivanayao_first ) ); ?></h1>
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="lead entry rise" style="--d:.1s"><?php the_content(); ?></div>
			<?php else : ?>
				<p class="lead rise" style="--d:.1s"><?php echo esc_html( sprintf( /* translators: 1 role, 2 location */ __( 'A %1$s in the %2$s. I help ambitious teams make work that is clearer, sharper and harder to ignore — on screen and on paper.', 'ivanayao' ), ivanayao_opt( 'role' ), ivanayao_opt( 'location' ) ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="mosaic rise" style="--d:.2s">
			<?php foreach ( $ivanayao_minis as $p ) : ?>
				<div class="media r-34" data-parallax="10"><?php if ( $p['cover'] ) : ?><img src="<?php echo esc_url( $p['cover'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>"><?php endif; ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band">
	<?php ivanayao_sec_head( __( 'How I work', 'ivanayao' ), __( 'Clarity, rhythm and intent. Every detail has to earn its place.', 'ivanayao' ) ); ?>
	<div class="principles">
		<div><h3><?php esc_html_e( 'Start with the problem', 'ivanayao' ); ?></h3><p><?php esc_html_e( 'I ask what should stay, what should go and what needs to hit harder before anything gets drawn.', 'ivanayao' ); ?></p></div>
		<div><h3><?php esc_html_e( 'Stay close to the build', 'ivanayao' ); ?></h3><p><?php esc_html_e( 'Most of my sites were made side by side with developers. Clean files, clear specs, and I stay on through launch.', 'ivanayao' ); ?></p></div>
		<div><h3><?php esc_html_e( 'Small on purpose', 'ivanayao' ); ?></h3><p><?php esc_html_e( 'You work with me directly. Fast decisions, honest feedback and no hand-offs to a junior you’ve never met.', 'ivanayao' ); ?></p></div>
	</div>
</section>

<section class="band" id="services">
	<?php ivanayao_sec_head( __( 'Services', 'ivanayao' ), __( 'Ways I can help.', 'ivanayao' ) ); ?>
	<?php ivanayao_services_list( false ); ?>
</section>

<section class="band" data-dark>
	<?php ivanayao_sec_head( __( 'Capabilities', 'ivanayao' ), __( 'What you get, start to finish.', 'ivanayao' ) ); ?>
	<div class="caps">
		<ul><?php foreach ( array_slice( $ivanayao_caps, 0, 5 ) as $c ) { echo '<li>' . esc_html( $c ) . '</li>'; } ?></ul>
		<ul><?php foreach ( array_slice( $ivanayao_caps, 5 ) as $c ) { echo '<li>' . esc_html( $c ) . '</li>'; } ?></ul>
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
