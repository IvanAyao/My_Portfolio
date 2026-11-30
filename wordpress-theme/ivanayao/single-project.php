<?php
/**
 * Single project (case study).
 *
 * @package ivanayao
 */

get_header();

while ( have_posts() ) :
	the_post();
	$p   = ivanayao_project( get_post() );
	$all = ivanayao_projects( array( 'fields' => 'ids' ) );
	$pos = array_search( $p['id'], $all, true );
	$nxt = count( $all ) > 1 ? ivanayao_project( $all[ ( false === $pos ? 0 : $pos + 1 ) % count( $all ) ] ) : null;
	$texts = array_filter(
		array(
			__( 'Overview', 'ivanayao' )  => $p['overview'],
			__( 'Challenge', 'ivanayao' ) => $p['challenge'],
			__( 'Approach', 'ivanayao' )  => $p['approach'],
			__( 'Outcome', 'ivanayao' )   => $p['outcome'],
		)
	);
	$count = count( $p['gallery'] );
	?>

	<section class="p-hero wrap">
		<div class="crumbs rise">
			<a class="u" href="<?php echo esc_url( ivanayao_work_url() ); ?>"><?php esc_html_e( 'Case studies', 'ivanayao' ); ?></a>
			<?php if ( $p['service'] ) : ?>
				<a class="u" href="<?php echo esc_url( ivanayao_work_url( $p['service']->slug ) ); ?>"><?php echo esc_html( $p['service']->name ); ?></a>
			<?php endif; ?>
			<?php if ( $p['tag'] ) : ?>
				<span><?php echo esc_html( $p['tag'] ); ?></span>
			<?php endif; ?>
		</div>
		<h1 class="display rise" style="--d:.05s"><?php the_title(); ?></h1>
		<?php if ( $p['excerpt'] ) : ?>
			<p class="lead rise" style="--d:.12s"><?php echo esc_html( $p['excerpt'] ); ?></p>
		<?php endif; ?>
	</section>

	<div class="p-stage rise" style="--d:.2s">
		<?php if ( $p['full'] ) : ?>
			<div class="browser">
				<div class="browser-bar"><i></i><i></i><i></i><span><?php echo esc_html( strtolower( preg_replace( '/\s+/', '', $p['title'] ) ) ); ?></span></div>
				<div class="browser-view" tabindex="0" aria-label="<?php esc_attr_e( 'Full page design, scroll to view', 'ivanayao' ); ?>" data-cursor="<?php esc_attr_e( 'Scroll', 'ivanayao' ); ?>">
					<img src="<?php echo esc_url( $p['full'] ); ?>" alt="<?php echo esc_attr( $p['title'] . ' — ' . __( 'full page design', 'ivanayao' ) ); ?>">
				</div>
			</div>
		<?php elseif ( $p['cover'] ) : ?>
			<div class="media r-34 cover-only"><img src="<?php echo esc_url( $p['cover'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>"></div>
		<?php endif; ?>
	</div>

	<section class="band">
		<div class="p-info">
			<div class="about entry"><?php the_content(); ?></div>
			<dl class="p-meta">
				<?php
				$rows = array(
					__( 'Role', 'ivanayao' )       => $p['role'],
					__( 'Discipline', 'ivanayao' ) => $p['category'],
					__( 'Sector', 'ivanayao' )     => $p['tag'],
					__( 'Tools', 'ivanayao' )      => $p['tools'],
				);
				foreach ( array_filter( $rows ) as $label => $value ) {
					printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( $label ), esc_html( $value ) );
				}
				if ( $p['credits'] ) {
					printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html__( 'Credits', 'ivanayao' ), implode( '<br>', array_map( 'esc_html', $p['credits'] ) ) );
				}
				if ( $p['url'] ) {
					printf( '<a class="pill" href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $p['url'] ), esc_html__( 'Visit website ↗', 'ivanayao' ) );
				}
				?>
			</dl>
		</div>
	</section>

	<?php if ( $texts ) : ?>
		<section class="band">
			<?php foreach ( $texts as $label => $text ) : ?>
				<div class="p-text"><p class="label"><?php echo esc_html( $label ); ?></p><p><?php echo nl2br( esc_html( $text ) ); ?></p></div>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>

	<?php if ( $count ) : ?>
		<section class="band">
			<div class="p-gallery">
				<?php foreach ( $p['gallery'] as $i => $src ) : ?>
					<?php $wide = 0 === $i || ( 0 === $count % 2 && $i === $count - 1 && $count > 4 ); ?>
					<div class="media<?php echo $wide ? ' wide' : ''; ?>"><img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: 1 project, 2 number */ __( '%1$s artwork %2$d', 'ivanayao' ), $p['title'], $i + 1 ) ); ?>" loading="lazy"></div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $p['quote'] ) : ?>
		<section class="band">
			<blockquote class="p-quote">“<?php echo esc_html( $p['quote'] ); ?>”</blockquote>
			<?php if ( $p['quote_by'] ) : ?>
				<p class="label" style="margin-top:16px"><?php echo esc_html( $p['quote_by'] ); ?></p>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php if ( $nxt ) : ?>
		<section class="band" data-dark>
			<a class="next hover-zoom" href="<?php echo esc_url( $nxt['link'] ); ?>" data-cursor="<?php esc_attr_e( 'Next case', 'ivanayao' ); ?>">
				<div>
					<p class="label"><?php esc_html_e( 'Next case study', 'ivanayao' ); ?></p>
					<h2 class="display"><?php echo esc_html( $nxt['title'] ); ?></h2>
					<?php if ( $nxt['excerpt'] ) : ?>
						<p class="muted" style="margin:16px 0 0;max-width:40ch"><?php echo esc_html( $nxt['excerpt'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="media r-45" data-parallax="8"><?php if ( $nxt['cover'] ) : ?><img src="<?php echo esc_url( $nxt['cover'] ); ?>" alt="" loading="lazy"><?php endif; ?></div>
			</a>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
