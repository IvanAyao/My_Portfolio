<?php
/**
 * Home page.
 *
 * @package ivanayao
 */

get_header();

$ivanayao_all      = array_map( 'ivanayao_project', ivanayao_projects() );
$ivanayao_reel     = array_values( array_filter( $ivanayao_all, function ( $p ) { return $p['reel']; } ) );
$ivanayao_websites = array_values( array_filter( $ivanayao_all, function ( $p ) { return $p['full']; } ) );
if ( ! $ivanayao_websites ) {
	$ivanayao_websites = $ivanayao_all;
}
$ivanayao_play = array_values(
	array_filter(
		$ivanayao_all,
		function ( $p ) { return $p['service'] && 'illustration' === $p['service']->slug; }
	)
);
$ivanayao_ratios = array( 'r-45', 'r-23', 'r-11' );
$ivanayao_pad    = function ( $n ) { return str_pad( (string) $n, 2, '0', STR_PAD_LEFT ); };
?>

<section class="hero wrap">
	<div class="hero-top">
		<h1 class="display rise" data-drift=".12"><?php echo esc_html( ivanayao_opt( 'headline' ) ); ?></h1>
		<div class="hero-side rise" style="--d:.15s">
			<p><?php echo esc_html( ivanayao_opt( 'hero_text' ) ); ?></p>
			<a class="arrow-link u" href="<?php echo esc_url( ivanayao_work_url() ); ?>"><?php esc_html_e( 'See the work', 'ivanayao' ); ?> <?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>

	<?php if ( $ivanayao_reel ) : $ivanayao_first = $ivanayao_reel[0]; ?>
		<div class="reel rise" style="--d:.25s" data-reel tabindex="0" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured projects', 'ivanayao' ); ?>">
			<div class="reel-inner">
				<?php foreach ( $ivanayao_reel as $i => $p ) : ?>
					<figure class="reel-slide" data-title="<?php echo esc_attr( $p['title'] . ' · ' . $p['tag'] ); ?>" data-href="<?php echo esc_url( $p['link'] ); ?>">
						<img src="<?php echo esc_url( $p['reel'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>" draggable="false"<?php echo $i ? ' loading="lazy"' : ''; ?>>
					</figure>
				<?php endforeach; ?>
			</div>
			<a class="reel-link" href="<?php echo esc_url( $ivanayao_first['link'] ); ?>" data-cursor="<?php esc_attr_e( 'View case', 'ivanayao' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s project */ __( 'View %s', 'ivanayao' ), $ivanayao_first['title'] ) ); ?>"></a>
			<div class="reel-ui">
				<span class="reel-cap"><span class="reel-count">01 / <?php echo esc_html( $ivanayao_pad( count( $ivanayao_reel ) ) ); ?></span><span data-reel-title><?php echo esc_html( $ivanayao_first['title'] . ' · ' . $ivanayao_first['tag'] ); ?></span></span>
				<?php if ( count( $ivanayao_reel ) > 1 ) : ?>
					<span class="reel-nav"><button type="button" data-reel-prev aria-label="<?php esc_attr_e( 'Previous project', 'ivanayao' ); ?>">←</button><button type="button" data-reel-next aria-label="<?php esc_attr_e( 'Next project', 'ivanayao' ); ?>">→</button></span>
				<?php endif; ?>
			</div>
			<div class="reel-bar"><i></i></div>
		</div>
	<?php endif; ?>

	<div class="facts">
		<div><b><?php echo esc_html( sprintf( /* translators: %d count */ __( '%d selected projects', 'ivanayao' ), count( $ivanayao_all ) ) ); ?></b><span><?php esc_html_e( 'Web, product, illustration, print', 'ivanayao' ); ?></span></div>
		<div><b><?php esc_html_e( 'Fintech to faith', 'ivanayao' ); ?></b><span><?php esc_html_e( 'Government, NGOs, education, retail', 'ivanayao' ); ?></span></div>
		<div><b><?php esc_html_e( 'Design to handoff', 'ivanayao' ); ?></b><span><?php esc_html_e( 'Wireframes, UI, assets, dev support', 'ivanayao' ); ?></span></div>
		<div><b><?php esc_html_e( 'Figma, Photoshop, Illustrator', 'ivanayao' ); ?></b><span><?php esc_html_e( 'Tools of the trade', 'ivanayao' ); ?></span></div>
	</div>
</section>

<section class="band">
	<div class="intro">
		<p class="label"><?php esc_html_e( 'Hello', 'ivanayao' ); ?></p>
		<div>
			<p class="statement"><?php echo esc_html( ivanayao_opt( 'intro' ) ); ?></p>
			<a class="arrow-link u" href="<?php echo esc_url( ivanayao_page_url( 'about' ) ); ?>"><?php esc_html_e( 'More about me', 'ivanayao' ); ?> <?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
</section>

<section class="band" id="services">
	<?php ivanayao_sec_head( __( 'Services', 'ivanayao' ), sprintf( /* translators: %s number word */ __( '%s ways I help brands look as good as they are.', 'ivanayao' ), ucfirst( ivanayao_number_word( count( ivanayao_services() ) ) ) ) ); ?>
	<?php ivanayao_services_list(); ?>
</section>

<section class="band" data-dark>
	<?php ivanayao_sec_head( __( 'Selected work', 'ivanayao' ), __( 'Websites for teams that wanted to be noticed.', 'ivanayao' ) ); ?>
	<div class="slider" data-slider>
		<div class="slider-track" data-cursor="<?php esc_attr_e( 'Drag', 'ivanayao' ); ?>">
			<?php
			foreach ( $ivanayao_websites as $i => $p ) {
				ivanayao_card( $p, array( 'ratio' => $ivanayao_ratios[ $i % 3 ], 'class' => 'slide' ) );
			}
			?>
		</div>
		<div class="slider-ui">
			<div class="slider-progress" aria-hidden="true"><i></i></div>
			<div class="slider-btns"><button type="button" data-prev aria-label="<?php esc_attr_e( 'Previous', 'ivanayao' ); ?>">←</button><button type="button" data-next aria-label="<?php esc_attr_e( 'Next', 'ivanayao' ); ?>">→</button></div>
			<a class="pill" href="<?php echo esc_url( ivanayao_work_url() ); ?>"><?php echo esc_html( sprintf( /* translators: %d count */ __( 'All work (%d)', 'ivanayao' ), count( $ivanayao_all ) ) ); ?> <?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
</section>

<?php if ( $ivanayao_play ) : ?>
<section class="band" data-dark>
	<?php ivanayao_sec_head( __( 'Illustration', 'ivanayao' ), __( 'Drawing is how I think.', 'ivanayao' ), '<a class="arrow-link u" href="' . esc_url( ivanayao_work_url( 'illustration' ) ) . '">' . esc_html__( 'All illustration', 'ivanayao' ) . ' ' . ivanayao_arrow() . '</a>' ); ?>
	<div class="play">
		<?php foreach ( array_slice( $ivanayao_play, 0, 3 ) as $p ) : $ivanayao_img = $p['gallery'] ? $p['gallery'][0] : $p['cover']; ?>
			<a class="card hover-zoom" href="<?php echo esc_url( $p['link'] ); ?>" data-cursor="<?php esc_attr_e( 'View', 'ivanayao' ); ?>">
				<div class="media r-32" data-parallax="7"><img src="<?php echo esc_url( $ivanayao_img ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>" loading="lazy"></div>
				<div class="cap"><span class="t"><?php echo esc_html( $p['title'] ); ?></span><span class="m"><?php echo esc_html( $p['category'] ); ?></span></div>
			</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="band" data-dark>
	<?php ivanayao_sec_head( __( 'Clients & projects', 'ivanayao' ), __( 'Every project, at a glance.', 'ivanayao' ) ); ?>
	<div class="clients">
		<?php foreach ( $ivanayao_all as $p ) : ?>
			<a href="<?php echo esc_url( $p['link'] ); ?>"<?php echo $p['cover'] ? ' data-img="' . esc_url( $p['cover'] ) . '"' : ''; ?>><?php echo esc_html( $p['title'] ); ?><span><?php echo esc_html( $p['tag'] ); ?></span></a>
		<?php endforeach; ?>
	</div>
</section>

<?php
get_footer();
